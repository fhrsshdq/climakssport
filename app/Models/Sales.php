<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'whatsapp', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope hanya untuk Tim Sales yang berstatus aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Normalisasi nomor WhatsApp / telepon sales ke format internasional wa.me (62...).
     */
    public static function normalizeWhatsappNumber(?string $rawNumber): ?string
    {
        if (empty($rawNumber)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $rawNumber);
        if (empty($digits)) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return $digits;
    }

    /**
     * Nomor WA siap pakai untuk tautan https://wa.me/{number}
     */
    public function getWhatsappNumberAttribute(): ?string
    {
        return self::normalizeWhatsappNumber($this->whatsapp ?: $this->phone);
    }

    /**
     * Ambil kontak WhatsApp Sales Executive aktif secara dinamis dari database,
     * dengan fallback ke config('services.whatsapp.number') jika belum ada sales aktif.
     */
    public static function resolveActiveWhatsapp(?self $preferredSales = null): array
    {
        if ($preferredSales && $preferredSales->is_active && $preferredSales->whatsapp_number) {
            return [
                'sales'  => $preferredSales,
                'number' => $preferredSales->whatsapp_number,
                'name'   => $preferredSales->name,
            ];
        }

        $activeSalesList = self::active()->orderBy('id')->get();
        foreach ($activeSalesList as $sales) {
            $waNumber = $sales->whatsapp_number;
            if ($waNumber) {
                return [
                    'sales'  => $sales,
                    'number' => $waNumber,
                    'name'   => $sales->name,
                ];
            }
        }

        return [
            'sales'  => null,
            'number' => config('services.whatsapp.number'),
            'name'   => 'Sales Executive Climax Sport',
        ];
    }
}
