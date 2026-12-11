<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JenisService;
use App\Models\Sparepart;
use App\Models\BookingService;
use Illuminate\Support\Facades\DB;

class JenisServiceSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Amankan foreign key booking_services jika ada yang mereferensikan ID > 3
        BookingService::where('jenis_service_id', '>', 3)->update(['jenis_service_id' => 3]);

        // 2. Data 3 Jenis Service Utama yang Sangat Berbeda & Jelas
        $services = [
            // ========================================================
            // PAKET 1: SERVIS RINGAN (10.000 KM)
            // ========================================================
            [
                'id' => 1,
                'name' => 'Paket Servis Ringan (Minor Service - 10.000 KM)',
                'category' => 'Perawatan Rutin & Mesin',
                'description' => 'Perawatan berkala esensial setiap 5.000 - 10.000 KM untuk menjaga kesehatan mesin, penggantian oli mesin full synthetic baru, pembersihan ruang mesin, serta inspeksi 25 titik keselamatan kendaraan.',
                
                // Yang di-service & diperiksa
                'inspection_points' => "Pengurasan total oli mesin lama & flushing ruang karter mesin\nPenggantian oli mesin baru spesifikasi full synthetic premium\nPengecekan 25 titik keselamatan berkendara (tekanan ban, kampas rem, lampu utama, klakson)\nPembersihan elemen saringan udara (air cleaner inspection)\nPengecekan visual kebocoran oli mesin, fluida rem, dan air radiator\nPengecekan tegangan voltase baterai / aki mobil",
                
                // Keunggulan Showroom Climax Sport
                'advantages' => "Pengerjaan cepat & presisi (Express 90-Minute Pitstop Service)\n100% Produk pelumas resmi bersegel original pabrikan\nDedicated Low-Chassis Hydraulic Lift (Aman untuk mobil ceper < 90mm)\nFree Hydrophobic Foam Wash & Vacuum Interior sebelum serah terima unit",

                'estimated_cost' => 2500000,
                'estimated_duration' => '1.5 - 2 Jam',
                'warranty' => 'Garansi 3 Bulan / 3.000 KM',
                'icon' => 'bi-wrench-adjustable',
                'is_active' => true,

                // Sparepart yang diganti dari modul sparepart
                'spareparts' => [
                    ['id' => 1, 'quantity' => 4, 'notes' => '4 Botol @ 1L Oli Mesin Full Synthetic Baru'],
                    ['id' => 6, 'quantity' => 1, 'notes' => 'Pembersih Kerak & Endapan Oli Mesin'],
                    ['id' => 5, 'quantity' => 1, 'notes' => 'Cairan Konsentrat Wiper Kaca Baru'],
                ],
            ],

            // ========================================================
            // PAKET 2: SERVIS MENENGAH (20.000 KM)
            // ========================================================
            [
                'id' => 2,
                'name' => 'Paket Servis Menengah (Brake, AC & Cooling - 20.000 KM)',
                'category' => 'Sistem Pengereman & Pendingin',
                'description' => 'Perawatan komprehensif sistem keselamatan pengereman hidrolik, sistem pendingin radiator mesin pencegah overheat, serta sterilisasi kabin & sirkulasi AC mobil.',
                
                // Yang di-service & diperiksa
                'inspection_points' => "Kuras total minyak rem (full brake bleeding & pressure flushing) mesin bertekanan konstan\nPengukuran ketebalan kampas rem & run-out piringan cakram dengan mikrometer digital\nPengurasan air radiator lama dan vacuum bleeding pencegah kantong udara (air pockets)\nPressure testing sistem radiator hingga 1.5 bar untuk cek kebocoran selang mikro\nDeep cleaning evaporator AC dan pembersihan jalur sirkulasi blower udara kabin\nPembersihan throttle body & sensor aliran udara intake manifold",
                
                // Keunggulan Showroom Climax Sport
                'advantages' => "Menggunakan mesin bleeding vacuum pengereman tanpa resiko gelembung udara\nMenggunakan coolant organik anti-kavitasi khusus blok mesin mobil performa tinggi\nDisinfeksi kabin standar higienis sertifikasi Jerman (bebas bakteri & bau apek)\nTeknisi tersertifikasi sistem hidrolik dan termomanajemen kendaraan Eropa",

                'estimated_cost' => 5500000,
                'estimated_duration' => '2.5 - 3 Jam',
                'warranty' => 'Garansi 6 Bulan / 5.000 KM',
                'icon' => 'bi-disc',
                'is_active' => true,

                // Sparepart yang diganti dari modul sparepart
                'spareparts' => [
                    ['id' => 3, 'quantity' => 2, 'notes' => '2 Botol @ 1L Minyak Rem High-Temp DOT 4'],
                    ['id' => 4, 'quantity' => 2, 'notes' => '2 Galon @ 4L Air Radiator Coolant 50/50 Baru'],
                    ['id' => 11, 'quantity' => 1, 'notes' => 'Pembersih Busa Evaporator AC'],
                    ['id' => 10, 'quantity' => 1, 'notes' => 'Fogging Anti-Bakteri & Bau Kabin AC'],
                    ['id' => 8, 'quantity' => 1, 'notes' => 'Pembersih Kerak Throttle Valve Mesin'],
                ],
            ],

            // ========================================================
            // PAKET 3: SERVIS BESAR (40.000 KM)
            // ========================================================
            [
                'id' => 3,
                'name' => 'Paket Servis Besar (Major Service & Total Tune-Up - 40.000 KM)',
                'category' => 'Major Service & Tune-Up Total',
                'description' => 'Servis besar total untuk merestorasi performa akselerasi mobil layaknya mobil baru keluar dari showroom: sistem transmisi gear/kopling, pengapian ruang bakar, injektor bensin, modul komputer ECU, dan wiper eksterior.',
                
                // Yang di-service & diperiksa
                'inspection_points' => "Full System Computer Diagnostic Scanning (ECU Mesin, TCU Transmisi, ABS, Airbag, & Modul Bodi)\nPenggantian set busi pengapian laser iridium baru & kalibrasi celah percikan (spark gap)\nPembersihan total deposit karbon pada sistem injeksi bahan bakar dan ruang bakar silinder\nDrain & flush fluida transmisi otomatis / dual-clutch kopling dengan pemantauan suhu scan-tool\nPembersihan seluruh konektor & pin modul elektronik komputer ECU dengan fast-drying cleaner\nPemasangan set wiper kaca baru Bosch frameless dan kalibrasi motor penggerak wiper\nUji emisi gas buang, kalibrasi adaptasi pedal gas (throttle relearn), serta telemetry road test",
                
                // Keunggulan Showroom Climax Sport
                'advantages' => "Menggunakan alat diagnostic scanner resmi pabrikan (Mercedes Star Diagnosis, Porsche PIWIS, Leonardo)\nDilengkapi Laporan Kesehatan Kendaraan Komprehensif (Digital PDF Vehicle Health Report)\nDikerjakan langsung oleh Master Diagnostic Specialist tersertifikasi pabrikan supercar Eropa\nFree Full Exterior Detail Polish & Interior Luxury Leather Treatment",

                'estimated_cost' => 9800000,
                'estimated_duration' => '4 - 5 Jam',
                'warranty' => 'Garansi 12 Bulan / 10.000 KM',
                'icon' => 'bi-gear-wide-connected',
                'is_active' => true,

                // Sparepart yang diganti dari modul sparepart
                'spareparts' => [
                    ['id' => 2, 'quantity' => 2, 'notes' => '2 Jerigen @ 5L Oli Mesin & Transmisi Motul 8100'],
                    ['id' => 15, 'quantity' => 1, 'notes' => 'Set 4 Busi Laser Iridium Baru'],
                    ['id' => 7, 'quantity' => 1, 'notes' => 'Pembersih Injektor & Ruang Bakar Jectron'],
                    ['id' => 9, 'quantity' => 1, 'notes' => 'Pembersih Soket Sensor & Modul Komputer ECU'],
                    ['id' => 12, 'quantity' => 1, 'notes' => 'Set Karet Wiper Kaca Depan Bosch Aerotwin'],
                    ['id' => 14, 'quantity' => 1, 'notes' => 'Kit Sekring & Relay Cadangan Baru'],
                ],
            ],
        ];

        // 3. Simpan atau perbarui 3 paket utama
        $activeIds = [];
        foreach ($services as $srvData) {
            $sparepartsData = $srvData['spareparts'] ?? [];
            unset($srvData['spareparts']);

            $activeIds[] = $srvData['id'];

            $service = JenisService::updateOrCreate(['id' => $srvData['id']], $srvData);

            // Sync spareparts ke pivot table
            $syncPayload = [];
            $partsReplacedList = [];

            foreach ($sparepartsData as $sp) {
                $part = Sparepart::find($sp['id']);
                if ($part) {
                    $syncPayload[$part->id] = [
                        'quantity' => $sp['quantity'] ?? 1,
                        'notes' => $sp['notes'] ?? null,
                    ];
                    $qtyStr = ($sp['quantity'] ?? 1) > 1 ? " ({$sp['quantity']}x)" : "";
                    $partsReplacedList[] = "{$part->name}{$qtyStr}";
                }
            }

            $service->spareparts()->sync($syncPayload);

            // Update kolom text parts_replaced agar selalu konsisten
            if (!empty($partsReplacedList)) {
                $service->update(['parts_replaced' => implode("\n", $partsReplacedList)]);
            }
        }

        // 4. Hapus paket lain selain 3 paket utama ini agar tampilan bersih dan fokus
        $otherServices = JenisService::whereNotIn('id', $activeIds)->get();
        foreach ($otherServices as $other) {
            $other->spareparts()->detach();
            $other->delete();
        }
    }
}
