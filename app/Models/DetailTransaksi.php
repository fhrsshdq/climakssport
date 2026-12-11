<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'transaksi_id', 
        'sparepart_id', 
        'jenis_service_id',
        'item_name',
        'quantity', 
        'unit_price', 
        'subtotal'
    ];
    
    public function transaksi() {
        return $this->belongsTo(Transaksi::class);
    }
    public function sparepart() {
        return $this->belongsTo(Sparepart::class);
    }
    public function jenisService() {
        return $this->belongsTo(JenisService::class);
    }

    public function getItemDisplayNameAttribute() {
        if ($this->item_name) {
            return $this->item_name;
        }
        if ($this->jenisService) {
            return $this->jenisService->name;
        }
        if ($this->sparepart) {
            return $this->sparepart->name;
        }
        return 'Layanan Servis Supercar';
    }
}
