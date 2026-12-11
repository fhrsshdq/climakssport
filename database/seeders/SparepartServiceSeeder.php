<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriSparepart;
use App\Models\Sparepart;
use Illuminate\Support\Facades\Schema;

class SparepartServiceSeeder extends Seeder
{
    /**
     * Run the database seeds for the 5 Supercar Sparepart Categories (matching Showroom).
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Sparepart::truncate();
        KategoriSparepart::truncate();
        Schema::enableForeignKeyConstraints();

        $catalog = [
            [
                'category' => 'Ban',
                'items' => [
                    [
                        'name' => 'Michelin Pilot Sport 4S N0 (295/30 R20)',
                        'sku' => 'TIRE-MCH-PS4S-295',
                        'price' => 7800000,
                        'stock' => 16,
                        'description' => 'Ban performa ultra-tinggi homologasi Porsche N0 dengan dual-compound grip kering dan basah presisi tinggi.',
                        'image' => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?q=80&w=600&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Pirelli P Zero PZ4 Corsa (305/30 R20)',
                        'sku' => 'TIRE-PIR-PZ4C-305',
                        'price' => 8450000,
                        'stock' => 12,
                        'description' => 'Ban flagship supercar homologasi Ferrari & Lamborghini dengan stabilitas tikungan kecepatan tinggi maksimal.',
                        'image' => 'https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?q=80&w=600&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Michelin Pilot Sport Cup 2 R (325/30 R21)',
                        'sku' => 'TIRE-MCH-CUP2R-325',
                        'price' => 10200000,
                        'stock' => 8,
                        'description' => 'Ban semi-slick track-focused untuk pencatatan lap time terbaik di sirkuit sekaligus legal untuk jalan raya.',
                        'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=600&auto=format&fit=crop',
                    ],
                ],
            ],

            [
                'category' => 'Oli',
                'items' => [
                    [
                        'name' => 'Mobil 1 FS X2 0W-40 Full Synthetic (4L)',
                        'sku' => 'OIL-MOB1-0W40-4L',
                        'price' => 1480000,
                        'stock' => 40,
                        'description' => 'Oli mesin full synthetic bersertifikasi resmi Porsche A40 & MB-Approval 229.5 untuk proteksi suhu ekstrem.',
                        'image' => 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?q=80&w=600&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Motul 300V Competition 5W-40 Ester Core (2L)',
                        'sku' => 'OIL-MOT-300V-5W40',
                        'price' => 980000,
                        'stock' => 30,
                        'description' => 'Pelumas balap 100% synthetic Ester Core untuk mesin supercar putaran tinggi dan twin-turbo.',
                        'image' => 'https://images.unsplash.com/photo-1600790142055-619df03207e6?q=80&w=600&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Castrol Edge Supercar 10W-60 Titanium FST (4L)',
                        'sku' => 'OIL-CST-10W60-4L',
                        'price' => 1650000,
                        'stock' => 24,
                        'description' => 'Pelumas berteknologi Fluid Titanium untuk mesin Naturally Aspirated V10/V12 dan BMW M series.',
                        'image' => 'https://images.unsplash.com/photo-1487754180451-c456f719a1fc?q=80&w=600&auto=format&fit=crop',
                    ],
                ],
            ],

            [
                'category' => 'Shock (Peredam kejut)',
                'items' => [
                    [
                        'name' => 'Öhlins Road & Track DFV Coilover Kit',
                        'sku' => 'SHK-OHL-DFV-01',
                        'price' => 58500000,
                        'stock' => 4,
                        'description' => 'Suspensi coilover dengan teknologi Dual Flow Valve (DFV) untuk kenyamanan jalan raya dan presisi sirkuit.',
                        'image' => 'https://images.unsplash.com/photo-1487754180451-c456f719a1fc?q=80&w=600&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Bilstein B16 Damptronic OEM Active Damper',
                        'sku' => 'SHK-BIL-B16-OEM',
                        'price' => 46000000,
                        'stock' => 6,
                        'description' => 'Peredam kejut elektronik plug-and-play kompatibel dengan sistem PASM dan suspensi aktif pabrikan.',
                        'image' => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?q=80&w=600&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'KW Suspensions V4 Clubsport 3-Way Coilover',
                        'sku' => 'SHK-KW-V4-CS',
                        'price' => 74000000,
                        'stock' => 3,
                        'description' => 'Suspensi balap 3-way adjustable (rebound, low-speed & high-speed compression) dengan reservoir eksternal.',
                        'image' => 'https://images.unsplash.com/photo-1544829099-b9a0c07fad1a?q=80&w=600&auto=format&fit=crop',
                    ],
                ],
            ],

            [
                'category' => 'Rem',
                'items' => [
                    [
                        'name' => 'Brembo CCM-R Carbon Ceramic Brake Rotor (Pair)',
                        'sku' => 'BRK-BRM-CCMR-01',
                        'price' => 85000000,
                        'stock' => 4,
                        'description' => 'Piringan rem Carbon Ceramic spesifikasi OEM Ferrari & Lamborghini dengan bobot ultra-ringan dan daya tahan panas ekstrem.',
                        'image' => 'https://images.unsplash.com/photo-1580273916550-e323be2ae537?q=80&w=600&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Pagid RSL 29 Endurance Track Brake Pads',
                        'sku' => 'BRK-PGD-RSL29-SET',
                        'price' => 11400000,
                        'stock' => 14,
                        'description' => 'Kampas rem motorsport compound rendah debu dengan koefisien gesek konsisten pada pengereman berulang.',
                        'image' => 'https://images.unsplash.com/photo-1487754180451-c456f719a1fc?q=80&w=600&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Brembo DOT 4 Low Viscosity / HTC 64T Fluid (1L)',
                        'sku' => 'BRK-FLD-BRM-64T',
                        'price' => 680000,
                        'stock' => 35,
                        'description' => 'Minyak rem performa tinggi dengan titik didih kering 335°C, responsif untuk sistem ABS & modul hidrolik modern.',
                        'image' => 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?q=80&w=600&auto=format&fit=crop',
                    ],
                ],
            ],

            [
                'category' => 'Aki',
                'items' => [
                    [
                        'name' => 'Varta Silver Dynamic AGM 75Ah (DIN H6)',
                        'sku' => 'BAT-VRT-AGM75',
                        'price' => 4650000,
                        'stock' => 18,
                        'description' => 'Aki German OEM teknologi Absorbent Glass Mat (AGM) dengan daya starter kuat untuk sistem kelistrikan supercar modern.',
                        'image' => 'https://images.unsplash.com/photo-1517524008697-84bbe3c3fd98?q=80&w=600&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'LiteBlox / Porsche Lithium-Ion Motorsport 60Ah',
                        'sku' => 'BAT-LTX-LI60',
                        'price' => 18900000,
                        'stock' => 5,
                        'description' => 'Aki Lithium-Ion ultra-ringan (hemat bobot hingga 12 kg) dengan Battery Management System (BMS) terintegrasi.',
                        'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=600&auto=format&fit=crop',
                    ],
                    [
                        'name' => 'Bosch S5 A08 AGM Start-Stop 95Ah',
                        'sku' => 'BAT-BSH-AGM95',
                        'price' => 5200000,
                        'stock' => 12,
                        'description' => 'Aki AGM kapasitas tinggi untuk supercar V8/V12 dan grand tourer dengan fitur start-stop & modul telemetri aktif.',
                        'image' => 'https://images.unsplash.com/photo-1600790142055-619df03207e6?q=80&w=600&auto=format&fit=crop',
                    ],
                ],
            ],
        ];

        foreach ($catalog as $catData) {
            $category = KategoriSparepart::create([
                'name' => $catData['category'],
            ]);

            foreach ($catData['items'] as $item) {
                $item['kategori_sparepart_id'] = $category->id;
                Sparepart::create($item);
            }
        }
    }
}
