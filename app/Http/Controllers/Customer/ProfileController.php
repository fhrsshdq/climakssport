<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ReservasiTestDrive;
use App\Models\BookingService;
use App\Models\Kendaraan;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\UserNotification;

class ProfileController extends Controller
{
    /**
     * Display the dedicated customer profile platform / VIP concierge portal.
     */
    /**
     * Customer membatalkan reservasi servis yang masih Pending / Menunggu.
     */
    public function cancelServiceBooking(Request $request, int $booking)
    {
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return redirect()->route('login');
        }

        $bk = BookingService::where('customer_id', $customer->id)->findOrFail($booking);

        if (!in_array(strtolower(trim((string) $bk->status)), ['pending', 'menunggu'], true)) {
            return redirect()->route('customer.profile')
                ->withErrors(['booking' => 'Hanya reservasi berstatus menunggu yang dapat dibatalkan.']);
        }

        $bk->update(['status' => 'Dibatalkan']);

        return redirect()->route('customer.profile')
            ->with('success', 'Reservasi servis berhasil dibatalkan.');
    }

    /**
     * Customer membatalkan reservasi Test Drive / Showroom Viewing yang masih Menunggu.
     */
    public function cancelTestDrive(Request $request, int $reservasi)
    {
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return redirect()->route('login');
        }

        $td = ReservasiTestDrive::where('customer_id', $customer->id)->findOrFail($reservasi);

        if (!in_array(strtolower(trim((string) $td->status)), ['pending', 'menunggu'], true)) {
            return redirect()->route('customer.profile')
                ->withErrors(['testdrive' => 'Hanya jadwal berstatus menunggu konfirmasi yang dapat dibatalkan.']);
        }

        $td->update(['status' => 'Dibatalkan']);

        return redirect()->route('customer.profile')
            ->with('success', 'Jadwal Test Drive / Showroom Viewing berhasil dibatalkan.');
    }

    /**
     * Tandai seluruh notifikasi milik customer yang sedang login sebagai sudah dibaca (is_read = true).
     */
    public function markNotificationsRead(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        UserNotification::queryForCustomer($customer)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'status'       => 'ok',
            'unread_count' => 0,
        ]);
    }

    /**
     * Hapus seluruh riwayat notifikasi milik customer yang sedang login.
     */
    public function clearNotifications(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return response()->json(['status' => 'unauthenticated'], 401);
        }

        UserNotification::queryForCustomer($customer)->delete();

        return response()->json([
            'status'       => 'ok',
            'unread_count' => 0,
        ]);
    }

    public function index(Request $request)
    {
        $customer = Auth::guard('customer')->user();
        if (!$customer) {
            return redirect()->route('login');
        }

        $myTestDrives = ReservasiTestDrive::where('customer_id', $customer->id)
            ->with(['kendaraan', 'sales'])
            ->latest()
            ->get();

        $myBookings = BookingService::where('customer_id', $customer->id)
            ->with(['kendaraan', 'jenisService', 'transaksi'])
            ->latest()
            ->get();

        // Seluruh transaksi pembelian & reservasi unit kendaraan milik user (berdasarkan customer_id & email)
        $allCars = Kendaraan::all();
        $webAuthUser = Auth::guard('web')->user();
        $rawCarTransactions = Transaksi::getCarTransactionsForAccount(
            $customer,
            $webAuthUser instanceof User ? $webAuthUser : null
        );

        // Kelompokkan status pelunasan per kendaraan agar tombol 'Lunasi Sisa 90%' akurat
        $settledCarIds = [];
        $pendingSettlementByCarId = [];

        foreach ($rawCarTransactions as $tx) {
            $car = $tx->resolveKendaraan($allCars);
            if (!$car) {
                continue;
            }
            $type = $tx->resolvePurchaseType();
            $statusLower = strtolower(trim((string) $tx->status));
            $isPaid = in_array($statusLower, ['lunas', 'paid', 'selesai'], true);
            $isPending = in_array($statusLower, ['pending', 'menunggu', 'menunggu verifikasi', 'menunggu verifikasi admin'], true);

            if ($isPaid && in_array($type, ['full_payment', 'settlement_90'], true)) {
                $settledCarIds[$car->id] = true;
            }

            if ($isPending && $type === 'settlement_90' && !isset($pendingSettlementByCarId[$car->id])) {
                $pendingSettlementByCarId[$car->id] = $tx;
            }
        }

        // Susun item terstruktur untuk ditampilkan di Riwayat Transaksi & Invoice Unit
        $shownSettlementPromptCarIds = [];
        $carTransactions = $rawCarTransactions->map(function (Transaksi $tx) use ($allCars, $settledCarIds, $pendingSettlementByCarId, &$shownSettlementPromptCarIds) {
            $car = $tx->resolveKendaraan($allCars);
            $type = $tx->resolvePurchaseType();
            $statusLower = strtolower(trim((string) $tx->status));
            $isPaid = in_array($statusLower, ['lunas', 'paid', 'selesai'], true)
                || ($type === 'booking_fee' && $statusLower === 'dp 10% (reserved)');

            $otrPrice = $car ? (float) ($car->price ?? 0) : 0.0;
            $paidAmount = (float) ($tx->total_amount ?? 0);
            $remaining90 = $otrPrice > 0 ? max(0, round($otrPrice - $paidAmount)) : round($paidAmount * 9);

            $needsSettlement90 = false;
            $pendingSettlementTx = null;

            if (
                $car
                && $type === 'booking_fee'
                && $isPaid
                && empty($settledCarIds[$car->id])
                && empty($shownSettlementPromptCarIds[$car->id])
            ) {
                $needsSettlement90 = true;
                $pendingSettlementTx = $pendingSettlementByCarId[$car->id] ?? null;
                $shownSettlementPromptCarIds[$car->id] = true;
            }

            return (object) [
                'transaksi'             => $tx,
                'kendaraan'             => $car,
                'purchase_type'         => $type,
                'scheme_label'          => $tx->purchase_scheme_label,
                'is_paid'               => $isPaid,
                'otr_price'             => $otrPrice,
                'remaining_90_amount'   => $remaining90,
                'needs_settlement_90'   => $needsSettlement90,
                'is_unit_fully_paid'    => $car ? !empty($settledCarIds[$car->id]) : ($isPaid && in_array($type, ['full_payment', 'settlement_90'], true)),
                'pending_settlement_tx' => $pendingSettlementTx,
            ];
        });

        $featuredSupercars = Kendaraan::latest()->take(6)->get();
        $myNotifications = \Illuminate\Support\Facades\Schema::hasTable('user_notifications')
            ? UserNotification::queryForCustomer($customer)->latest()->get()
            : collect();

        $isVip = $customer->isVip();

        $activeTestDrivesCount = $myTestDrives->filter(fn ($t) => in_array(strtolower(trim((string) $t->status)), ['pending', 'menunggu', 'approved', 'disetujui', 'confirmed', 'dikonfirmasi'], true))->count();

        $stats = [
            'total_test_drives'   => $myTestDrives->count(),
            'active_test_drives'  => $activeTestDrivesCount,
            'total_services'      => $myBookings->count(),
            'total_car_orders'    => $carTransactions->count(),
            'pending_settlements' => $carTransactions->where('needs_settlement_90', true)->count(),
            'active_bookings'     => $myBookings->filter(fn ($b) => in_array(strtolower(trim((string) $b->status)), ['pending', 'menunggu', 'dikonfirmasi', 'confirmed', 'proses', 'diproses', 'in_progress', 'pengerjaan'], true))->count()
                                   + $activeTestDrivesCount,
            'member_tier'         => $isVip ? 'VIP CLIENT' : 'REGULAR MEMBER',
            'is_vip'              => $isVip,
            'member_id'           => ($isVip ? 'CS-VIP-' : 'CS-REG-') . str_pad($customer->id, 4, '0', STR_PAD_LEFT),
        ];

        return view('customer.profile.index', compact(
            'customer',
            'myTestDrives',
            'myBookings',
            'carTransactions',
            'featuredSupercars',
            'myNotifications',
            'stats'
        ));
    }
}

