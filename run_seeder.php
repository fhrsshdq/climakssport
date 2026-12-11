<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);

$status = $kernel->call('db:seed', [
    '--class' => 'SupercarKendaraanSeeder',
    '--force' => true
]);

echo "Seeder finished with output:\n" . $kernel->output() . "\n";
