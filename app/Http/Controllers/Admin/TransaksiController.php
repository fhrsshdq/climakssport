<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingService;
use App\Models\Customer;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $category = strtolower((string) $request->query('category', 'all'));
        if (!in_array($category, ['all', 'car', 'service', 'sparepart'], true)) {
            $category = 'all';
        }

        $applyCategory = function ($query, string $cat) {
            return match ($cat) {
                'car' => $query->where(function ($q) {
                    $q->whereNotNull('kendaraan_id')
                      ->orWhere('invoice_number', 'like', 'INV-CAR-%');
                }),
                'service' => $query->where(function ($q) {
                    $q->whereNotNull('booking_service_id')
                      ->orWhere('invoice_number', 'like', 'INV-SRV-%')
                      ->orWhere('notes', 'like', '%Booking Service%')
                      ->orWhere('notes', 'like', '%Booking Servis%');
                }),
                'sparepart' => $query->where(function ($q) {
                    $q->where('invoice_number', 'like', 'INV-SP-%')
                      ->orWhereHas('details', fn ($dq) => $dq->whereNotNull('sparepart_id'));
                }),
                default => $query,
            };
        };

        $query = Transaksi::with([
            'customer',
            'sales',
            'kendaraan',
            'bookingService.kendaraan',
            'bookingService.jenisService',
            'details.sparepart',
            'details.jenisService',
        ])->latest();

        if ($category !== 'all') {
            $applyCategory($query, $category);
        }

        $transaksis = $query->paginate(10)->withQueryString();

        $categoryCounts = [
            'all'       => Transaksi::count(),
            'car'       => $applyCategory(Transaksi::query(), 'car')->count(),
            'service'   => $applyCategory(Transaksi::query(), 'service')->count(),
            'sparepart' => $applyCategory(Transaksi::query(), 'sparepart')->count(),
        ];

        $customers = Customer::orderBy('name')->get();
        $bookings = BookingService::with(['customer', 'jenisService'])->latest()->get();

        return view('admin.transaksi.index', compact(
            'transaksis',
            'customers',
            'bookings',
            'category',
            'categoryCounts'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'        => 'required|exists:customers,id',
            'booking_service_id' => 'nullable|exists:booking_services,id',
            'total_amount'       => 'required|numeric|min:0',
            'payment_method'     => 'required|string|max:100',
            'status'             => 'required|in:Pending,Lunas,Dibatalkan',
            'notes'              => 'nullable|string',
        ]);

        $validated['invoice_number'] = 'INV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        $transaksi = Transaksi::create($validated);

        // Otomatis upgrade customer menjadi VIP Client HANYA untuk transaksi unit kendaraan yang berstatus Lunas
        if ($transaksi->status === 'Lunas' && $transaksi->isCarTransaction()) {
            $this->upgradeCustomerToVip($transaksi);
        }

        return redirect()->route('admin.transaksi.index')->with('success', 'Data Transaksi berhasil ditambahkan!');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['customer', 'sales', 'kendaraan', 'bookingService.kendaraan', 'bookingService.jenisService', 'details.sparepart', 'details.jenisService']);
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Menunggu Verifikasi,Menunggu Verifikasi Admin,DP 10% (Reserved),Lunas,Dibatalkan',
            'payment_method' => 'nullable|string',
        ]);

        $purchaseType = $transaksi->resolvePurchaseType();

        // Kebijakan: Transaksi Booking Fee 10% tidak langsung menjadi 'Lunas', melainkan 'DP 10% (Reserved)'
        if ($transaksi->isCarTransaction() && $purchaseType === 'booking_fee' && $validated['status'] === 'Lunas') {
            $validated['status'] = 'DP 10% (Reserved)';
        }

        $transaksi->update($validated);

        $extraMsgs = [];
        $kendaraan = $transaksi->resolveKendaraan();

        if ($transaksi->isCarTransaction() && $kendaraan) {
            if ($transaksi->status === 'DP 10% (Reserved)') {
                $kendaraan->update(['status' => 'Reserved']);
                $extraMsgs[] = 'Status unit kendaraan otomatis diubah menjadi Reserved.';
            } elseif ($transaksi->status === 'Lunas') {
                $kendaraan->update(['status' => 'Sold']);
                $extraMsgs[] = 'Status unit kendaraan otomatis diubah menjadi Sold.';
            }
        }

        if (in_array($transaksi->status, ['DP 10% (Reserved)', 'Lunas'], true) && $this->upgradeCustomerToVip($transaksi)) {
            $extraMsgs[] = 'Akun customer otomatis ditingkatkan menjadi VIP Client!';
        }

        // Kirim notifikasi perubahan status transaksi ke customer pemilik transaksi
        $transaksi->loadMissing('customer');
        if ($transaksi->customer) {
            $carLabel = $kendaraan ? Transaksi::formatVehicleName($kendaraan) : ('Invoice #' . $transaksi->invoice_number);
            $notifUrl = $transaksi->isCarTransaction()
                ? route('car.invoice', $transaksi->invoice_number)
                : (str_starts_with((string) $transaksi->invoice_number, 'INV-SP-')
                    ? route('sparepart.invoice', $transaksi->invoice_number)
                    : route('customer.profile'));
            $notifTitle = match ($transaksi->status) {
                'DP 10% (Reserved)' => 'DP 10% Terverifikasi (Unit Reserved)',
                'Lunas'             => 'Pembayaran Lunas Terverifikasi',
                'Dibatalkan'        => 'Transaksi Dibatalkan',
                default             => 'Status Transaksi Diperbarui',
            };
            UserNotification::notifyCustomer($transaksi->customer, [
                'category' => 'transaction',
                'title'    => $notifTitle,
                'message'  => "{$carLabel} (#{$transaksi->invoice_number}) kini berstatus {$transaksi->status}.",
                'url'      => $notifUrl,
            ]);
        }

        $extraText = !empty($extraMsgs) ? ' ' . implode(' ', $extraMsgs) : '';

        return redirect()->route('admin.transaksi.show', $transaksi->id)
            ->with('success', 'Status Transaksi berhasil diperbarui!' . $extraText);
    }

    private function upgradeCustomerToVip(Transaksi $transaksi): bool
    {
        // Kebijakan bisnis: hanya transaksi pembelian/reservasi unit kendaraan (INV-CAR-* / kendaraan_id)
        // yang memicu auto-upgrade VIP. Transaksi Sparepart & Booking Service TIDAK memicu auto-upgrade.
        if (!$transaksi->isCarTransaction() || !is_null($transaksi->booking_service_id)) {
            return false;
        }

        $transaksi->loadMissing('customer');
        $customer = $transaksi->customer;
        if (!$customer) {
            return false;
        }

        $changed = false;
        if (!$customer->isVip()) {
            $customer->update(['membership_tier' => 'vip']);
            $changed = true;
        }

        if (!empty($customer->email)) {
            User::where('email', $customer->email)->update(['membership_tier' => 'vip']);
        }

        return $changed;
    }

    public function destroy(Transaksi $transaksi)
    {
        $invoiceNumber = trim((string) ($transaksi->invoice_number ?? ''));
        $isCarTx = $transaksi->isCarTransaction();
        $kendaraan = $isCarTx ? $transaksi->resolveKendaraan() : null;
        $proofPath = $transaksi->payment_proof;

        // 1. Hapus seluruh notifikasi user yang berkaitan dengan invoice transaksi ini
        if ($invoiceNumber !== '' && Schema::hasTable('user_notifications')) {
            UserNotification::where('message', 'like', "%{$invoiceNumber}%")
                ->orWhere('url', 'like', "%{$invoiceNumber}%")
                ->delete();
        }

        // 2. Hapus file payment_proof dari storage jika ada
        if ($proofPath && !str_starts_with($proofPath, 'http://') && !str_starts_with($proofPath, 'https://') && Storage::disk('public')->exists($proofPath)) {
            Storage::disk('public')->delete($proofPath);
        }

        $deletedId = $transaksi->id;
        $transaksi->delete();

        // 3. Kembalikan status stok unit kendaraan ke Available jika tidak ada transaksi aktif lain pada unit tersebut
        if ($isCarTx && $kendaraan) {
            $hasOtherPaidTx = Transaksi::where('id', '!=', $deletedId)
                ->where('kendaraan_id', $kendaraan->id)
                ->whereIn('status', ['DP 10% (Reserved)', 'Lunas'])
                ->exists();

            if (!$hasOtherPaidTx) {
                $kendaraan->update(['status' => 'Available']);
            }
        }

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi, notifikasi terkait, dan bukti pembayaran berhasil dihapus!');
    }
}
