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
        Schema::table('jenis_services', function (Blueprint $table) {
            $table->text('parts_replaced')->nullable()->after('description');
            $table->text('inspection_points')->nullable()->after('parts_replaced');
            $table->text('advantages')->nullable()->after('inspection_points');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenis_services', function (Blueprint $table) {
            $table->dropColumn(['parts_replaced', 'inspection_points', 'advantages']);
        });
    }
};
