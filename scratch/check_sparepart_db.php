<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "KategoriSparepart count: " . \App\Models\KategoriSparepart::count() . "\n";
foreach (\App\Models\KategoriSparepart::withCount('spareparts')->get() as $k) {
    echo "ID: {$k->id} | Name: {$k->name} | Items: {$k->spareparts_count}\n";
}

echo "\nTotal Spareparts: " . \App\Models\Sparepart::count() . "\n";
foreach (\App\Models\Sparepart::with('kategori')->get() as $sp) {
    $catName = $sp->kategori ? $sp->kategori->name : 'No category';
    echo "Part: {$sp->name} (SKU: {$sp->sku}, Price: {$sp->price}) -> Category: {$catName}\n";
}
