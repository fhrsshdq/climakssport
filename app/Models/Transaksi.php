<?php

namespace App\Models;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'booking_service_id',
        'kendaraan_id',
        'sales_id',
        'purchase_type',
        'total_amount',
        'payment_method',
        'payment_proof',
        'status',
        'notes',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function bookingService()
    {
        return $this->belongsTo(BookingService::class);
    }

    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class);
    }

    public function sales()
    {
        return $this->belongsTo(Sales::class);
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function isCarTransaction(): bool
    {
        return !is_null($this->kendaraan_id)
            || str_starts_with((string) $this->invoice_number, 'INV-CAR-');
    }

    /**
     * Format nama kendaraan agar brand tidak tampil ganda
     * (misal: "Lamborghini Aventador SVJ", bukan "Lamborghini Lamborghini Aventador SVJ").
     */
    public static function formatVehicleName(?Kendaraan $car): string
    {
        if (!$car) {
            return '';
        }

        $brand = trim((string) ($car->brand ?? ''));
        $name = trim((string) ($car->name ?? ''));

        if ($brand === '') {
            return $name;
        }
        if ($name === '') {
            return $brand;
        }

        if (stripos($name, $brand) === 0) {
            return $name;
        }

        $brandFirstWord = explode('-', str_replace(' ', '-', $brand))[0];
        if ($brandFirstWord !== '' && strlen($brandFirstWord) >= 3 && stripos($name, $brandFirstWord) === 0) {
            return $name;
        }

        return $brand . ' ' . $name;
    }

    public function getVehicleDisplayNameAttribute(): string
    {
        $car = $this->resolveKendaraan();
        return self::formatVehicleName($car);
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        if (empty($this->payment_proof)) {
            return null;
        }
        if (str_starts_with($this->payment_proof, 'http://') || str_starts_with($this->payment_proof, 'https://') || str_starts_with($this->payment_proof, '/')) {
            return $this->payment_proof;
        }
        return asset('storage/' . $this->payment_proof);
    }

    /**
     * Tentukan skema pembayaran transaksi unit kendaraan:
     * 'booking_fee' | 'settlement_90' | 'full_payment' | null
     */
    public function resolvePurchaseType(): ?string
    {
        if (!empty($this->purchase_type)) {
            return $this->purchase_type;
        }

        $notesLower = strtolower((string) ($this->notes ?? ''));

        if (str_contains($notesLower, 'pelunasan') || str_contains($notesLower, 'sisa unit') || str_contains($notesLower, '90%')) {
            return 'settlement_90';
        }

        if (str_contains($notesLower, 'booking fee') || str_contains($notesLower, '10%')) {
            return 'booking_fee';
        }

        if (str_contains($notesLower, 'full payment') || str_contains($notesLower, 'pembelian penuh') || str_contains($notesLower, '100%')) {
            return 'full_payment';
        }

        return $this->isCarTransaction() ? 'full_payment' : null;
    }

    public function getPurchaseSchemeLabelAttribute(): string
    {
        return match ($this->resolvePurchaseType()) {
            'booking_fee'   => 'Booking Fee 10%',
            'settlement_90' => 'Pelunasan Sisa 90%',
            'full_payment'  => 'Full Payment 100%',
            default         => 'Pembelian Unit',
        };
    }

    /**
     * Resolusi unit Kendaraan (mengutamakan foreign key kendaraan_id,
     * lalu fallback mencocokkan nama mobil pada notes untuk transaksi lama).
     */
    public function resolveKendaraan(?Collection $allCars = null): ?Kendaraan
    {
        if ($this->kendaraan_id) {
            if ($this->relationLoaded('kendaraan') && $this->kendaraan) {
                return $this->kendaraan;
            }
            if ($allCars) {
                $found = $allCars->firstWhere('id', $this->kendaraan_id);
                if ($found) {
                    return $found;
                }
            }
            $car = $this->kendaraan()->first();
            if ($car) {
                return $car;
            }
        }

        $notes = (string) ($this->notes ?? '');
        if ($notes === '') {
            return null;
        }

        $cars = $allCars ?? Kendaraan::all();
        $notesLower = strtolower($notes);

        // Urutkan dari nama terpanjang agar tidak salah cocokkan substring pendek
        $sortedCars = $cars->sortByDesc(fn ($c) => strlen((string) $c->name));

        foreach ($sortedCars as $car) {
            $fullName = strtolower(trim($car->brand . ' ' . $car->name));
            $carName = strtolower(trim((string) $car->name));

            if ($fullName !== '' && str_contains($notesLower, $fullName)) {
                return $car;
            }
            if ($carName !== '' && str_contains($notesLower, $carName)) {
                return $car;
            }
        }

        return null;
    }

    /**
     * Ambil daftar customer_id yang berasosiasi dengan user/customer yang sedang login
     * (berdasarkan ID maupun email yang sama).
     */
    public static function resolveCustomerIdsForAccount(?Customer $customer = null, ?Authenticatable $webUser = null): array
    {
        $ids = [];

        if ($customer) {
            $ids[] = (int) $customer->id;
            if (!empty($customer->email)) {
                $sameEmailIds = Customer::where('email', $customer->email)->pluck('id')->map(fn ($id) => (int) $id)->all();
                $ids = array_merge($ids, $sameEmailIds);
            }
        } elseif ($webUser instanceof User && !empty($webUser->email)) {
            $sameEmailIds = Customer::where('email', $webUser->email)->pluck('id')->map(fn ($id) => (int) $id)->all();
            $ids = array_merge($ids, $sameEmailIds);
        } elseif ($webUser instanceof Customer) {
            $ids[] = (int) $webUser->id;
            if (!empty($webUser->email)) {
                $sameEmailIds = Customer::where('email', $webUser->email)->pluck('id')->map(fn ($id) => (int) $id)->all();
                $ids = array_merge($ids, $sameEmailIds);
            }
        }

        return array_values(array_unique(array_filter($ids)));
    }

    /**
     * Ambil seluruh transaksi pembelian/reservasi kendaraan milik user yang sedang login.
     */
    public static function getCarTransactionsForAccount(?Customer $customer = null, ?Authenticatable $webUser = null): Collection
    {
        $customerIds = self::resolveCustomerIdsForAccount($customer, $webUser);
        if (empty($customerIds)) {
            return collect();
        }

        return self::with(['kendaraan', 'customer'])
            ->whereIn('customer_id', $customerIds)
            ->where(function ($q) {
                $q->whereNotNull('kendaraan_id')
                    ->orWhere('invoice_number', 'LIKE', 'INV-CAR-%');
            })
            ->latest()
            ->get();
    }

    /**
     * Hitung status pembayaran user terhadap 1 unit kendaraan tertentu:
     * - Apakah sudah bayar Booking Fee 10% (Lunas)
     * - Berapa nominal Booking Fee terbayar & sisa pelunasan 90%
     * - Apakah sudah Lunas 100% (Full Payment atau Booking Fee 10% + Pelunasan 90%)
     */
    public static function getCustomerCarPaymentState(?Customer $customer, Kendaraan $kendaraan, ?Authenticatable $webUser = null): array
    {
        $otrPrice = (float) ($kendaraan->price ?? 0);
        $defaultBookingFee = round($otrPrice * 0.10);
        $defaultRemaining90 = max(0, round($otrPrice - $defaultBookingFee));

        $defaultState = [
            'has_paid_booking_fee'    => false,
            'is_fully_paid'           => false,
            'otr_price'               => $otrPrice,
            'booking_fee_paid_amount' => 0.0,
            'remaining_amount'        => $defaultRemaining90,
            'paid_booking_fee_tx'     => null,
            'paid_settlement_tx'      => null,
            'paid_full_tx'            => null,
            'final_paid_invoice'      => null,
            'pending_settlement_tx'   => null,
            'pending_tx'              => null,
        ];

        $allUserCarTxs = self::getCarTransactionsForAccount($customer, $webUser);
        if ($allUserCarTxs->isEmpty()) {
            return $defaultState;
        }

        $allCars = Kendaraan::all();
        $carTxs = $allUserCarTxs->filter(function (Transaksi $tx) use ($kendaraan, $allCars) {
            if ((int) $tx->kendaraan_id === (int) $kendaraan->id) {
                return true;
            }
            if (is_null($tx->kendaraan_id)) {
                $resolved = $tx->resolveKendaraan($allCars);
                return $resolved && (int) $resolved->id === (int) $kendaraan->id;
            }
            return false;
        })->values();

        if ($carTxs->isEmpty()) {
            return $defaultState;
        }

        $isFullySettledStatus = fn (Transaksi $tx) => in_array(strtolower(trim((string) $tx->status)), ['lunas', 'paid', 'selesai'], true);
        $isBookingFeeVerified = fn (Transaksi $tx) => in_array(strtolower(trim((string) $tx->status)), ['dp 10% (reserved)', 'lunas', 'paid', 'selesai'], true);
        $isPending = fn (Transaksi $tx) => in_array(strtolower(trim((string) $tx->status)), ['pending', 'menunggu', 'menunggu verifikasi', 'menunggu verifikasi admin'], true);

        $paidFullTx = $carTxs->first(fn (Transaksi $tx) => $isFullySettledStatus($tx) && $tx->resolvePurchaseType() === 'full_payment');
        $paidSettlementTx = $carTxs->first(fn (Transaksi $tx) => $isFullySettledStatus($tx) && $tx->resolvePurchaseType() === 'settlement_90');
        $paidBookingFeeTx = $carTxs->first(fn (Transaksi $tx) => $isBookingFeeVerified($tx) && $tx->resolvePurchaseType() === 'booking_fee');
        $pendingSettlementTx = $carTxs->first(fn (Transaksi $tx) => $isPending($tx) && $tx->resolvePurchaseType() === 'settlement_90');
        $pendingTx = $carTxs->first(fn (Transaksi $tx) => $isPending($tx));

        $isFullyPaid = (bool) ($paidFullTx || $paidSettlementTx);
        $hasPaidBookingFee = (bool) $paidBookingFeeTx;

        $bookingFeePaidAmount = $paidBookingFeeTx ? (float) $paidBookingFeeTx->total_amount : 0.0;
        $remainingAmount = $hasPaidBookingFee
            ? max(0, round($otrPrice - $bookingFeePaidAmount))
            : $defaultRemaining90;

        $finalPaidInvoice = $paidSettlementTx ?? $paidFullTx;

        return [
            'has_paid_booking_fee'    => $hasPaidBookingFee,
            'is_fully_paid'           => $isFullyPaid,
            'otr_price'               => $otrPrice,
            'booking_fee_paid_amount' => $bookingFeePaidAmount,
            'remaining_amount'        => $remainingAmount,
            'paid_booking_fee_tx'     => $paidBookingFeeTx,
            'paid_settlement_tx'      => $paidSettlementTx,
            'paid_full_tx'            => $paidFullTx,
            'final_paid_invoice'      => $finalPaidInvoice,
            'pending_settlement_tx'   => $pendingSettlementTx,
            'pending_tx'              => $pendingTx,
        ];
    }
}

