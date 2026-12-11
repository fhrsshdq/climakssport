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
            $table->string('category')->nullable()->after('name');
            $table->string('estimated_duration')->nullable()->after('estimated_cost');
            $table->text('features')->nullable()->after('description');
            $table->string('warranty')->nullable()->after('estimated_duration');
            $table->string('icon')->nullable()->after('warranty');
            $table->boolean('is_active')->default(true)->after('icon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenis_services', function (Blueprint $table) {
            $table->dropColumn(['category', 'estimated_duration', 'features', 'warranty', 'icon', 'is_active']);
        });
    }
};
