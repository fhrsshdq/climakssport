<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'name',
        'badge',
        'collection_title',
        'subtitle',
        'tagline',
        'slogan',
        'origin',
        'desc',
        'cover_image',
        'hero_img',
        'video_path',
        'video_url',
        'logo',
        'accent_color',
        'accent_hex',
        'keywords',
        'order',
        'is_active',
    ];

    protected $casts = [
        'keywords' => 'array',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * URL untuk cover image kartu showcase (persis di screenshot user)
     */
    public function getCoverImageUrlAttribute(): string
    {
        if ($this->cover_image) {
            if (Str::startsWith($this->cover_image, ['http://', 'https://'])) {
                return $this->cover_image;
            }
            return asset('storage/' . $this->cover_image);
        }

        return $this->hero_img_url ?: 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop';
    }

    /**
     * URL untuk gambar hero banner halaman /brand/{slug}
     */
    public function getHeroImgUrlAttribute(): ?string
    {
        if (!$this->hero_img) {
            return null;
        }

        if (Str::startsWith($this->hero_img, ['http://', 'https://', '/'])) {
            return $this->hero_img;
        }

        return asset('storage/' . $this->hero_img);
    }

    /**
     * URL video yang dapat diputar (file upload storage, URL eksternal, atau default)
     */
    public function getVideoSourceAttribute(): ?string
    {
        if ($this->video_path) {
            return asset('storage/' . $this->video_path);
        }

        if ($this->video_url) {
            return $this->video_url;
        }

        return null;
    }

    /**
     * Hitung total unit mobil yang terdaftar untuk merk ini
     */
    public function getVehicleCountAttribute(): int
    {
        $kw = $this->keywords ?: [$this->slug, strtolower($this->name)];
        return Kendaraan::where(function ($q) use ($kw) {
            foreach ($kw as $k) {
                $q->orWhere('brand', 'LIKE', "%{$k}%");
            }
        })->count();
    }
}
