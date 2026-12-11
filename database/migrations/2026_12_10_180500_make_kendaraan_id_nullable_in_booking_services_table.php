<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            if (Schema::hasColumn('booking_services', 'kendaraan_id')) {
                $table->unsignedBigInteger('kendaraan_id')->nullable()->change();
            }
            if (Schema::hasColumn('booking_services', 'jenis_service_id')) {
                $table->unsignedBigInteger('jenis_service_id')->nullable()->change();
            }
        });

        Schema::table('detail_transaksis', function (Blueprint $table) {
            if (Schema::hasColumn('detail_transaksis', 'sparepart_id')) {
                $table->unsignedBigInteger('sparepart_id')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        // Biarkan nullable agar data booking kendaraan custom yang sudah tersimpan tidak rusak saat rollback
    }
};
