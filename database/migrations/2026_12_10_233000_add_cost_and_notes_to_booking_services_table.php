<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            if (!Schema::hasColumn('booking_services', 'estimated_cost')) {
                $table->decimal('estimated_cost', 15, 2)->nullable()->after('complaint');
            }
            if (!Schema::hasColumn('booking_services', 'technician_notes')) {
                $table->text('technician_notes')->nullable()->after('estimated_cost');
            }
        });
    }

    public function down(): void
    {
        Schema::table('booking_services', function (Blueprint $table) {
            foreach (['estimated_cost', 'technician_notes'] as $col) {
                if (Schema::hasColumn('booking_services', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
