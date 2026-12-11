<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@climaxsport.com'],
            [
                'name' => 'Admin Climax',
                'password' => 'admin123', // auto-hashed via User model cast
            ]
        );

        \App\Models\Customer::updateOrCreate(
            ['email' => 'customer@demo.com'],
            [
                'name' => 'Customer Demo',
                'phone' => config('services.whatsapp.local_number'),
                'password' => bcrypt('password123'),
                'address' => 'Jl. Demo No. 123',
            ]
        );

        $this->call([
            BrandSeeder::class,
            SupercarKendaraanSeeder::class,
            SparepartServiceSeeder::class,
            JenisServiceSeeder::class,
            SalesSeeder::class,
        ]);
    }
}
