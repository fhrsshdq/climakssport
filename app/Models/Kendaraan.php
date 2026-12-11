<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'kategori_kendaraan_id',
        'name',
        'brand',
        'model',
        'engine',
        'power',
        'torque',
        'acceleration',
        'top_speed',
        'transmission',
        'drive_type',
        'fuel_type',
        'status',
        'year',
        'price',
        'description',
        'features',
        'image',
        'sort_order'
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    protected $appends = [
        'image_url',
        'brand_key',
        'category_key',
        'short_power',
        'short_acceleration',
        'exterior_color',
        'interior_color',
        'limited_to',
        'car_id_code',
        'specs_origin',
        'warranty',
        'kilometer',
        'body_type',
        'key_features'
    ];

    public function getBodyTypeAttribute(): ?string
    {
        return $this->attributes['body_type'] ?? ($this->features['body_type'] ?? null);
    }

    public function getKeyFeaturesAttribute(): array
    {
        $features = $this->features;
        if (is_string($features)) {
            $features = json_decode($features, true) ?? [];
        }
        if (!is_array($features)) return [];
        if (!empty($features['key_features']) && is_array($features['key_features'])) {
            return $features['key_features'];
        }
        if (array_is_list($features)) {
            return $features;
        }
        return [];
    }

    public function getExteriorColorAttribute(): ?string
    {
        return $this->attributes['exterior_color'] ?? ($this->features['exterior_color'] ?? null);
    }

    public function getInteriorColorAttribute(): ?string
    {
        return $this->attributes['interior_color'] ?? ($this->features['interior_color'] ?? null);
    }

    public function getLimitedToAttribute(): ?string
    {
        return $this->attributes['limited_to'] ?? ($this->features['limited_to'] ?? null);
    }

    public function getCarIdCodeAttribute(): ?string
    {
        return $this->attributes['car_id_code'] ?? ($this->features['car_id_code'] ?? null);
    }

    public function getSpecsOriginAttribute(): ?string
    {
        return $this->attributes['specs_origin'] ?? ($this->features['specs_origin'] ?? 'EUROPE SPECS');
    }

    public function getWarrantyAttribute(): ?string
    {
        return $this->attributes['warranty'] ?? ($this->features['warranty'] ?? 'Garansi CBU Resmi');
    }

    public function getKilometerAttribute(): ?string
    {
        return $this->attributes['kilometer'] ?? ($this->features['kilometer'] ?? '0 KM');
    }

    public function getGalleryPhotosAttribute(): array
    {
        $gallery = $this->features['gallery'] ?? [];
        if (is_string($gallery)) {
            $gallery = json_decode($gallery, true) ?? [];
        }
        return is_array($gallery) ? $gallery : [];
    }

    /**
     * Daftar URL galeri terurut & bebas duplikat (menyamakan URL penuh http://.../storage/... dengan /storage/...).
     * Foto utama ($this->image_url) selalu berada di indeks 0 tanpa kembar di indeks berikutnya.
     */
    public function getUniqueGalleryUrlsAttribute(): array
    {
        $candidates = [];
        if (!empty($this->image)) {
            $candidates[] = $this->image_url;
        }
        foreach ($this->gallery_photos as $photo) {
            if (is_string($photo) && trim($photo) !== '') {
                $candidates[] = trim($photo);
            }
        }

        $result = [];
        $seenKeys = [];

        foreach ($candidates as $rawUrl) {
            $displayUrl = self::formatGalleryDisplayUrl($rawUrl);
            $canonicalKey = self::canonicalMediaKey($displayUrl);

            if ($canonicalKey === '' || isset($seenKeys[$canonicalKey])) {
                continue;
            }

            $seenKeys[$canonicalKey] = true;
            $result[] = $displayUrl;
        }

        return $result;
    }

    public static function formatGalleryDisplayUrl(string $rawUrl): string
    {
        $rawUrl = trim($rawUrl);
        if ($rawUrl === '') {
            return '';
        }
        if (str_starts_with($rawUrl, 'http://') || str_starts_with($rawUrl, 'https://') || str_starts_with($rawUrl, 'data:image/')) {
            return $rawUrl;
        }
        $clean = ltrim($rawUrl, '/');
        if (str_starts_with($clean, 'storage/') || str_starts_with($clean, 'images/')) {
            return asset($clean);
        }
        if (file_exists(public_path($clean))) {
            return asset($clean);
        }
        return asset('storage/' . $clean);
    }

    public static function canonicalMediaKey(string $url): string
    {
        $url = trim($url);
        if ($url === '') {
            return '';
        }
        // Samakan http://127.0.0.1:8000/storage/... , http://localhost/storage/... , /storage/... , storage/...
        if (preg_match('#(?:https?://[^/]+)?/(storage/.+|images/.+)$#i', $url, $m)) {
            return '/' . strtolower(ltrim($m[1], '/'));
        }
        if (str_starts_with(strtolower($url), 'storage/') || str_starts_with(strtolower($url), 'images/')) {
            return '/' . strtolower(ltrim($url, '/'));
        }
        if (str_starts_with(strtolower($url), 'kendaraan/')) {
            return '/storage/' . strtolower(ltrim($url, '/'));
        }
        return strtolower($url);
    }

    public function kategori() {
        return $this->belongsTo(KategoriKendaraan::class, 'kategori_kendaraan_id');
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop';
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }
        $cleanPath = ltrim($this->image, '/');
        if (file_exists(public_path($cleanPath))) {
            return asset($cleanPath);
        }
        return asset('storage/' . $cleanPath);
    }

    public function getBrandKeyAttribute(): string
    {
        $b = strtolower($this->brand ?? '');
        if (str_contains($b, 'mercedes') || str_contains($b, 'amg') || str_contains($b, 'maybach')) return 'mercedes-benz';
        if (str_contains($b, 'bmw')) return 'bmw';
        if (str_contains($b, 'lambo')) return 'lamborghini';
        if (str_contains($b, 'porsche')) return 'porsche';
        if (str_contains($b, 'ferrari')) return 'ferrari';
        if (str_contains($b, 'mclaren')) return 'mclaren';
        return \Illuminate\Support\Str::slug($this->brand ?? 'supercar');
    }

    public function getCategoryKeyAttribute(): string
    {
        $cat = strtolower($this->kategori->name ?? '');
        if (str_contains($cat, 'hypercar') || str_contains($cat, 'limited')) return 'hypercar';
        if (str_contains($cat, 'luxury') || str_contains($cat, 'grand tourer')) return 'luxury';
        if (str_contains($cat, 'suv') || str_contains($cat, 'offroad')) return 'suv';
        if (str_contains($cat, 'electric') || str_contains($cat, 'ev')) return 'ev';
        if (str_contains($cat, 'track') || str_contains($cat, 'performance')) return 'track';
        return \Illuminate\Support\Str::slug($this->kategori->name ?? 'track');
    }

    public function getShortPowerAttribute(): string
    {
        if (!$this->power) return '500+ HP';
        if (preg_match('/(\d+[\.\,]?\d*)\s*HP/i', $this->power, $m)) {
            return $m[0];
        }
        return $this->power;
    }

    public function getShortAccelerationAttribute(): string
    {
        if (!$this->acceleration) return '3.2s';
        if (preg_match('/(\d+[\.\,]?\d*)\s*(Detik|s)/i', $this->acceleration, $m)) {
            return $m[1] . 's';
        }
        return $this->acceleration;
    }
}