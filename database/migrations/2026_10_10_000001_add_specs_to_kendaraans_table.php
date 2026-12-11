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
        Schema::table('kendaraans', function (Blueprint $table) {
            $table->string('engine')->nullable()->after('model');
            $table->string('power')->nullable()->after('engine');
            $table->string('torque')->nullable()->after('power');
            $table->string('acceleration')->nullable()->after('torque');
            $table->string('top_speed')->nullable()->after('acceleration');
            $table->string('transmission')->nullable()->after('top_speed');
            $table->string('drive_type')->nullable()->after('transmission');
            $table->string('fuel_type')->nullable()->after('drive_type');
            $table->string('status')->default('Ready Stock')->after('fuel_type');
            $table->text('features')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kendaraans', function (Blueprint $table) {
            $table->dropColumn([
                'engine',
                'power',
                'torque',
                'acceleration',
                'top_speed',
                'transmission',
                'drive_type',
                'fuel_type',
                'status',
                'features'
            ]);
        });
    }
};
