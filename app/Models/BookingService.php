<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingService extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'customer_id', 
        'transaksi_id',
        'kendaraan_id', 
        'custom_vehicle_name',
        'jenis_service_id', 
        'schedule_date', 
        'schedule_time', 
        'service_location',
        'police_number', 
        'complaint', 
        'estimated_cost',
        'technician_notes',
        'status'
    ];

    protected $casts = [
        'estimated_cost' => 'decimal:2',
    ];

    /**
     * Biaya efektif: biaya hasil diagnosa admin, atau estimasi paket. Null jika belum ada (Menunggu Diagnosa).
     */
    public function getEffectiveCostAttribute(): ?float
    {
        $own = (float) ($this->estimated_cost ?? 0);
        if ($own > 0) {
            return $own;
        }
        $pkg = (float) ($this->jenisService?->estimated_cost ?? 0);
        return $pkg > 0 ? $pkg : null;
    }
    
    public function customer() {
        return $this->belongsTo(Customer::class);
    }
    public function kendaraan() {
        return $this->belongsTo(Kendaraan::class);
    }
    public function jenisService() {
        return $this->belongsTo(JenisService::class);
    }
    public function transaksi() {
        return $this->belongsTo(Transaksi::class);
    }

    /**
     * Nama kendaraan (dari katalog showroom atau kustom pemilik).
     */
    public function getVehicleDisplayNameAttribute() {
        if ($this->kendaraan) {
            return $this->kendaraan->brand . ' ' . $this->kendaraan->name;
        }
        return $this->custom_vehicle_name ?: 'Supercar Client';
    }
}
