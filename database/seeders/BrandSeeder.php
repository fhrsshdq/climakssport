<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            [
                'slug' => 'mercedes-benz',
                'name' => 'Mercedes-Benz',
                'badge' => 'AMG & Maybach',
                'collection_title' => 'Mercedes-Benz & AMG Collection',
                'subtitle' => 'MERCEDES-AMG & MERCEDES-MAYBACH',
                'tagline' => 'Driving Performance & Formula 1 DNA',
                'slogan' => 'The Best or Nothing',
                'origin' => 'Affalterbach & Stuttgart, Jerman 🇩🇪',
                'desc' => 'Koleksi mahakarya performa tinggi divisi Mercedes-AMG dan keanggunan First-Class Mercedes-Maybach. Menggabungkan teknologi mesin Formula 1 berputar 11.000 RPM hingga ikon SUV legendaris G 63 AMG.',
                'cover_image' => 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1200&auto=format&fit=crop',
                'hero_img' => 'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?q=80&w=1600&auto=format&fit=crop',
                'video_path' => null,
                'video_url' => asset('videos/Mercedes-Benz AMG ONE Taking the Formula 1 Experience to the Streets  1 of 275 - F1RST MOTORS (1080p, h264).mp4'),
                'logo' => 'mercedes-benz.svg',
                'accent_color' => '#ffffff',
                'accent_hex' => '#e30613',
                'keywords' => ['mercedes', 'amg', 'maybach', 'mercy'],
                'order' => 1,
            ],
            [
                'slug' => 'bmw',
                'name' => 'BMW',
                'badge' => 'M Motorsport',
                'collection_title' => 'BMW M Motorsport Collection',
                'subtitle' => 'BMW M GMBH HIGH PERFORMANCE',
                'tagline' => 'The Ultimate Driving Machine',
                'slogan' => 'M Power Motorsport Excellence',
                'origin' => 'Munich, Bavaria, Jerman 🇩🇪',
                'desc' => 'Dilahirkan di lintasan sirkuit balap untuk jalan raya. Lini BMW M Motorsport menyuguhkan distribusi bobot sempurna 50:50, ketajaman kemudi presisi, dan performa mesin bertenaga buas tanpa kompromi.',
                'cover_image' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?q=80&w=1200&auto=format&fit=crop',
                'hero_img' => 'https://images.unsplash.com/photo-1555215695-3004980ad54e?q=80&w=1600&auto=format&fit=crop',
                'video_path' => null,
                'video_url' => null,
                'logo' => 'bmw.svg',
                'accent_color' => '#3b82f6',
                'accent_hex' => '#2563eb',
                'keywords' => ['bmw', 'm power'],
                'order' => 2,
            ],
            [
                'slug' => 'porsche',
                'name' => 'Porsche',
                'badge' => 'GT Motorsport',
                'collection_title' => 'Porsche 911 & GT Motorsport Collection',
                'subtitle' => 'DR. ING. H.C. F. PORSCHE AG',
                'tagline' => 'Driven by Dreams',
                'slogan' => 'Engineering Excellence from Zuffenhausen',
                'origin' => 'Stuttgart-Zuffenhausen, Jerman 🇩🇪',
                'desc' => 'Ikon siluet abadi 911 dan rekayasa balap GT Motorsport. Presisi kemudi Jerman tak tertandingi yang dirancang untuk sensasi berkendara murni di jalan raya maupun sirkuit Nürburgring.',
                'cover_image' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1200&auto=format&fit=crop',
                'hero_img' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=1600&auto=format&fit=crop',
                'video_path' => null,
                'video_url' => null,
                'logo' => 'porsche.svg',
                'accent_color' => '#ef4444',
                'accent_hex' => '#dc2626',
                'keywords' => ['porsche'],
                'order' => 3,
            ],
            [
                'slug' => 'lamborghini',
                'name' => 'Lamborghini',
                'badge' => 'Sant\'Agata Bulls',
                'collection_title' => 'Lamborghini Bull Collection',
                'subtitle' => 'AUTOMOBILI LAMBORGHINI S.P.A.',
                'tagline' => 'Expect the Unexpected',
                'slogan' => 'Bulls of Sant\'Agata Bolognese',
                'origin' => 'Sant\'Agata Bolognese, Italia 🇮🇹',
                'desc' => 'Siluet desain bersudut tajam tanpa kompromi, simfoni raungan mesin V12 dan V10 naturally aspirated legendaris, serta lompatan inovasi supercar hybrid HPEV pertama di dunia.',
                'cover_image' => 'https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?q=80&w=1200&auto=format&fit=crop',
                'hero_img' => 'https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?q=80&w=1600&auto=format&fit=crop',
                'video_path' => null,
                'video_url' => null,
                'logo' => 'lamborghini.svg',
                'accent_color' => '#eab308',
                'accent_hex' => '#ca8a04',
                'keywords' => ['lamborghini', 'lambo'],
                'order' => 4,
            ],
            [
                'slug' => 'ferrari',
                'name' => 'Ferrari',
                'badge' => 'Cavallino Rampante',
                'collection_title' => 'Scuderia Ferrari Collection',
                'subtitle' => 'SCUDERIA FERRARI MARANELLO',
                'tagline' => 'Essenza Ferrari',
                'slogan' => 'The Pride of Maranello & Cavallino Rampante',
                'origin' => 'Maranello, Italia 🇮🇹',
                'desc' => 'Warisan kejayaan tak terputus Formula 1 dan seni otomotif tertinggi Maranello. Setiap lengkungan bodi aerodinamika serat karbon dan raungan mesin diciptakan murni untuk memompa adrenalin.',
                'cover_image' => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?q=80&w=1200&auto=format&fit=crop',
                'hero_img' => 'https://images.unsplash.com/photo-1583121274602-3e2820c69888?q=80&w=1600&auto=format&fit=crop',
                'video_path' => null,
                'video_url' => null,
                'logo' => 'ferrari.svg',
                'accent_color' => '#dc2626',
                'accent_hex' => '#b91c1c',
                'keywords' => ['ferrari', 'scuderia'],
                'order' => 5,
            ],
            [
                'slug' => 'mclaren',
                'name' => 'McLaren',
                'badge' => 'Carbon Monocell',
                'collection_title' => 'McLaren Ultimate Supercar Collection',
                'subtitle' => 'MCLAREN AUTOMOTIVE WOKING',
                'tagline' => 'Fearlessly Forward',
                'slogan' => 'Pioneers of Carbon Fibre Monocoque',
                'origin' => 'Woking, Surrey, Inggris 🇬🇧',
                'desc' => 'Filosofi sasis serat karbon monocoque MonoCell ultra-ringan dan aerodinamika aktif terinspirasi langsung dari mobil balap Formula 1 di panggung grand prix dunia.',
                'cover_image' => 'https://images.unsplash.com/photo-1621135802920-133df287f89c?q=80&w=1200&auto=format&fit=crop',
                'hero_img' => 'https://images.unsplash.com/photo-1621135802920-133df287f89c?q=80&w=1600&auto=format&fit=crop',
                'video_path' => null,
                'video_url' => null,
                'logo' => 'mclaren-icon.svg',
                'accent_color' => '#f97316',
                'accent_hex' => '#ea580c',
                'keywords' => ['mclaren'],
                'order' => 6,
            ],
        ];

        foreach ($brands as $b) {
            Brand::updateOrCreate(['slug' => $b['slug']], $b);
        }
    }
}
