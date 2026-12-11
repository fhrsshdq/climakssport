<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\KategoriKendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Curated brand configurations (slogan, origin, description, styling)
     */
    protected array $brandConfigs = [
        'mercedes-benz' => [
            'key' => 'mercedes-benz',
            'name' => 'Mercedes-Benz',
            'subtitle' => 'MERCEDES-AMG & MERCEDES-MAYBACH',
            'tagline' => 'Driving Performance & Formula 1 Technology',
            'slogan' => 'The Best or Nothing',
            'origin' => 'Affalterbach & Stuttgart, Jerman 🇩🇪',
            'desc' => 'Koleksi mahakarya divisi Mercedes-AMG dan Mercedes-Maybach. Menghadirkan inovasi Formula 1 dari AMG ONE hingga ketangguhan ikonik G 63 AMG.',
            'accent_color' => '#e5e5ea',
            'hero_img' => 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1600&auto=format&fit=crop',
            'bg_gradient' => 'linear-gradient(135deg, rgba(20,20,22,0.95) 0%, rgba(35,35,40,0.85) 100%)',
            'keywords' => ['mercedes', 'amg', 'maybach', 'mercy'],
        ],
        'bmw' => [
            'key' => 'bmw',
            'name' => 'BMW',
            'subtitle' => 'BMW M MOTORSPORT DIVISION',
            'tagline' => 'The Ultimate Driving Machine',
            'slogan' => 'M Power Motorsport Excellence',
            'origin' => 'Munich, Jerman 🇩🇪',
            'desc' => 'Diciptakan di sirkuit balap untuk jalan raya. Lini BMW M Motorsport mengombinasikan kelincahan sasis presisi tinggi dan performa mesin bertenaga buas.',
            'accent_color' => '#2563eb',
            'hero_img' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?q=80&w=1600&auto=format&fit=crop',
            'bg_gradient' => 'linear-gradient(135deg, rgba(15,23,42,0.95) 0%, rgba(30,41,59,0.85) 100%)',
            'keywords' => ['bmw', 'm power'],
        ],
        'lamborghini' => [
            'key' => 'lamborghini',
            'name' => 'Lamborghini',
            'subtitle' => 'AUTOMOBILI LAMBORGHINI S.P.A.',
            'tagline' => 'Expect the Unexpected',
            'slogan' => 'Bulls of Sant\'Agata Bolognese',
            'origin' => 'Sant\'Agata Bolognese, Italia 🇮🇹',
            'desc' => 'Karakter desain tajam tanpa kompromi, raungan mesin V12 dan V10 naturally aspirated, serta inovasi supercar hybrid performa tinggi (HPEV).',
            'accent_color' => '#eab308',
            'hero_img' => 'https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?q=80&w=1600&auto=format&fit=crop',
            'bg_gradient' => 'linear-gradient(135deg, rgba(31,27,7,0.95) 0%, rgba(20,20,22,0.85) 100%)',
            'keywords' => ['lamborghini', 'lambo'],
        ],
        'porsche' => [
            'key' => 'porsche',
            'name' => 'Porsche',
            'subtitle' => 'DR. ING. H.C. F. PORSCHE AG',
            'tagline' => 'Driven by Dreams',
            'slogan' => 'Engineering Excellence from Zuffenhausen',
            'origin' => 'Stuttgart-Zuffenhausen, Jerman 🇩🇪',
            'desc' => 'Legenda siluet abadi 911 dan teknologi GT Motorsport. Presisi kemudi Jerman tak tertandingi yang dirancang untuk kesenangan berkendara murni.',
            'accent_color' => '#ef4444',
            'hero_img' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1600&auto=format&fit=crop',
            'bg_gradient' => 'linear-gradient(135deg, rgba(32,15,19,0.95) 0%, rgba(20,20,22,0.85) 100%)',
            'keywords' => ['porsche'],
        ],
        'ferrari' => [
            'key' => 'ferrari',
            'name' => 'Ferrari',
            'subtitle' => 'SCUDERIA FERRARI MARANELLO',
            'tagline' => 'Essenza Ferrari',
            'slogan' => 'The Pride of Maranello & Cavallino Rampante',
            'origin' => 'Maranello, Italia 🇮🇹',
            'desc' => 'Warisan kejayaan Formula 1 dan seni otomotif tertinggi Italia. Setiap kurva bodi dan raungan mesin diciptakan untuk memompa adrenalin murni.',
            'accent_color' => '#dc2626',
            'hero_img' => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?q=80&w=1600&auto=format&fit=crop',
            'bg_gradient' => 'linear-gradient(135deg, rgba(43,11,14,0.95) 0%, rgba(20,20,22,0.85) 100%)',
            'keywords' => ['ferrari', 'scuderia'],
        ],
        'mclaren' => [
            'key' => 'mclaren',
            'name' => 'McLaren',
            'subtitle' => 'MCLAREN AUTOMOTIVE WOKING',
            'tagline' => 'Fearlessly Forward',
            'slogan' => 'Pioneers of Carbon Fibre Monocoque',
            'origin' => 'Woking, Surrey, Inggris 🇬🇧',
            'desc' => 'Filosofi ultra-ringan sasis karbon MonoCell dan aerodinamika aktif terinspirasi langsung dari balap Formula 1 di lintasan grand prix dunia.',
            'accent_color' => '#f97316',
            'hero_img' => 'https://images.unsplash.com/photo-1621135802920-133df287f89c?q=80&w=1600&auto=format&fit=crop',
            'bg_gradient' => 'linear-gradient(135deg, rgba(35,22,4,0.95) 0%, rgba(20,20,22,0.85) 100%)',
            'keywords' => ['mclaren'],
        ],
    ];

    /**
     * Display the dedicated brand showroom page with only cars of this brand
     */
    public function show(string $slug)
    {
        $normalizedSlug = strtolower(trim($slug));
        $brandConfig = $this->brandConfigs[$normalizedSlug] ?? null;

        // Query cars of this brand ONLY
        $query = Kendaraan::with('kategori');
        if ($brandConfig && !empty($brandConfig['keywords'])) {
            $query->where(function ($q) use ($brandConfig, $normalizedSlug) {
                foreach ($brandConfig['keywords'] as $kw) {
                    $q->orWhere('brand', 'LIKE', "%{$kw}%");
                }
                $q->orWhere('brand', 'LIKE', "%{$normalizedSlug}%");
            });
        } else {
            $query->where('brand', 'LIKE', "%{$normalizedSlug}%");
        }

        $kendaraans = $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();

        // Fallback config if custom brand
        if (!$brandConfig) {
            $firstCar = $kendaraans->first();
            $displayName = $firstCar ? $firstCar->brand : ucwords(str_replace('-', ' ', $slug));
            $brandConfig = [
                'key' => $slug,
                'name' => $displayName,
                'subtitle' => strtoupper($displayName) . ' COLLECTION',
                'tagline' => 'High Performance Sports & Luxury Supercars',
                'slogan' => 'Official Climax Sport Lineup',
                'origin' => 'Showroom Resmi Climax Sport',
                'desc' => "Koleksi mobil supercar dan luxury terbaik dari {$displayName} di Climax Sport Indonesia.",
                'accent_color' => '#ffffff',
                'hero_img' => 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1600&auto=format&fit=crop',
                'bg_gradient' => 'linear-gradient(135deg, rgba(20,20,22,0.95) 0%, rgba(35,35,40,0.85) 100%)',
                'keywords' => [$slug],
            ];
        }

        $allBrands = $this->brandConfigs;
        $brandCategories = $kendaraans->pluck('kategori')->filter()->unique('id')->values();

        return view('customer.brand', compact('brandConfig', 'kendaraans', 'allBrands', 'brandCategories'));
    }
}
