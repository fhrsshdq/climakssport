<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\Auth\CustomerPasswordResetController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriKendaraanController;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\Admin\KategoriSparepartController;
use App\Http\Controllers\Admin\SparepartController;
use App\Http\Controllers\Admin\JenisServiceController;
use App\Http\Controllers\Admin\SalesController;
use App\Http\Controllers\Admin\ReservasiTestDriveController;
use App\Http\Controllers\Admin\BookingServiceController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\Customer\CarOrderController;
use App\Http\Controllers\Customer\TestDriveController;

// Temporary: Setup supercar catalog (6 units per brand, without images) via browser
Route::get('/setup-cars', function () {
    $catId = \App\Models\KategoriKendaraan::first()?->id ?? 1;

    $brandPools = [
        'Mercedes-Benz' => [
            ['name' => 'Mercedes-AMG GT Black Series', 'model' => 'AMG GT Black Series', 'engine' => '4.0L Twin-Turbo V8', 'power' => '730 PS', 'torque' => '800 Nm', 'acceleration' => '3.2 detik', 'top_speed' => '325 km/h', 'transmission' => '7-Speed DCT', 'drive_type' => 'RWD', 'year' => 2023, 'price' => 11500000000],
            ['name' => 'Mercedes-AMG ONE', 'model' => 'AMG ONE', 'engine' => '1.6L V6 Hybrid F1', 'power' => '1.063 PS', 'torque' => 'N/A', 'acceleration' => '2.9 detik', 'top_speed' => '352 km/h', 'transmission' => '7-Speed Xtrac', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 48500000000],
            ['name' => 'Mercedes-AMG GT 63 S E Performance', 'model' => 'AMG GT 63 S', 'engine' => '4.0L V8 Hybrid', 'power' => '843 PS', 'torque' => '1.400 Nm', 'acceleration' => '2.9 detik', 'top_speed' => '316 km/h', 'transmission' => '9-Speed MCT', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 6950000000],
            ['name' => 'Mercedes-AMG G 63', 'model' => 'G 63', 'engine' => '4.0L Twin-Turbo V8', 'power' => '585 PS', 'torque' => '850 Nm', 'acceleration' => '4.5 detik', 'top_speed' => '220 km/h', 'transmission' => '9-Speed TCT', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 7850000000],
            ['name' => 'Mercedes-Maybach S 680 4MATIC', 'model' => 'Maybach S 680', 'engine' => '6.0L Twin-Turbo V12', 'power' => '612 PS', 'torque' => '900 Nm', 'acceleration' => '4.5 detik', 'top_speed' => '250 km/h', 'transmission' => '9G-TRONIC', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 9200000000],
            ['name' => 'Mercedes-AMG SL 63 Roadster', 'model' => 'AMG SL 63', 'engine' => '4.0L Twin-Turbo V8', 'power' => '585 PS', 'torque' => '800 Nm', 'acceleration' => '3.6 detik', 'top_speed' => '315 km/h', 'transmission' => '9-Speed MCT', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 5800000000],
        ],
        'Porsche' => [
            ['name' => 'Porsche 911 GT3 RS (992)', 'model' => '911 GT3 RS', 'engine' => '4.0L Flat-6 NA', 'power' => '525 PS', 'torque' => '465 Nm', 'acceleration' => '3.2 detik', 'top_speed' => '296 km/h', 'transmission' => '7-Speed PDK', 'drive_type' => 'RWD', 'year' => 2024, 'price' => 9850000000],
            ['name' => 'Porsche 911 Turbo S (992)', 'model' => '911 Turbo S', 'engine' => '3.7L Twin-Turbo Flat-6', 'power' => '650 PS', 'torque' => '800 Nm', 'acceleration' => '2.7 detik', 'top_speed' => '330 km/h', 'transmission' => '8-Speed PDK', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 8900000000],
            ['name' => 'Porsche 718 Cayman GT4 RS', 'model' => '718 GT4 RS', 'engine' => '4.0L Flat-6 NA', 'power' => '500 PS', 'torque' => '450 Nm', 'acceleration' => '3.4 detik', 'top_speed' => '315 km/h', 'transmission' => '7-Speed PDK', 'drive_type' => 'RWD', 'year' => 2024, 'price' => 6450000000],
            ['name' => 'Porsche Taycan Turbo GT', 'model' => 'Taycan Turbo GT', 'engine' => 'Dual Electric Motor', 'power' => '1.034 PS', 'torque' => '1.240 Nm', 'acceleration' => '2.2 detik', 'top_speed' => '305 km/h', 'transmission' => '2-Speed', 'drive_type' => 'AWD', 'year' => 2025, 'price' => 7200000000],
            ['name' => 'Porsche 911 S/T', 'model' => '911 S/T', 'engine' => '4.0L Flat-6 NA', 'power' => '525 PS', 'torque' => '465 Nm', 'acceleration' => '3.7 detik', 'top_speed' => '300 km/h', 'transmission' => '6-Speed Manual', 'drive_type' => 'RWD', 'year' => 2024, 'price' => 12500000000],
            ['name' => 'Porsche Cayenne Turbo GT', 'model' => 'Cayenne Turbo GT', 'engine' => '4.0L Twin-Turbo V8', 'power' => '659 PS', 'torque' => '850 Nm', 'acceleration' => '3.3 detik', 'top_speed' => '305 km/h', 'transmission' => '8-Speed Tiptronic', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 5900000000],
        ],
        'Ferrari' => [
            ['name' => 'Ferrari SF90 Stradale Assetto Fiorano', 'model' => 'SF90 Stradale', 'engine' => '4.0L V8 Hybrid', 'power' => '1.000 PS', 'torque' => '800 Nm', 'acceleration' => '2.5 detik', 'top_speed' => '340 km/h', 'transmission' => '8-Speed F1 DCT', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 18500000000],
            ['name' => 'Ferrari 296 GTB', 'model' => '296 GTB', 'engine' => '3.0L V6 Twin-Turbo Hybrid', 'power' => '830 PS', 'torque' => '740 Nm', 'acceleration' => '2.9 detik', 'top_speed' => '330 km/h', 'transmission' => '8-Speed F1 DCT', 'drive_type' => 'RWD', 'year' => 2024, 'price' => 12800000000],
            ['name' => 'Ferrari 812 Competizione', 'model' => '812 Competizione', 'engine' => '6.5L V12 NA', 'power' => '830 PS', 'torque' => '692 Nm', 'acceleration' => '2.85 detik', 'top_speed' => '340 km/h', 'transmission' => '7-Speed F1 DCT', 'drive_type' => 'RWD', 'year' => 2023, 'price' => 24000000000],
            ['name' => 'Ferrari Roma Spider', 'model' => 'Roma Spider', 'engine' => '3.9L Twin-Turbo V8', 'power' => '620 PS', 'torque' => '760 Nm', 'acceleration' => '3.4 detik', 'top_speed' => '320 km/h', 'transmission' => '8-Speed F1 DCT', 'drive_type' => 'RWD', 'year' => 2024, 'price' => 10500000000],
            ['name' => 'Ferrari Purosangue V12', 'model' => 'Purosangue', 'engine' => '6.5L V12 NA', 'power' => '725 PS', 'torque' => '716 Nm', 'acceleration' => '3.3 detik', 'top_speed' => '310 km/h', 'transmission' => '8-Speed F1 DCT', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 19500000000],
            ['name' => 'Ferrari F8 Tributo', 'model' => 'F8 Tributo', 'engine' => '3.9L Twin-Turbo V8', 'power' => '720 PS', 'torque' => '770 Nm', 'acceleration' => '2.9 detik', 'top_speed' => '340 km/h', 'transmission' => '7-Speed F1 DCT', 'drive_type' => 'RWD', 'year' => 2023, 'price' => 11900000000],
        ],
        'Lamborghini' => [
            ['name' => 'Lamborghini Revuelto V12 HPEV', 'model' => 'Revuelto', 'engine' => '6.5L V12 Hybrid', 'power' => '1.015 PS', 'torque' => '725 Nm', 'acceleration' => '2.5 detik', 'top_speed' => '350 km/h', 'transmission' => '8-Speed DCT', 'drive_type' => 'AWD', 'year' => 2025, 'price' => 22500000000],
            ['name' => 'Lamborghini Huracán Tecnica', 'model' => 'Huracán Tecnica', 'engine' => '5.2L V10 NA', 'power' => '640 PS', 'torque' => '565 Nm', 'acceleration' => '3.2 detik', 'top_speed' => '325 km/h', 'transmission' => '7-Speed LDF', 'drive_type' => 'RWD', 'year' => 2024, 'price' => 11400000000],
            ['name' => 'Lamborghini Huracán STO', 'model' => 'Huracán STO', 'engine' => '5.2L V10 NA', 'power' => '640 PS', 'torque' => '565 Nm', 'acceleration' => '3.0 detik', 'top_speed' => '310 km/h', 'transmission' => '7-Speed LDF', 'drive_type' => 'RWD', 'year' => 2023, 'price' => 13800000000],
            ['name' => 'Lamborghini Urus Performante', 'model' => 'Urus Performante', 'engine' => '4.0L Twin-Turbo V8', 'power' => '666 PS', 'torque' => '850 Nm', 'acceleration' => '3.3 detik', 'top_speed' => '306 km/h', 'transmission' => '8-Speed Auto', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 10200000000],
            ['name' => 'Lamborghini Aventador SVJ', 'model' => 'Aventador SVJ', 'engine' => '6.5L V12 NA', 'power' => '770 PS', 'torque' => '720 Nm', 'acceleration' => '2.8 detik', 'top_speed' => '350 km/h', 'transmission' => '7-Speed ISR', 'drive_type' => 'AWD', 'year' => 2022, 'price' => 21000000000],
            ['name' => 'Lamborghini Huracán Sterrato', 'model' => 'Huracán Sterrato', 'engine' => '5.2L V10 NA', 'power' => '610 PS', 'torque' => '560 Nm', 'acceleration' => '3.4 detik', 'top_speed' => '260 km/h', 'transmission' => '7-Speed LDF', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 12100000000],
        ],
        'McLaren' => [
            ['name' => 'McLaren 750S Coupe', 'model' => '750S', 'engine' => '4.0L Twin-Turbo V8', 'power' => '750 PS', 'torque' => '800 Nm', 'acceleration' => '2.8 detik', 'top_speed' => '332 km/h', 'transmission' => '7-Speed SSG', 'drive_type' => 'RWD', 'year' => 2024, 'price' => 11200000000],
            ['name' => 'McLaren 765LT', 'model' => '765LT', 'engine' => '4.0L Twin-Turbo V8', 'power' => '765 PS', 'torque' => '800 Nm', 'acceleration' => '2.8 detik', 'top_speed' => '330 km/h', 'transmission' => '7-Speed SSG', 'drive_type' => 'RWD', 'year' => 2023, 'price' => 15900000000],
            ['name' => 'McLaren Artura Spider', 'model' => 'Artura Spider', 'engine' => '3.0L V6 Hybrid', 'power' => '700 PS', 'torque' => '720 Nm', 'acceleration' => '3.0 detik', 'top_speed' => '330 km/h', 'transmission' => '8-Speed SSG', 'drive_type' => 'RWD', 'year' => 2025, 'price' => 9800000000],
            ['name' => 'McLaren GTS', 'model' => 'GTS', 'engine' => '4.0L Twin-Turbo V8', 'power' => '635 PS', 'torque' => '630 Nm', 'acceleration' => '3.2 detik', 'top_speed' => '326 km/h', 'transmission' => '7-Speed SSG', 'drive_type' => 'RWD', 'year' => 2024, 'price' => 8400000000],
            ['name' => 'McLaren Senna', 'model' => 'Senna', 'engine' => '4.0L Twin-Turbo V8', 'power' => '800 PS', 'torque' => '800 Nm', 'acceleration' => '2.8 detik', 'top_speed' => '340 km/h', 'transmission' => '7-Speed SSG', 'drive_type' => 'RWD', 'year' => 2021, 'price' => 32000000000],
            ['name' => 'McLaren 720S Spider', 'model' => '720S Spider', 'engine' => '4.0L Twin-Turbo V8', 'power' => '720 PS', 'torque' => '770 Nm', 'acceleration' => '2.9 detik', 'top_speed' => '341 km/h', 'transmission' => '7-Speed SSG', 'drive_type' => 'RWD', 'year' => 2023, 'price' => 10500000000],
        ],
        'BMW' => [
            ['name' => 'BMW M4 CSL (G82)', 'model' => 'M4 CSL', 'engine' => '3.0L TwinPower I6', 'power' => '550 PS', 'torque' => '650 Nm', 'acceleration' => '3.7 detik', 'top_speed' => '307 km/h', 'transmission' => '8-Speed M Steptronic', 'drive_type' => 'RWD', 'year' => 2024, 'price' => 4250000000],
            ['name' => 'BMW M3 CS (G80)', 'model' => 'M3 CS', 'engine' => '3.0L TwinPower I6', 'power' => '550 PS', 'torque' => '650 Nm', 'acceleration' => '3.4 detik', 'top_speed' => '302 km/h', 'transmission' => '8-Speed M Steptronic', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 3950000000],
            ['name' => 'BMW M8 Competition Coupe', 'model' => 'M8 Competition', 'engine' => '4.4L TwinPower V8', 'power' => '625 PS', 'torque' => '750 Nm', 'acceleration' => '3.2 detik', 'top_speed' => '305 km/h', 'transmission' => '8-Speed M Steptronic', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 4850000000],
            ['name' => 'BMW M5 CS (F90)', 'model' => 'M5 CS', 'engine' => '4.4L TwinPower V8', 'power' => '635 PS', 'torque' => '750 Nm', 'acceleration' => '3.0 detik', 'top_speed' => '305 km/h', 'transmission' => '8-Speed M Steptronic', 'drive_type' => 'AWD', 'year' => 2023, 'price' => 5100000000],
            ['name' => 'BMW XM Label Red', 'model' => 'XM Label Red', 'engine' => '4.4L V8 Hybrid', 'power' => '748 PS', 'torque' => '1.000 Nm', 'acceleration' => '3.8 detik', 'top_speed' => '290 km/h', 'transmission' => '8-Speed M Steptronic', 'drive_type' => 'AWD', 'year' => 2024, 'price' => 6200000000],
            ['name' => 'BMW M2 Coupe (G87)', 'model' => 'M2 Coupe', 'engine' => '3.0L TwinPower I6', 'power' => '480 PS', 'torque' => '600 Nm', 'acceleration' => '4.0 detik', 'top_speed' => '285 km/h', 'transmission' => '8-Speed M Steptronic', 'drive_type' => 'RWD', 'year' => 2024, 'price' => 2150000000],
        ],
    ];

    $added = 0;
    foreach ($brandPools as $brand => $pool) {
        $currentCount = \App\Models\Kendaraan::where('brand', $brand)->count();
        foreach ($pool as $car) {
            if ($currentCount >= 6) break;
            if (\App\Models\Kendaraan::where('name', $car['name'])->exists()) continue;

            \App\Models\Kendaraan::create(array_merge($car, [
                'kategori_kendaraan_id' => $catId,
                'brand' => $brand,
                'fuel_type' => 'Bensin (RON 98+)',
                'status' => 'Ready Stock',
                'description' => "Unit eksklusif {$car['name']} dengan performa tinggi, spesifikasi lengkap showroom, dan kondisi prima siap koleksi.",
                'features' => [
                    'body_type' => 'Coupe',
                    'exterior_color' => 'Factory Signature',
                    'interior_color' => 'Alcantara / Leather',
                    'specs_origin' => 'CBU Official Import',
                    'warranty' => '3 Tahun Showroom Warranty',
                    'kilometer' => '250 KM',
                    'key_features' => [
                        'Carbon Ceramic Brake System',
                        'Aerodinamika Serat Karbon Aktif',
                        'Interior Sport Bucket Seats',
                        'Sport Exhaust System',
                    ],
                ],
            ]));
            $currentCount++;
            $added++;
        }
    }

    return response()->json([
        'message' => "Berhasil melengkapi! {$added} unit baru ditambahkan sehingga setiap brand (Mercedes-Benz, Porsche, Ferrari, Lamborghini, McLaren, BMW) sekarang memiliki tepat 6 unit.",
    ]);
});

// Temporary: Setup 5 akun & role admin RBAC via browser
Route::get('/setup-roles', function () {
    $accounts = [
        ['email' => 'owner@climaxsport.com',        'name' => 'Owner Climax',        'role' => 'owner'],
        ['email' => 'superadmin@climaxsport.com',   'name' => 'Superadmin Climax',   'role' => 'superadmin'],
        ['email' => 'showroom@climaxsport.com',     'name' => 'Showroom Climax',     'role' => 'showroom'],
        ['email' => 'sukucadang@climaxsport.com',   'name' => 'Suku Cadang Climax',  'role' => 'suku_cadang'],
        ['email' => 'administrasi@climaxsport.com', 'name' => 'Administrasi Climax', 'role' => 'administrasi'],
    ];

    $roles = \App\Models\User::getAdminRolesMap();
    $roles['admin@climaxsport.com'] = 'superadmin';

    foreach ($accounts as $acc) {
        \App\Models\User::updateOrCreate(
            ['email' => $acc['email']],
            ['name' => $acc['name'], 'password' => 'admin123']
        );
        $roles[$acc['email']] = $acc['role'];
    }

    \App\Models\User::saveAdminRolesMap($roles);

    return response()->json([
        'message'  => '5 akun role RBAC (Owner, Superadmin, Showroom, Suku Cadang, Administrasi) berhasil dibuat/direset!',
        'password' => 'admin123',
        'accounts' => $accounts,
    ]);
});

Route::get('/setup-admin', function () {
    $admin = \App\Models\User::updateOrCreate(
        ['email' => 'admin@climaxsport.com'],
        [
            'name'     => 'Admin Climax',
            'password' => 'admin123', // model sudah auto-hash via cast 'hashed'
        ]
    );
    return response()->json([
        'status'  => 'success',
        'message' => 'Admin berhasil dibuat/direset!',
        'email'   => $admin->email,
        'password'=> 'admin123',
    ]);
});

// Temporary: Jalankan migration via browser
Route::get('/run-migrate', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    $output = \Illuminate\Support\Facades\Artisan::output();
    return response()->json(['status' => 'done', 'output' => $output]);
});

// Public Customer Routes
Route::get('/seed-supercars', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    $migrateOutput = \Illuminate\Support\Facades\Artisan::output();

    \Illuminate\Support\Facades\Artisan::call('db:seed', [
        '--class' => 'SupercarKendaraanSeeder',
        '--force' => true
    ]);
    $seedOutput = \Illuminate\Support\Facades\Artisan::output();

    return response()->json([
        'status' => 'success',
        'migrate' => $migrateOutput,
        'seed' => $seedOutput,
        'count' => \App\Models\Kendaraan::count(),
        'brands' => \App\Models\Kendaraan::select('brand', \Illuminate\Support\Facades\DB::raw('count(*) as count'))->groupBy('brand')->get(),
        'cars' => \App\Models\Kendaraan::select('id', 'brand', 'name', 'model', 'power', 'acceleration', 'image')->get()
    ]);
});

Route::get('/', function () {
    $kendaraans = \App\Models\Kendaraan::with('kategori')->orderBy('sort_order', 'asc')->orderBy('id', 'asc')->get();
    return view('customer.home', compact('kendaraans'));
})->name('home');

Route::get('/brand/{slug}', [BrandController::class, 'show'])->name('brand.show');

// Protected Customer Transactional, Booking & Account Routes (Wajib Login Customer)
// Didefinisikan SEBELUM /car/{id}/{slug?} agar /car/invoice/{invoice_number} tidak tertangkap sebagai {id}
Route::middleware('auth:customer')->group(function () {
    // Profil & Akun Customer
    Route::get('/profile', [\App\Http\Controllers\Customer\ProfileController::class, 'index'])->name('customer.profile');
    Route::post('/customer/profile/update', [CustomerAuthController::class, 'updateProfile'])->name('customer.profile.update');
    Route::post('/notifications/mark-read', [\App\Http\Controllers\Customer\ProfileController::class, 'markNotificationsRead'])->name('customer.notifications.mark-read');
    Route::post('/notifications/clear', [\App\Http\Controllers\Customer\ProfileController::class, 'clearNotifications'])->name('customer.notifications.clear');

    // Pembelian / Reservasi Unit Kendaraan & Invoice
    Route::get('/car/invoice/{invoice_number}', [CarOrderController::class, 'invoice'])->name('car.invoice');
    Route::post('/car/invoice/{invoice_number}/pay', [CarOrderController::class, 'simulatePayment'])->name('car.invoice.pay');
    Route::post('/car/{kendaraan}/reserve', [CarOrderController::class, 'reserve'])->name('car.reserve');

    // Pengajuan Showroom Viewing / VIP Test Drive
    Route::post('/test-drive', [TestDriveController::class, 'store'])->name('customer.test-drive.store');
    Route::post('/test-drive/{reservasi}/cancel', [\App\Http\Controllers\Customer\ProfileController::class, 'cancelTestDrive'])->name('customer.test-drive.cancel');

    // Pembelian / Checkout Sparepart & Invoice
    Route::post('/sparepart/buy', [\App\Http\Controllers\Customer\SparepartPageController::class, 'buy'])->name('sparepart.buy');
    Route::get('/sparepart/invoice/{invoice_number}', [\App\Http\Controllers\Customer\SparepartPageController::class, 'invoice'])->name('sparepart.invoice');
    Route::post('/sparepart/invoice/{invoice_number}/upload-proof', [\App\Http\Controllers\Customer\SparepartPageController::class, 'uploadProof'])->name('sparepart.invoice.upload-proof');

    // Booking Service Clinic & Invoice
    Route::post('/servis/book-inline', [\App\Http\Controllers\Customer\ServicePageController::class, 'storeInline'])->name('service.booking.inline');
    Route::post('/servis/book', [\App\Http\Controllers\Customer\ServicePageController::class, 'store'])->name('service.booking.store');
    Route::get('/servis/invoice/{invoice_number}', [\App\Http\Controllers\Customer\ServicePageController::class, 'invoice'])->name('service.invoice');
    Route::post('/servis/booking/{booking}/cancel', [\App\Http\Controllers\Customer\ProfileController::class, 'cancelServiceBooking'])->name('service.booking.cancel');
    Route::post('/booking-service', [\App\Http\Controllers\Customer\BookingServiceController::class, 'store'])->name('customer.booking-service.store');
});

Route::get('/car/{id}', [BrandController::class, 'carDetail'])->whereNumber('id')->name('car.show');
Route::get('/car/{id}/{slug?}', [BrandController::class, 'carDetail'])->whereNumber('id')->name('car.show.slug');

Route::get('/login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login']);
Route::get('/forgot-password', [CustomerPasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/forgot-password', [CustomerPasswordResetController::class, 'sendOtp'])->name('password.otp.send');
Route::post('/forgot-password/resend', [CustomerPasswordResetController::class, 'resendOtp'])->name('password.otp.resend');
Route::get('/reset-password-otp', [CustomerPasswordResetController::class, 'showResetForm'])->name('password.reset.otp');
Route::post('/reset-password-otp', [CustomerPasswordResetController::class, 'resetPassword'])->name('password.reset.otp.submit');
Route::get('/register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'register']);
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

Route::get('/about', function () {
    return view('customer.about');
})->name('about');

// Public Read-Only Catalog & Experience Pages (Test Drive, Service, Spareparts)
Route::get('/test-drive', [TestDriveController::class, 'index'])->name('test-drive.index');
Route::get('/servis', [\App\Http\Controllers\Customer\ServicePageController::class, 'index'])->name('service.index');
Route::get('/servis/slots', [\App\Http\Controllers\Customer\ServicePageController::class, 'checkSlots'])->name('service.slots');
Route::get('/servis/paket/{id}', [\App\Http\Controllers\Customer\ServicePageController::class, 'show'])->name('service.show');
Route::get('/servis/{id}', [\App\Http\Controllers\Customer\ServicePageController::class, 'show'])->whereNumber('id');
Route::get('/sparepart', [\App\Http\Controllers\Customer\SparepartPageController::class, 'index'])->name('sparepart.index');
Route::get('/sparepart/cari', [\App\Http\Controllers\Customer\SparepartPageController::class, 'search'])->name('sparepart.search');
Route::get('/sparepart/{id}', [\App\Http\Controllers\Customer\SparepartPageController::class, 'show'])->whereNumber('id')->name('sparepart.show');
Route::get('/spareparts', fn() => redirect()->route('sparepart.index'));

// Seeder Helper for Spareparts via Browser
Route::get('/seed-spareparts', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    $migrateOutput = \Illuminate\Support\Facades\Artisan::output();

    \Illuminate\Support\Facades\Artisan::call('db:seed', [
        '--class' => 'SparepartServiceSeeder',
        '--force' => true
    ]);
    $seedOutput = \Illuminate\Support\Facades\Artisan::output();

    return response()->json([
        'status' => 'success',
        'migrate' => $migrateOutput,
        'seed' => $seedOutput,
        'count' => \App\Models\Sparepart::count(),
        'categories' => \App\Models\KategoriSparepart::withCount('spareparts')->get(),
    ]);
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:web')->group(function () {
        // Dashboard Overview (terbuka untuk seluruh 5 role admin, tampilan menyesuaikan role)
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // 1. DIVISI SHOWROOM (owner, superadmin, showroom)
        Route::middleware('admin.role:showroom')->group(function () {
            Route::get('brand', [\App\Http\Controllers\Admin\BrandController::class, 'index'])->name('brand.index');
            Route::put('brand/{brand}', [\App\Http\Controllers\Admin\BrandController::class, 'update'])->name('brand.update');
            Route::post('brand/{brand}/upload-video', [\App\Http\Controllers\Admin\BrandController::class, 'uploadVideo'])->name('brand.upload-video');
            Route::delete('brand/{brand}/delete-video', [\App\Http\Controllers\Admin\BrandController::class, 'deleteVideo'])->name('brand.delete-video');

            Route::resource('kategori-kendaraan', KategoriKendaraanController::class);
            Route::post('kendaraan/reorder', [KendaraanController::class, 'reorder'])->name('kendaraan.reorder');
            Route::resource('kendaraan', KendaraanController::class);

            Route::get('test-drive', [ReservasiTestDriveController::class, 'index'])->name('test-drive.index');
            Route::put('test-drive/{reservasiTestDrive}', [ReservasiTestDriveController::class, 'updateStatus'])->name('test-drive.update');
            Route::delete('test-drive/{reservasiTestDrive}', [ReservasiTestDriveController::class, 'destroy'])->name('test-drive.destroy');
        });

        // 2. DIVISI SUKU CADANG & BENGKEL (owner, superadmin, suku_cadang)
        Route::middleware('admin.role:suku_cadang')->group(function () {
            Route::resource('kategori-sparepart', KategoriSparepartController::class);
            Route::resource('sparepart', SparepartController::class);

            Route::resource('jenis-service', JenisServiceController::class);
            Route::post('jenis-service/slot-quotas', [JenisServiceController::class, 'updateSlotQuotas'])->name('jenis-service.slot-quotas');

            Route::get('booking-service', [BookingServiceController::class, 'index'])->name('booking-service.index');
            Route::put('booking-service/{bookingService}', [BookingServiceController::class, 'updateStatus'])->name('booking-service.update');
            Route::delete('booking-service/{bookingService}', [BookingServiceController::class, 'destroy'])->name('booking-service.destroy');
        });

        // 3. DIVISI ADMINISTRASI & KEUANGAN (superadmin, administrasi; + owner khusus Read-Only GET transaksi)
        Route::middleware('admin.role:owner,administrasi')->group(function () {
            Route::get('transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
            Route::get('transaksi/{transaksi}', [TransaksiController::class, 'show'])->name('transaksi.show');
        });

        Route::middleware('admin.role:administrasi')->group(function () {
            Route::post('transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
            Route::put('transaksi/{transaksi}', [TransaksiController::class, 'updateStatus'])->name('transaksi.update');
            Route::delete('transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');

            Route::get('customer', [CustomerController::class, 'index'])->name('customer.index');
            Route::patch('customer/{customer}/toggle-vip', [CustomerController::class, 'toggleVip'])->name('customer.toggle-vip');
            Route::delete('customer/{customer}', [CustomerController::class, 'destroy'])->name('customer.destroy');

            Route::resource('sales', SalesController::class);
        });

        // 4. KELOLA ADMIN & HAK AKSES (HANYA owner & superadmin)
        Route::middleware('admin.role:owner,superadmin')->group(function () {
            Route::get('kelola-admin', [\App\Http\Controllers\Admin\KelolaAdminController::class, 'index'])->name('kelola-admin.index');
            Route::post('kelola-admin', [\App\Http\Controllers\Admin\KelolaAdminController::class, 'store'])->name('kelola-admin.store');
            Route::put('kelola-admin/{user}/role', [\App\Http\Controllers\Admin\KelolaAdminController::class, 'updateRole'])->name('kelola-admin.update-role');
            Route::delete('kelola-admin/{user}', [\App\Http\Controllers\Admin\KelolaAdminController::class, 'destroy'])->name('kelola-admin.destroy');
        });
    });
});
