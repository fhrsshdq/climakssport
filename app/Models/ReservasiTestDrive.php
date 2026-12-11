<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservasiTestDrive extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'customer_id',
        'kendaraan_id',
        'sales_id',
        'schedule_date',
        'schedule_time',
        'test_drive_location',
        'status',
        'is_vip_priority',
        'notes',
    ];
    
    protected $casts = [
        'schedule_date'   => 'date',
        'is_vip_priority' => 'boolean',
    ];

    
    public function customer() {
        return $this->belongsTo(Customer::class);
    }
    public function kendaraan() {
        return $this->belongsTo(Kendaraan::class);
    }
    public function sales() {
        return $this->belongsTo(Sales::class);
    }
}