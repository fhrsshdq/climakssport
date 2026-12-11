<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_services', 'transaksi_id')) {
                $table->foreignId('transaksi_id')->nullable()->after('customer_id')->constrained('transaksis')->nullOnDelete();
            }
            if (!Schema::hasColumn('booking_services', 'custom_vehicle_name')) {
                $table->string('custom_vehicle_name')->nullable()->after('kendaraan_id');
            }
            if (!Schema::hasColumn('booking_services', 'service_location')) {
                $table->string('service_location')->default('Climax Flagship BSD')->after('schedule_time');
            }
        });

        Schema::table('transaksis', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksis', 'booking_service_id')) {
                $table->foreignId('booking_service_id')->nullable()->after('customer_id')->constrained('booking_services')->nullOnDelete();
            }
            if (!Schema::hasColumn('transaksis', 'notes')) {
                $table->text('notes')->nullable()->after('status');
            }
        });

        Schema::table('detail_transaksis', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_transaksis', 'jenis_service_id')) {
                $table->foreignId('jenis_service_id')->nullable()->after('sparepart_id')->constrained('jenis_services')->nullOnDelete();
            }
            if (!Schema::hasColumn('detail_transaksis', 'item_name')) {
                $table->string('item_name')->nullable()->after('jenis_service_id');
            }
        });

        // Make sparepart_id nullable in detail_transaksis
        try {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE detail_transaksis MODIFY sparepart_id BIGINT UNSIGNED NULL');
        } catch (\Throwable $e) {
            // ignore if already nullable or fails
        }

        // Make kendaraan_id nullable in booking_services
        try {
            \Illuminate\Support\Facades\DB::statement('ALTER TABLE booking_services MODIFY kendaraan_id BIGINT UNSIGNED NULL');
        } catch (\Throwable $e) {
            // ignore if already nullable or fails
        }
    }

    public function down(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            if (Schema::hasColumn('booking_services', 'transaksi_id')) {
                $table->dropForeign(['transaksi_id']);
                $table->dropColumn('transaksi_id');
            }
            if (Schema::hasColumn('booking_services', 'custom_vehicle_name')) {
                $table->dropColumn('custom_vehicle_name');
            }
            if (Schema::hasColumn('booking_services', 'service_location')) {
                $table->dropColumn('service_location');
            }
        });

        Schema::table('transaksis', function (Blueprint $table) {
            if (Schema::hasColumn('transaksis', 'booking_service_id')) {
                $table->dropForeign(['booking_service_id']);
                $table->dropColumn('booking_service_id');
            }
            if (Schema::hasColumn('transaksis', 'notes')) {
                $table->dropColumn('notes');
            }
        });

        Schema::table('detail_transaksis', function (Blueprint $table) {
            if (Schema::hasColumn('detail_transaksis', 'jenis_service_id')) {
                $table->dropForeign(['jenis_service_id']);
                $table->dropColumn('jenis_service_id');
            }
            if (Schema::hasColumn('detail_transaksis', 'item_name')) {
                $table->dropColumn('item_name');
            }
        });
    }
};
