<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            if (!Schema::hasColumn('transaksis', 'kendaraan_id')) {
                $table->foreignId('kendaraan_id')
                    ->nullable()
                    ->after('booking_service_id')
                    ->constrained('kendaraans')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('transaksis', 'purchase_type')) {
                $table->string('purchase_type', 50)
                    ->nullable()
                    ->after('kendaraan_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            if (Schema::hasColumn('transaksis', 'kendaraan_id')) {
                $table->dropForeign(['kendaraan_id']);
                $table->dropColumn('kendaraan_id');
            }

            if (Schema::hasColumn('transaksis', 'purchase_type')) {
                $table->dropColumn('purchase_type');
            }
        });
    }
};
