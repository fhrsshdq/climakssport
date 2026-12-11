<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriKendaraan;
use App\Models\Kendaraan;

class MercedesKendaraanSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure Categories
        $catAmg = KategoriKendaraan::firstOrCreate(['nama_kategori' => 'AMG Performance'], ['keterangan' => 'Kategori supercar & high performance Mercedes-AMG']);
        $catMaybach = KategoriKendaraan::firstOrCreate(['nama_kategori' => 'Maybach Luxury'], ['keterangan' => 'Kategori ultra-luxury Mercedes-Maybach']);
        $catEq = KategoriKendaraan::firstOrCreate(['nama_kategori' => 'Mercedes-EQ (EV)'], ['keterangan' => 'Kategori kendaraan listrik Mercedes-EQ']);
        $catSuv = KategoriKendaraan::firstOrCreate(['nama_kategori' => 'Luxury SUV & G-Wagon'], ['keterangan' => 'Kategori SUV mewah dan G-Class']);

        // Clear existing demo data
        Kendaraan::truncate();

        $cars = [
            [
                'kategori_kendaraan_id' => $catAmg->id,
                'name' => 'Mercedes-AMG ONE',
                'brand' => 'MERCEDES-AMG',
                'model' => 'Hypercar F1 Hybrid E-PERFORMANCE',
                'year' => 2024,
                'price' => 48500000000,
                'description' => 'Hypercar flagship Mercedes-AMG terinspirasi langsung dari teknologi Formula 1. Dibekali mesin 1.6L V6 Turbo E-PERFORMANCE dengan 4 motor listrik menghasilkan total 1.063 HP, kecepatan puncak 352 km/jam, dan akselerasi 0-100 km/jam dalam 2.9 detik. Chassis monocoque serat karbon.',
                'image' => null
            ],
            [
                'kategori_kendaraan_id' => $catAmg->id,
                'name' => 'Mercedes-AMG GT Black Series',
                'brand' => 'MERCEDES-AMG',
                'model' => '4.0L V8 Biturbo Flat-Plane',
                'year' => 2024,
                'price' => 11500000000,
                'description' => 'Varian terkencang dari keluarga AMG GT. Ditenagai mesin Handcrafted V8 4.0L Biturbo Flat-Plane Crank bertenaga 730 HP, transmisi 7-speed AMG SPEEDSHIFT DCT, serta aero kit serat karbon aktif tingkat balap GT3.',
                'image' => null
            ],
            [
                'kategori_kendaraan_id' => $catSuv->id,
                'name' => 'Mercedes-AMG G 63 (G-Wagon)',
                'brand' => 'MERCEDES-AMG',
                'model' => 'V8 Biturbo Handcrafted',
                'year' => 2024,
                'price' => 7850000000,
                'description' => 'Ikon SUV luxury performa tertinggi di dunia. Mesin 4.0L V8 Biturbo bertenaga 585 HP dan torsi 850 Nm. Dilengkapi AMG Ride Control suspensi adaptif, exhaust side-pipes khas AMG, interior Nappa Leather berlapis karbon, dan Burmester 3D Surround Sound System.',
                'image' => null
            ],
            [
                'kategori_kendaraan_id' => $catMaybach->id,
                'name' => 'Mercedes-Maybach S 680 4MATIC',
                'brand' => 'MERCEDES-MAYBACH',
                'model' => '6.0L V12 Biturbo First Class',
                'year' => 2024,
                'price' => 9200000000,
                'description' => 'Sedan ultraluks kasta tertinggi dari Mercedes-Maybach. Ditenagai mesin legenda 6.0L V12 Biturbo bertenaga 612 HP, dua warna cat two-tone kustom, First-Class rear suite dengan champagne cooler, pintu belakang elektrik otomatis, dan MBUX Hyperscreen.',
                'image' => null
            ],
            [
                'kategori_kendaraan_id' => $catEq->id,
                'name' => 'Mercedes-EQS 53 4MATIC+ AMG',
                'brand' => 'MERCEDES-EQ',
                'model' => 'Dual Motor EV Performance 761 HP',
                'year' => 2024,
                'price' => 4450000000,
                'description' => 'Flagship sedan listrik performa tinggi dengan teknologi baterai 107.8 kWh. Dua motor listrik menghasilkan hingga 761 HP (RACE START) dan torsi instan 1.020 Nm. Dilengkapi MBUX Hyperscreen OLED 56 inci selayar penuh dashboard dan jarak tempuh hingga 580 km.',
                'image' => null
            ],
            [
                'kategori_kendaraan_id' => $catAmg->id,
                'name' => 'Mercedes-AMG SL 63 Roadster',
                'brand' => 'MERCEDES-AMG',
                'model' => '4.0L V8 Biturbo 4MATIC+ Convertible',
                'year' => 2024,
                'price' => 6450000000,
                'description' => 'Legend ikon roadster atap terbuka dengan gaya 2+2 seater modern karya AMG Affalterbach. Mesin 4.0L V8 Biturbo 585 HP, atap soft-top lipat elektrik dalam 15 detik, rear-axle steering aktif, dan sistem 4MATIC+ all-wheel drive.',
                'image' => null
            ],
            [
                'kategori_kendaraan_id' => $catAmg->id,
                'name' => 'Mercedes-AMG C 63 S E PERFORMANCE',
                'brand' => 'MERCEDES-AMG',
                'model' => '2.0L Turbo F1 Hybrid 680 HP',
                'year' => 2024,
                'price' => 3850000000,
                'description' => 'Revolusi sport sedan dengan teknologi F1 hybrid. Kombinasi mesin 2.0L Turbo 4-silinder paling bertenaga di dunia dengan motor listrik di roda belakang, memuntahkan total 680 HP dan torsi 1.020 Nm.',
                'image' => null
            ],
            [
                'kategori_kendaraan_id' => $catMaybach->id,
                'name' => 'Mercedes-Maybach GLS 600 4MATIC',
                'brand' => 'MERCEDES-MAYBACH',
                'model' => '4.0L V8 Biturbo Executive Lounge',
                'year' => 2024,
                'price' => 8100000000,
                'description' => 'Puncak kemewahan SUV modern. Dilengkapi Executive Rear Seats berfasilitas pijat hot-stone, suspensi E-ACTIVE BODY CONTROL yang mampu meredam guncangan jalanan secara presisi, serta mesin V8 4.0L Biturbo 557 HP dengan EQ Boost.',
                'image' => null
            ]
        ];

        foreach ($cars as $car) {
            Kendaraan::create($car);
        }
    }
}
