<?php
// update_migrations.php
$dir = __DIR__ . '/database/migrations/';

function updateMigration($filename, $upContent) {
    global $dir;
    $path = $dir . $filename;
    if (!file_exists($path)) {
        foreach (scandir($dir) as $file) {
            if (str_ends_with($file, $filename)) {
                $path = $dir . $file;
                break;
            }
        }
    }
    
    $content = file_get_contents($path);
    $content = preg_replace('/public function up\(\): void\s*\{.*?\}/s', "public function up(): void\n    {\n" . $upContent . "\n    }", $content);
    file_put_contents($path, $content);
}

// 1. Users (Admin) - modify existing
$usersUp = <<<EOT
        Schema::create('users', function (Blueprint \$table) {
            \$table->id();
            \$table->string('name');
            \$table->string('email')->unique();
            \$table->timestamp('email_verified_at')->nullable();
            \$table->string('password');
            \$table->rememberToken();
            \$table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint \$table) {
            \$table->string('email')->primary();
            \$table->string('token');
            \$table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint \$table) {
            \$table->string('id')->primary();
            \$table->foreignId('user_id')->nullable()->index();
            \$table->string('ip_address', 45)->nullable();
            \$table->text('user_agent')->nullable();
            \$table->longText('payload');
            \$table->integer('last_activity')->index();
        });
EOT;
updateMigration('0001_01_01_000000_create_users_table.php', $usersUp);

// 2. Customers
$customersUp = <<<EOT
        Schema::create('customers', function (Blueprint \$table) {
            \$table->id();
            \$table->string('name');
            \$table->string('email')->unique();
            \$table->string('phone')->nullable();
            \$table->string('password');
            \$table->text('address')->nullable();
            \$table->timestamps();
        });
EOT;
updateMigration('create_customers_table.php', $customersUp);

// 3. Sales
$salesUp = <<<EOT
        Schema::create('sales', function (Blueprint \$table) {
            \$table->id();
            \$table->string('name');
            \$table->string('phone');
            \$table->string('whatsapp')->nullable();
            \$table->boolean('is_active')->default(true);
            \$table->timestamps();
        });
EOT;
updateMigration('create_sales_table.php', $salesUp);

// 4. Kategori Kendaraan
$kategoriKendaraanUp = <<<EOT
        Schema::create('kategori_kendaraans', function (Blueprint \$table) {
            \$table->id();
            \$table->string('name');
            \$table->text('description')->nullable();
            \$table->timestamps();
        });
EOT;
updateMigration('create_kategori_kendaraans_table.php', $kategoriKendaraanUp);

// 5. Kendaraan
$kendaraanUp = <<<EOT
        Schema::create('kendaraans', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('kategori_kendaraan_id')->constrained('kategori_kendaraans')->onDelete('cascade');
            \$table->string('name');
            \$table->string('brand');
            \$table->string('model');
            \$table->year('year');
            \$table->decimal('price', 15, 2);
            \$table->text('description')->nullable();
            \$table->string('image')->nullable();
            \$table->timestamps();
        });
EOT;
updateMigration('create_kendaraans_table.php', $kendaraanUp);

// 6. Kategori Sparepart
$kategoriSparepartUp = <<<EOT
        Schema::create('kategori_spareparts', function (Blueprint \$table) {
            \$table->id();
            \$table->string('name');
            \$table->timestamps();
        });
EOT;
updateMigration('create_kategori_spareparts_table.php', $kategoriSparepartUp);

// 7. Sparepart
$sparepartUp = <<<EOT
        Schema::create('spareparts', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('kategori_sparepart_id')->constrained('kategori_spareparts')->onDelete('cascade');
            \$table->string('name');
            \$table->string('sku')->unique();
            \$table->decimal('price', 15, 2);
            \$table->integer('stock')->default(0);
            \$table->text('description')->nullable();
            \$table->string('image')->nullable();
            \$table->timestamps();
        });
EOT;
updateMigration('create_spareparts_table.php', $sparepartUp);

// 8. Reservasi Test Drive
$reservasiTestDriveUp = <<<EOT
        Schema::create('reservasi_test_drives', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            \$table->foreignId('kendaraan_id')->constrained('kendaraans')->onDelete('cascade');
            \$table->foreignId('sales_id')->constrained('sales')->onDelete('cascade');
            \$table->date('schedule_date');
            \$table->time('schedule_time');
            \$table->string('status')->default('Menunggu'); // Menunggu, Dikonfirmasi, Selesai, Dibatalkan
            \$table->text('notes')->nullable();
            \$table->timestamps();
        });
EOT;
updateMigration('create_reservasi_test_drives_table.php', $reservasiTestDriveUp);

// 9. Transaksi
$transaksiUp = <<<EOT
        Schema::create('transaksis', function (Blueprint \$table) {
            \$table->id();
            \$table->string('invoice_number')->unique();
            \$table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            \$table->decimal('total_amount', 15, 2);
            \$table->string('payment_method')->nullable();
            \$table->string('status')->default('Pending'); // Pending, Lunas, Dibatalkan
            \$table->timestamps();
        });
EOT;
updateMigration('create_transaksis_table.php', $transaksiUp);

// 10. Detail Transaksi
$detailTransaksiUp = <<<EOT
        Schema::create('detail_transaksis', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('transaksi_id')->constrained('transaksis')->onDelete('cascade');
            \$table->foreignId('sparepart_id')->constrained('spareparts')->onDelete('cascade');
            \$table->integer('quantity');
            \$table->decimal('unit_price', 15, 2);
            \$table->decimal('subtotal', 15, 2);
            \$table->timestamps();
        });
EOT;
updateMigration('create_detail_transaksis_table.php', $detailTransaksiUp);

// 11. Jenis Service
$jenisServiceUp = <<<EOT
        Schema::create('jenis_services', function (Blueprint \$table) {
            \$table->id();
            \$table->string('name');
            \$table->text('description')->nullable();
            \$table->decimal('estimated_cost', 15, 2)->nullable();
            \$table->timestamps();
        });
EOT;
updateMigration('create_jenis_services_table.php', $jenisServiceUp);

// 12. Jadwal Service
$jadwalServiceUp = <<<EOT
        Schema::create('jadwal_services', function (Blueprint \$table) {
            \$table->id();
            \$table->date('date');
            \$table->time('time');
            \$table->integer('quota')->default(1);
            \$table->timestamps();
        });
EOT;
updateMigration('create_jadwal_services_table.php', $jadwalServiceUp);

// 13. Booking Service
$bookingServiceUp = <<<EOT
        Schema::create('booking_services', function (Blueprint \$table) {
            \$table->id();
            \$table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            \$table->foreignId('kendaraan_id')->constrained('kendaraans')->onDelete('cascade'); // bisa nullable jika kendaraan pelanggan, tapi ikut proposal aja
            \$table->foreignId('jenis_service_id')->constrained('jenis_services')->onDelete('cascade');
            \$table->date('schedule_date');
            \$table->time('schedule_time');
            \$table->string('police_number');
            \$table->text('complaint')->nullable();
            \$table->string('status')->default('Menunggu'); // Menunggu, Dikonfirmasi, Diproses, Selesai, Dibatalkan
            \$table->timestamps();
        });
EOT;
updateMigration('create_booking_services_table.php', $bookingServiceUp);

echo "Migrations updated successfully.\n";
