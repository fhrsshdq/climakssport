<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('booking_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('kendaraan_id')->constrained('kendaraans')->onDelete('cascade'); // bisa nullable jika kendaraan pelanggan, tapi ikut proposal aja
            $table->foreignId('jenis_service_id')->constrained('jenis_services')->onDelete('cascade');
            $table->date('schedule_date');
            $table->time('schedule_time');
            $table->string('police_number');
            $table->text('complaint')->nullable();
            $table->string('status')->default('Menunggu'); // Menunggu, Dikonfirmasi, Diproses, Selesai, Dibatalkan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_services');
    }
};
