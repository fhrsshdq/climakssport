<?php

namespace Database\Seeders;

use App\Models\KategoriKendaraan;
use App\Models\Kendaraan;
use App\Support\SupercarCatalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class SupercarKendaraanSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan helper Laravel agar kompatibel dengan SQLite maupun MySQL
        Schema::disableForeignKeyConstraints();
        Kendaraan::truncate();
        KategoriKendaraan::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Seed 5 Kategori Kendaraan
        $categoryMap = [];
        foreach (SupercarCatalog::categories() as $key => $catData) {
            $category = KategoriKendaraan::create($catData);
            $categoryMap[$key] = $category->id;
        }

        // 2. Seed 24 Model Supercar (4 Model x 6 Brand)
        foreach (SupercarCatalog::all() as $carData) {
            $categoryId = $categoryMap[$carData['category_key']] ?? reset($categoryMap);

            Kendaraan::create([
                'kategori_kendaraan_id' => $categoryId,
                'name'                  => $carData['name'],
                'brand'                 => $carData['brand'],
                'model'                 => $carData['model'],
                'engine'                => $carData['engine'],
                'power'                 => $carData['power'],
                'torque'                => $carData['torque'],
                'acceleration'          => $carData['acceleration'],
                'top_speed'             => $carData['top_speed'],
                'transmission'          => $carData['transmission'],
                'drive_type'            => $carData['drive_type'],
                'fuel_type'             => $carData['fuel_type'],
                'status'                => $carData['status'],
                'year'                  => $carData['year'],
                'price'                 => $carData['price'],
                'description'           => $carData['description'],
                'image'                 => $carData['image'],
                'features'              => [
                    'body_type'      => $carData['body_type'],
                    'exterior_color' => $carData['exterior_color'],
                    'interior_color' => $carData['interior_color'],
                    'limited_to'     => $carData['limited_to'],
                    'car_id_code'    => $carData['car_id_code'],
                    'specs_origin'   => $carData['specs_origin'],
                    'warranty'       => $carData['warranty'],
                    'kilometer'      => $carData['kilometer'],
                    'key_features'   => $carData['key_features'],
                    'gallery'        => $carData['gallery'],
                ],
            ]);
        }
    }
}
