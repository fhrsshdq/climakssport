<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Sparepart extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'kategori_sparepart_id',
        'name',
        'sku',
        'price',
        'stock',
        'description',
        'image',
    ];
    
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriSparepart::class, 'kategori_sparepart_id');
    }

    public function jenisServices(): BelongsToMany
    {
        return $this->belongsToMany(JenisService::class, 'jenis_service_sparepart')
                    ->withPivot('quantity', 'notes')
                    ->withTimestamps();
    }
}
