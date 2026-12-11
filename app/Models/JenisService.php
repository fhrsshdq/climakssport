<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class JenisService extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'category',
        'description',
        'parts_replaced',
        'inspection_points',
        'advantages',
        'features',
        'estimated_cost',
        'estimated_duration',
        'warranty',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'estimated_cost' => 'decimal:2',
    ];

    /**
     * Relasi ke Inventaris Sparepart yang diganti dalam paket servis ini
     */
    public function spareparts(): BelongsToMany
    {
        return $this->belongsToMany(Sparepart::class, 'jenis_service_sparepart')
                    ->withPivot('quantity', 'notes')
                    ->withTimestamps();
    }

    /**
     * Total nilai suku cadang yang digunakan dalam paket ini
     */
    public function getSparepartsSubtotalAttribute(): float
    {
        if ($this->relationLoaded('spareparts')) {
            return (float) $this->spareparts->sum(fn($s) => ((float) $s->price) * ($s->pivot->quantity ?? 1));
        }
        return (float) $this->spareparts()->get()->sum(fn($s) => ((float) $s->price) * ($s->pivot->quantity ?? 1));
    }

    /**
     * Helper parsing string baris demi baris menjadi array
     */
    private function parseLines(?string $content): array
    {
        if (empty($content)) {
            return [];
        }

        if (is_string($content) && (str_starts_with($content, '[') || str_starts_with($content, '{'))) {
            $decoded = json_decode($content, true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return array_values(array_filter(array_map('trim', explode("\n", str_replace("\r", "", $content)))));
    }

    /**
     * Daftar item / sparepart yang diganti
     * Prioritaskan dari relasi sparepart inventaris, jika belum ada gunakan teks
     */
    public function getPartsListAttribute(): array
    {
        $hasRelation = $this->relationLoaded('spareparts') ? $this->spareparts->isNotEmpty() : $this->spareparts()->exists();
        if ($hasRelation) {
            $parts = $this->relationLoaded('spareparts') ? $this->spareparts : $this->spareparts()->get();
            return $parts->map(function ($s) {
                $qty = $s->pivot->quantity ?? 1;
                return $qty > 1 ? "{$s->name} ({$qty}x)" : $s->name;
            })->all();
        }

        return $this->parseLines($this->parts_replaced);
    }

    /**
     * Daftar cakupan pengerjaan & titik inspeksi yang diservis
     */
    public function getInspectionListAttribute(): array
    {
        return $this->parseLines($this->inspection_points);
    }

    /**
     * Daftar keunggulan kenapa harus servis di showroom Climax Sport
     */
    public function getAdvantagesListAttribute(): array
    {
        return $this->parseLines($this->advantages);
    }

    /**
     * Legacy features fallback
     */
    public function getFeatureListAttribute(): array
    {
        $points = $this->getInspectionListAttribute();
        if (!empty($points)) {
            return $points;
        }
        return $this->parseLines($this->features);
    }
}
