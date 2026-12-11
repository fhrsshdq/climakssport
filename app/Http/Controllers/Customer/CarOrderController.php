<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Kendaraan;
use App\Models\Sales;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CarOrderController extends Controller
{
    /**
     * Proses pengajuan Reserve Unit / Buy dari halaman detail mobil (/car/{id})
     * lalu simpan ke tabel transaksis agar langsung tampil di Data Transaksi admin.
     */
    public function reserve(Request $request, Kendaraan $kendaraan)
    {
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return redirect()->route('login', ['redirect' => route('car.show', $kendaraan->id)]);
        }

        $validated = $request->validate([
            'purchase_type'  => 'required|in:booking_fee,full_payment,settlement_90',
            'sales_id'       => 'nullable|integer|exists:sales,id',
            'payment_method' => 'required|string|max:100',
            'payment_proof'  => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'notes'          => 'nullable|string|max:500',
        ], [
            'purchase_type.required'  => 'Pilih skema pembayaran (Booking Fee, Full Payment, atau Pelunasan Sisa 90%).',
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'payment_proof.required'  => 'Unggah bukti transfer / pembayaran terlebih dahulu sebelum menerbitkan invoice.',
            'payment_proof.mimes'     => 'Bukti pembayaran harus berupa gambar (JPG, PNG, WebP) atau file PDF.',
            'payment_proof.max'       => 'Ukuran file bukti pembayaran maksimal 10 MB.',
        ]);

        // Cek status pembayaran customer pada unit kendaraan ini
        $webAuthUser = Auth::guard('web')->user();
        $paymentState = Transaksi::getCustomerCarPaymentState(
            $customer,
            $kendaraan,
            $webAuthUser instanceof User ? $webAuthUser : null
        );

        // Jika unit sudah lunas 100%, arahkan langsung ke invoice pelunasan tanpa membuat tagihan ganda
        if ($paymentState['is_fully_paid'] && $paymentState['final_paid_invoice']) {
            return redirect()
                ->route('car.invoice', $paymentState['final_paid_invoice']->invoice_number)
                ->with('success', 'Unit ini sudah berstatus LUNAS 100% atas nama akun Anda. Berikut invoice pelunasan resmi Anda.');
        }

        $otrPrice = (float) ($kendaraan->price ?? 0);
        $vehicleTitle = Transaksi::formatVehicleName($kendaraan);

        if ($paymentState['has_paid_booking_fee']) {
            // Jika sudah membayar Booking Fee 10% (DP Terverifikasi), otomatis kenakan Pelunasan Sisa Unit (90%)
            $effectivePurchaseType = 'settlement_90';
            $bookingPaidAmount = (float) $paymentState['booking_fee_paid_amount'];
            $totalAmount = max(0, round($otrPrice - $bookingPaidAmount));
            $schemeLabel = 'Pelunasan Sisa Unit (90%)';
            $refBookingInv = $paymentState['paid_booking_fee_tx']?->invoice_number;

            $orderSummary = "{$schemeLabel} — {$vehicleTitle} ({$kendaraan->year}) | Harga OTR: Rp "
                . number_format($otrPrice, 0, ',', '.')
                . ' | Potongan Booking Fee 10%: -Rp ' . number_format($bookingPaidAmount, 0, ',', '.')
                . ($refBookingInv ? " | Ref Invoice DP 10%: #{$refBookingInv}" : '');
        } else {
            // Pembelian awal (Booking Fee 10% atau Full Payment 100%)
            $effectivePurchaseType = $validated['purchase_type'] === 'booking_fee' ? 'booking_fee' : 'full_payment';
            $isBookingFee = $effectivePurchaseType === 'booking_fee';
            $totalAmount = $isBookingFee ? round($otrPrice * 0.10) : $otrPrice;
            $schemeLabel = $isBookingFee ? 'Reserve Unit (Booking Fee 10%)' : 'Pembelian Penuh (Full Payment OTR)';

            $orderSummary = "{$schemeLabel} — {$vehicleTitle} ({$kendaraan->year}) | Harga OTR: Rp "
                . number_format($otrPrice, 0, ',', '.');
        }

        if (!empty($validated['notes'])) {
            $orderSummary .= ' | Catatan: ' . trim($validated['notes']);
        }

        // Tentukan Sales Executive aktif: utamakan pilihan customer (jika aktif),
        // atau pertahankan sales dari Booking Fee sebelumnya saat pelunasan 90%,
        // lalu fallback otomatis ke Sales aktif pertama yang tersedia.
        $assignedSales = null;
        if ($request->filled('sales_id')) {
            $assignedSales = Sales::active()->find($request->sales_id);
        }
        if (!$assignedSales && $paymentState['has_paid_booking_fee'] && $paymentState['paid_booking_fee_tx']?->sales_id) {
            $assignedSales = Sales::active()->find($paymentState['paid_booking_fee_tx']->sales_id);
        }
        if (!$assignedSales) {
            $assignedSales = Sales::active()->orderBy('id')->first();
        }

        $invoiceNumber = 'INV-CAR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));
        $paymentProofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

        Transaksi::create([
            'invoice_number' => $invoiceNumber,
            'customer_id'    => $customer->id,
            'kendaraan_id'   => $kendaraan->id,
            'sales_id'       => $assignedSales ? $assignedSales->id : null,
            'purchase_type'  => $effectivePurchaseType,
            'total_amount'   => $totalAmount,
            'payment_method' => $validated['payment_method'],
            'payment_proof'  => $paymentProofPath,
            'status'         => 'Menunggu Verifikasi Admin',
            'notes'          => $orderSummary,
        ]);

        // Buat notifikasi transaksi baru untuk customer
        $notifTitle = match ($effectivePurchaseType) {
            'settlement_90' => 'Pelunasan Sisa 90% Diajukan',
            'full_payment'  => 'Pembelian Full Payment Diajukan',
            default         => 'Reserve DP 10% Diajukan',
        };
        UserNotification::notifyCustomer($customer, [
            'category' => 'transaction',
            'title'    => $notifTitle,
            'message'  => "{$vehicleTitle} — Invoice #{$invoiceNumber} (Rp " . number_format($totalAmount, 0, ',', '.') . ") sedang Menunggu Verifikasi Admin.",
            'url'      => route('car.invoice', $invoiceNumber),
        ]);

        $redirectMsg = $effectivePurchaseType === 'settlement_90'
            ? 'Bukti Pelunasan Sisa 90% berhasil dikirim & invoice terbit! Status saat ini Menunggu Verifikasi Admin.'
            : 'Bukti pembayaran berhasil dikirim & invoice digital terbit! Status saat ini Menunggu Verifikasi Admin.';

        return redirect()
            ->route('car.invoice', $invoiceNumber)
            ->with('success', $redirectMsg);
    }

    /**
     * Tampilkan halaman Invoice Digital & Simulasi Pembayaran Supercar.
     */
    public function invoice(string $invoice_number)
    {
        $transaksi = Transaksi::with(['customer', 'kendaraan', 'sales'])
            ->where('invoice_number', $invoice_number)
            ->firstOrFail();

        $kendaraan = $transaksi->resolveKendaraan();
        $purchaseType = $transaksi->resolvePurchaseType();
        $webAuthUser = Auth::guard('web')->user();
        $carPaymentState = $kendaraan
            ? Transaksi::getCustomerCarPaymentState(
                $transaksi->customer,
                $kendaraan,
                $webAuthUser instanceof User ? $webAuthUser : null
            )
            : null;

        $assignedSales = $transaksi->sales;
        if ($assignedSales) {
            $salesWhatsappNumber = $assignedSales->whatsapp_number ?: config('services.whatsapp.number');
            $salesWhatsappDisplay = $assignedSales->whatsapp ?: ($assignedSales->phone ?: config('services.whatsapp.local_number'));
            $salesExecutiveName = $assignedSales->name;
        } else {
            $salesWa = Sales::resolveActiveWhatsapp();
            $assignedSales = $salesWa['sales'];
            $salesWhatsappNumber = $salesWa['number'];
            $salesWhatsappDisplay = $assignedSales
                ? ($assignedSales->whatsapp ?: $assignedSales->phone)
                : config('services.whatsapp.local_number');
            $salesExecutiveName = $salesWa['name'];
        }

        return view('customer.cars.invoice', compact(
            'transaksi',
            'kendaraan',
            'purchaseType',
            'carPaymentState',
            'assignedSales',
            'salesWhatsappNumber',
            'salesWhatsappDisplay',
            'salesExecutiveName'
        ));
    }

    /**
     * Konfirmasi / simulasi pembayaran dari customer:
     * Status tidak langsung Lunas, melainkan 'Menunggu Verifikasi' hingga Admin memverifikasi
     * (DP 10% -> 'DP 10% (Reserved)', Pelunasan 90% / Full Payment -> 'Lunas').
     */
    public function simulatePayment(string $invoice_number)
    {
        $transaksi = Transaksi::with(['customer', 'kendaraan'])->where('invoice_number', $invoice_number)->firstOrFail();

        if (!in_array($transaksi->status, ['DP 10% (Reserved)', 'Lunas'], true)) {
            $transaksi->update(['status' => 'Menunggu Verifikasi Admin']);
        }

        $purchaseType = $transaksi->resolvePurchaseType();
        if ($purchaseType === 'booking_fee') {
            $msg = 'Konfirmasi pembayaran Booking Fee 10% telah dikirim! Status transaksi saat ini Menunggu Verifikasi Admin untuk menjadi DP 10% (Reserved).';
        } elseif ($purchaseType === 'settlement_90') {
            $msg = 'Konfirmasi Pelunasan Sisa 90% telah dikirim! Status transaksi saat ini Menunggu Verifikasi Admin untuk menjadi LUNAS 100%.';
        } else {
            $msg = 'Konfirmasi pembayaran Full Payment 100% telah dikirim! Status transaksi saat ini Menunggu Verifikasi Admin untuk menjadi LUNAS.';
        }

        return redirect()
            ->route('car.invoice', $invoice_number)
            ->with('success', $msg);
    }
}
