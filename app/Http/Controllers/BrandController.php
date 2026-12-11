<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\KategoriKendaraan;
use App\Models\Sales;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    /**
     * Konfigurasi metadata brand mobil supercar (slogan, origin, deskripsi, warna aksen, hero background)
     */
    protected array $brandConfigs = [
        'mercedes-benz' => [
            'slug' => 'mercedes-benz',
            'name' => 'Mercedes-Benz',
            'collection_title' => 'Mercedes-Benz & AMG Collection',
            'subtitle' => 'MERCEDES-AMG & MERCEDES-MAYBACH',
            'tagline' => 'Driving Performance & Formula 1 DNA',
            'slogan' => 'The Best or Nothing',
            'headline' => 'Driven by the love<br>for Mercedes-Benz.',
            'origin' => 'Affalterbach & Stuttgart, Jerman 🇩🇪',
            'desc' => 'Koleksi mahakarya performa tinggi divisi Mercedes-AMG dan keanggunan First-Class Mercedes-Maybach. Menggabungkan teknologi mesin Formula 1 berputar 11.000 RPM hingga ikon SUV legendaris G 63 AMG.',
            'accent_color' => '#ffffff',
            'accent_hex' => '#f5f5f7',
            'hero_img' => '/images/brands/mercedes-benz.jpg',
            'keywords' => ['mercedes', 'amg', 'maybach', 'mercy'],
        ],
        'bmw' => [
            'slug' => 'bmw',
            'name' => 'BMW',
            'collection_title' => 'BMW M Motorsport Collection',
            'subtitle' => 'BMW M GMBH HIGH PERFORMANCE',
            'tagline' => 'The Ultimate Driving Machine',
            'slogan' => 'M Power Motorsport Excellence',
            'headline' => 'Driven by the love<br>for BMW.',
            'origin' => 'Munich, Jerman 🇩🇪',
            'desc' => 'Dilahirkan di lintasan sirkuit balap untuk jalan raya. Lini BMW M Motorsport menyuguhkan distribusi bobot sempurna 50:50, ketajaman kemudi presisi, dan performa mesin bertenaga buas tanpa kompromi.',
            'accent_color' => '#3b82f6',
            'accent_hex' => '#2563eb',
            'hero_img' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?q=80&w=1600&auto=format&fit=crop',
            'keywords' => ['bmw', 'm power'],
        ],
        'lamborghini' => [
            'slug' => 'lamborghini',
            'name' => 'Lamborghini',
            'collection_title' => 'Lamborghini Bull Collection',
            'subtitle' => 'AUTOMOBILI LAMBORGHINI S.P.A.',
            'tagline' => 'Expect the Unexpected',
            'slogan' => 'Bulls of Sant\'Agata Bolognese',
            'headline' => 'Driven by the love<br>for Lamborghini.',
            'origin' => 'Sant\'Agata Bolognese, Italia 🇮🇹',
            'desc' => 'Siluet desain bersudut tajam tanpa kompromi, simfoni raungan mesin V12 dan V10 naturally aspirated legendaris, serta lompatan inovasi supercar hybrid HPEV pertama di dunia.',
            'accent_color' => '#eab308',
            'accent_hex' => '#ca8a04',
            'hero_img' => 'https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?q=80&w=1600&auto=format&fit=crop',
            'keywords' => ['lamborghini', 'lambo'],
        ],
        'porsche' => [
            'slug' => 'porsche',
            'name' => 'Porsche',
            'collection_title' => 'Porsche 911 & GT Motorsport Collection',
            'subtitle' => 'DR. ING. H.C. F. PORSCHE AG',
            'tagline' => 'Driven by Dreams',
            'slogan' => 'Engineering Excellence from Zuffenhausen',
            'headline' => 'Driven by the love<br>for Porsche.',
            'origin' => 'Stuttgart-Zuffenhausen, Jerman 🇩🇪',
            'desc' => 'Ikon siluet abadi 911 dan rekayasa balap GT Motorsport. Presisi kemudi Jerman tak tertandingi yang dirancang untuk sensasi berkendara murni di jalan raya maupun sirkuit Nürburgring.',
            'accent_color' => '#ef4444',
            'accent_hex' => '#dc2626',
            'hero_img' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1600&auto=format&fit=crop',
            'keywords' => ['porsche'],
        ],
        'ferrari' => [
            'slug' => 'ferrari',
            'name' => 'Ferrari',
            'collection_title' => 'Scuderia Ferrari Collection',
            'subtitle' => 'SCUDERIA FERRARI MARANELLO',
            'tagline' => 'Essenza Ferrari',
            'slogan' => 'The Pride of Maranello & Cavallino Rampante',
            'headline' => 'Driven by the love<br>for Ferrari.',
            'origin' => 'Maranello, Italia 🇮🇹',
            'desc' => 'Warisan kejayaan tak terputus Formula 1 dan seni otomotif tertinggi Maranello. Setiap lengkungan bodi aerodinamika serat karbon dan raungan mesin diciptakan murni untuk memompa adrenalin.',
            'accent_color' => '#dc2626',
            'accent_hex' => '#b91c1c',
            'hero_img' => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?q=80&w=1600&auto=format&fit=crop',
            'keywords' => ['ferrari', 'scuderia'],
        ],
        'mclaren' => [
            'slug' => 'mclaren',
            'name' => 'McLaren',
            'collection_title' => 'McLaren Ultimate Collection',
            'subtitle' => 'MCLAREN AUTOMOTIVE WOKING',
            'tagline' => 'Fearlessly Forward',
            'slogan' => 'Pioneers of Carbon Fibre Monocoque',
            'headline' => 'Driven by the love<br>for McLaren.',
            'origin' => 'Woking, Surrey, Inggris 🇬🇧',
            'desc' => 'Filosofi sasis serat karbon monocoque MonoCell ultra-ringan dan aerodinamika aktif terinspirasi langsung dari mobil balap Formula 1 di panggung grand prix dunia.',
            'accent_color' => '#f97316',
            'accent_hex' => '#ea580c',
            'hero_img' => '/images/brands/mclaren.jpg',
            'keywords' => ['mclaren'],
        ],
    ];

    /**
     * Menampilkan halaman kategori katalog khusus untuk 1 merk mobil
     *
     * @param string $slug
     * @return \Illuminate\View\View
     */
    public function show(string $slug)
    {
        $normalizedSlug = strtolower(trim($slug));
        $brandConfig = $this->brandConfigs[$normalizedSlug] ?? null;

        // Cek data Brand dinamis dari database (jika sudah ada cover/video yang diupload)
        $dbBrand = \App\Models\Brand::where('slug', $normalizedSlug)->first();
        if ($dbBrand) {
            $brandConfig = array_merge($brandConfig ?: [], [
                'id' => $dbBrand->id,
                'slug' => $dbBrand->slug,
                'name' => $dbBrand->name,
                'collection_title' => $dbBrand->collection_title ?: ($brandConfig['collection_title'] ?? ($dbBrand->name . ' Collection')),
                'subtitle' => $dbBrand->subtitle ?: ($brandConfig['subtitle'] ?? null),
                'tagline' => $dbBrand->tagline ?: ($brandConfig['tagline'] ?? null),
                'slogan' => $dbBrand->slogan ?: ($brandConfig['slogan'] ?? null),
                'origin' => $dbBrand->origin ?: ($brandConfig['origin'] ?? null),
                'desc' => $dbBrand->desc ?: ($brandConfig['desc'] ?? null),
                'cover_image' => $dbBrand->cover_image_url,
                'hero_img' => $dbBrand->hero_img_url ?: ($brandConfig['hero_img'] ?? null),
                'video_source' => $dbBrand->video_source,
                'video_path' => $dbBrand->video_path,
                'video_url' => $dbBrand->video_url,
                'logo' => $dbBrand->logo ?: ($brandConfig['logo'] ?? null),
                'accent_color' => $dbBrand->accent_color ?: ($brandConfig['accent_color'] ?? '#ffffff'),
                'keywords' => $dbBrand->keywords ?: ($brandConfig['keywords'] ?? [$dbBrand->slug]),
                'headline' => $brandConfig['headline'] ?? ('Driven by the love<br>for ' . $dbBrand->name . '.'),
            ]);
        }

        // Query mobil KHUSUS merk tersebut saja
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

        // Fallback jika merk belum terdaftar di config statis
        if (!$brandConfig) {
            $firstCar = $kendaraans->first();
            $displayName = $firstCar ? $firstCar->brand : ucwords(str_replace('-', ' ', $slug));
            $brandConfig = [
                'slug' => $slug,
                'name' => $displayName,
                'collection_title' => $displayName . ' Collection',
                'subtitle' => strtoupper($displayName) . ' COLLECTION',
                'tagline' => 'High Performance Sports & Luxury Supercars',
                'slogan' => 'Official Climax Sport Lineup',
                'origin' => 'Showroom Resmi Climax Sport',
                'desc' => "Koleksi mobil supercar dan luxury resmi dari pabrikan {$displayName} di Climax Sport Indonesia.",
                'accent_color' => '#ffffff',
                'accent_hex' => '#e5e5ea',
                'hero_img' => '/images/brands/mercedes-benz.jpg',
                'keywords' => [$slug],
            ];
        }

        $allBrands = $this->brandConfigs;
        $categories = $kendaraans->pluck('kategori')->filter()->unique('id')->values();

        // Mengembalikan view khusus sesuai kebutuhan: resources/views/brands/show.blade.php
        return view('brands.show', [
            'brand' => (object) $brandConfig,
            'brandConfig' => $brandConfig,
            'kendaraans' => $kendaraans,
            'allBrands' => $allBrands,
            'categories' => $categories,
        ]);
    }

    /**
     * Halaman Detail Supercar individual (F1RST MOTORS Style - Gambar 3)
     */
    public function carDetail($id)
    {
        $kendaraan = Kendaraan::with('kategori')->findOrFail($id);
        $brandKey = $kendaraan->brand_key;
        $brandConfig = $this->brandConfigs[$brandKey] ?? null;

        // Parse metrics for sidebar display (HP, Nm, Km/h, 0-100s)
        $hp = '750';
        if (preg_match('/([\d\.\,]+)\s*(?:HP|Tenaga)/i', $kendaraan->power ?? '', $m)) {
            $hp = $m[1];
        } elseif (!empty($kendaraan->power)) {
            $hp = trim(str_replace(['HP', 'hp', '(Total Output)'], '', $kendaraan->power));
        }

        $nm = '800';
        if (preg_match('/([\d\.\,\+]+)\s*Nm/i', $kendaraan->torque ?? '', $m)) {
            $nm = $m[1];
        } elseif (!empty($kendaraan->torque)) {
            $nm = trim(str_replace(['Nm', 'nm', 'Instan'], '', $kendaraan->torque));
        }

        $topSpeed = '340';
        if (preg_match('/(\d+)\s*(?:km\/jam|km\/h)/i', $kendaraan->top_speed ?? '', $m)) {
            $topSpeed = $m[1];
        } elseif (!empty($kendaraan->top_speed)) {
            $topSpeed = trim(str_replace(['km/jam', 'km/h'], '', $kendaraan->top_speed));
        }

        $accel = '3.0s';
        if (preg_match('/([\d\.\,]+)\s*(?:Detik|s)/i', $kendaraan->acceleration ?? '', $m)) {
            $accel = $m[1] . 's';
        } elseif (!empty($kendaraan->acceleration)) {
            $accel = trim($kendaraan->acceleration);
        }

        // Details metadata matching F1RST MOTORS (Prioritize Admin/Database inputs, fallback to smart supercar presets)
        $brandLower = strtolower($kendaraan->brand ?? '');
        $modelLower = strtolower(($kendaraan->model ?? '') . ' ' . ($kendaraan->name ?? ''));
        $features = is_array($kendaraan->features) ? $kendaraan->features : [];

        $exteriorColor = $kendaraan->exterior_color ?: ($features['exterior_color'] ?? null);
        if (!$exteriorColor) {
            $exteriorColor = 'Glacier White';
            if (str_contains($brandLower, 'ferrari')) {
                $exteriorColor = 'Rosso Corsa';
            } elseif (str_contains($brandLower, 'porsche')) {
                $exteriorColor = str_contains($modelLower, 'gt3') ? 'Shark Blue' : 'Chalk White';
            } elseif (str_contains($brandLower, 'lambo')) {
                $exteriorColor = 'Giallo Inti';
            } elseif (str_contains($brandLower, 'mclaren')) {
                $exteriorColor = 'Papaya Spark Orange';
            } elseif (str_contains($brandLower, 'mercedes')) {
                $exteriorColor = str_contains($modelLower, 'one') ? 'High-Tech Silver / Petronas Cyan' : 'Obsidian Black Metallic';
            } elseif (str_contains($brandLower, 'bmw')) {
                $exteriorColor = 'Isle of Man Green Metallic';
            }
        }

        $interiorColor = $kendaraan->interior_color ?: ($features['interior_color'] ?? null);
        if (!$interiorColor) {
            $interiorColor = 'Black';
            if (str_contains($brandLower, 'ferrari') || str_contains($brandLower, 'lambo')) {
                $interiorColor = 'Nero Alcantara / Contrast Stitch';
            } elseif (str_contains($brandLower, 'porsche')) {
                $interiorColor = 'Race-Tex & Extended Black Leather';
            } elseif (str_contains($brandLower, 'mercedes')) {
                $interiorColor = 'AMG Black Leather / Microfiber';
            }
        }

        $limitedTo = $kendaraan->limited_to ?: ($features['limited_to'] ?? null);
        if (!$limitedTo) {
            $limitedTo = 'CBU Official Allocation';
            if (str_contains($modelLower, 'one')) {
                $limitedTo = '1 of 275';
            } elseif (str_contains($modelLower, 'sp3') || str_contains($modelLower, 'daytona')) {
                $limitedTo = '1 of 599';
            } elseif (str_contains($modelLower, 'svj') || str_contains($modelLower, 'sto')) {
                $limitedTo = '1 of 900';
            } elseif (str_contains($modelLower, 'senna')) {
                $limitedTo = '1 of 500';
            } elseif (str_contains($modelLower, 'speedtail')) {
                $limitedTo = '1 of 106';
            } elseif (str_contains($modelLower, 'csl')) {
                $limitedTo = '1 of 1,000';
            } elseif (str_contains($modelLower, 'amg') || str_contains($modelLower, 'gt')) {
                $limitedTo = '1 of 5';
            }
        }

        $carIdCode = $kendaraan->car_id_code ?: ($features['car_id_code'] ?? ('FMC-' . (12000 + (int) $kendaraan->id)));
        $kilometer = $kendaraan->kilometer ?: ($features['kilometer'] ?? '0 KM');
        $warranty = $kendaraan->warranty ?: ($features['warranty'] ?? '—');
        $specsOrigin = $kendaraan->specs_origin ?: ($features['specs_origin'] ?? 'EUROPE');

        // Refined display labels for luxury presentation (prioritizing custom admin input)
        $engineDisplay = $kendaraan->engine;
        if (empty($engineDisplay)) {
            if (str_contains($modelLower, 'one')) {
                $engineDisplay = '1.6L V6 Turbo F1 Hybrid';
            } else {
                $engineDisplay = $kendaraan->model ?? 'High Performance Engine';
            }
        }

        $transmissionDisplay = $kendaraan->transmission;
        if (empty($transmissionDisplay)) {
            if (str_contains($modelLower, 'one')) {
                $transmissionDisplay = '7-Speed AMG Motorsport';
            } else {
                $transmissionDisplay = '7-Speed Dual-Clutch';
            }
        }

        $driveDisplay = $kendaraan->drive_type;
        if (empty($driveDisplay)) {
            if (str_contains($modelLower, 'one')) {
                $driveDisplay = 'AMG 4MATIC+ AWD';
            } else {
                $driveDisplay = 'All-Wheel Drive';
            }
        }

        $fuelTypeDisplay = $kendaraan->fuel_type;
        if (empty($fuelTypeDisplay)) {
            $fuelTypeDisplay = $features['fuel_type'] ?? 'Bensin High Performance';
        }

        $bodyDisplay = $kendaraan->body_type ?: ($features['body_type'] ?? null);
        if (empty($bodyDisplay)) {
            $bodyDisplay = $kendaraan->kategori->name ?? 'Coupe';
        }
        if (str_contains(strtolower($bodyDisplay), 'hypercar')) {
            $bodyDisplay = 'Hypercar';
        } elseif (str_contains(strtolower($bodyDisplay), 'supercar')) {
            $bodyDisplay = 'Coupe';
        }

        $exteriorDisplay = $exteriorColor;
        $interiorDisplay = $interiorColor;

        // Custom gallery uploaded by admin (terdeduplikasi berbasis path kanonis), or generated high-resolution photos
        $customGallery = $kendaraan->gallery_photos;
        if (!empty($customGallery)) {
            $galleryPhotos = $kendaraan->unique_gallery_urls;
        } else {
            $galleryPhotos = $this->getCarGallery($kendaraan);
        }

        // Availability Status Badge untuk panel aksi kanan (dinamis mengikuti status unit di DB)
        $statusLower = strtolower(trim((string) ($kendaraan->status ?? '')));
        if (str_contains($statusLower, 'sold')) {
            $availabilityBadge = [
                'label' => 'SOLD OUT • PRIVATE ARCHIVE',
                'tone'  => 'sold',
            ];
        } elseif (str_contains($statusLower, 'reserved')) {
            $availabilityBadge = [
                'label' => 'RESERVED • UNIT HELD',
                'tone'  => 'reserved',
            ];
        } elseif (str_contains($statusLower, 'incoming')) {
            $availabilityBadge = [
                'label' => 'INCOMING SHIPMENT • EUROPE',
                'tone'  => 'incoming',
            ];
        } elseif (str_contains($statusLower, 'cbu') || str_contains($statusLower, 'allocation')) {
            $availabilityBadge = [
                'label' => 'AVAILABLE • CBU ALLOCATION',
                'tone'  => 'available',
            ];
        } else {
            $availabilityBadge = [
                'label' => 'READY STOCK • SHOWROOM PIK',
                'tone'  => 'available',
            ];
        }

        // Unit related cars from the same brand (3 cards static grid matching collection)
        $relatedCars = Kendaraan::where('id', '!=', $kendaraan->id)
            ->where(function($q) use ($kendaraan, $brandConfig) {
                $q->where('brand', 'LIKE', '%' . $kendaraan->brand . '%');
                if ($brandConfig && !empty($brandConfig['keywords'])) {
                    foreach ($brandConfig['keywords'] as $kw) {
                        $q->orWhere('brand', 'LIKE', "%{$kw}%");
                    }
                }
            })
            ->take(3)
            ->get();

        if ($relatedCars->count() < 3) {
            $moreCars = Kendaraan::where('id', '!=', $kendaraan->id)
                ->whereNotIn('id', $relatedCars->pluck('id'))
                ->take(3 - $relatedCars->count())
                ->get();
            $relatedCars = $relatedCars->merge($moreCars);
        }

        // Cek status transaksi pembelian/Booking Fee 10% milik user login untuk unit ini
        $webAuthUser = Auth::guard('web')->user();
        $carPaymentState = Transaksi::getCustomerCarPaymentState(
            Auth::guard('customer')->user(),
            $kendaraan,
            $webAuthUser instanceof User ? $webAuthUser : null
        );

        // Ambil daftar Tim Sales yang berstatus aktif & nomor WA dinamis dari database
        $activeSalesList = Sales::active()->orderBy('id')->get();
        $salesWa = Sales::resolveActiveWhatsapp($activeSalesList->first());

        return view('customer.cars.show', [
            'kendaraan' => $kendaraan,
            'brand' => (object) ($brandConfig ?? [
                'name' => $kendaraan->brand,
                'slug' => $brandKey,
            ]),
            'brandConfig' => $brandConfig,
            'brandKey' => $brandKey,
            'relatedCars' => $relatedCars,
            'hp' => $hp,
            'nm' => $nm,
            'topSpeed' => $topSpeed,
            'accel' => $accel,
            'exteriorColor' => $exteriorColor,
            'interiorColor' => $interiorColor,
            'limitedTo' => $limitedTo,
            'carIdCode' => $carIdCode,
            'engineDisplay' => $engineDisplay,
            'transmissionDisplay' => $transmissionDisplay,
            'driveDisplay' => $driveDisplay,
            'bodyDisplay' => $bodyDisplay,
            'fuelTypeDisplay' => $fuelTypeDisplay,
            'keyFeatures' => $kendaraan->key_features,
            'exteriorDisplay' => $exteriorDisplay,
            'interiorDisplay' => $interiorDisplay,
            'kilometer' => $kilometer,
            'warranty' => $warranty,
            'specsOrigin' => $specsOrigin,
            'galleryPhotos' => $galleryPhotos,
            'availabilityBadge' => $availabilityBadge,
            'carPaymentState' => $carPaymentState,
            'activeSalesList' => $activeSalesList,
            'primarySales' => $salesWa['sales'],
            'salesWhatsappNumber' => $salesWa['number'],
            'salesExecutiveName' => $salesWa['name'],
        ]);
    }

    /**
     * Generate authentic gallery of 10-12 photos for each supercar model (Matching F1RST MOTORS)
     */
    protected function getCarGallery(Kendaraan $kendaraan): array
    {
        $mainImg = $kendaraan->image_url;
        $brandKey = $kendaraan->brand_key;

        // Brand-specific high-resolution supercar angles, cockpit, steering wheel, seats, start button, wheels
        $poolByBrand = [
            'mercedes-benz' => [
                'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1583121274602-3e2820c69888?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1502877338535-766e1452684a?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?q=80&w=1200&auto=format&fit=crop',
            ],
            'porsche' => [
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1614162692292-7ac56d7f7f1e?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1580273916550-e323be2ae537?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1611859266238-4b98091d9d9b?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1502877338535-766e1452684a?q=80&w=1200&auto=format&fit=crop',
            ],
            'ferrari' => [
                'https://images.unsplash.com/photo-1583121274602-3e2820c69888?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1592198084033-aade902d1aae?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1502877338535-766e1452684a?q=80&w=1200&auto=format&fit=crop',
            ],
            'lamborghini' => [
                'https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1511919884226-fd3cad34687c?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1502877338535-766e1452684a?q=80&w=1200&auto=format&fit=crop',
            ],
            'mclaren' => [
                'https://images.unsplash.com/photo-1621135802920-133df287f89c?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1568605117036-5fe5e7bab0b7?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1502877338535-766e1452684a?q=80&w=1200&auto=format&fit=crop',
            ],
            'bmw' => [
                'https://images.unsplash.com/photo-1580273916550-e323be2ae537?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1555215695-3004980ad54e?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1542282088-72c9c27ed0cd?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=1200&auto=format&fit=crop',
                'https://images.unsplash.com/photo-1502877338535-766e1452684a?q=80&w=1200&auto=format&fit=crop',
            ],
        ];

        $pool = $poolByBrand[$brandKey] ?? $poolByBrand['mercedes-benz'];

        $gallery = [$mainImg];
        foreach ($pool as $img) {
            if ($img !== $mainImg && count($gallery) < 12) {
                $gallery[] = $img;
            }
        }
        return $gallery;
    }
}
