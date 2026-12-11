<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sales;

class SalesSeeder extends Seeder
{
    public function run(): void
    {
        $salesList = [
            [
                'name' => 'Alexander Pratama',
                'phone' => '081288991122',
                'whatsapp' => '081288991122',
                'is_active' => true,
            ],
            [
                'name' => 'David Kusuma',
                'phone' => '081288991133',
                'whatsapp' => '081288991133',
                'is_active' => true,
            ],
            [
                'name' => 'Natasha Wijaya',
                'phone' => '081288991144',
                'whatsapp' => '081288991144',
                'is_active' => true,
            ],
        ];

        foreach ($salesList as $s) {
            Sales::updateOrCreate(['phone' => $s['phone']], $s);
        }
    }
}
