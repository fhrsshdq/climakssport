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
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'membership_tier')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('membership_tier', 20)->default('regular')->after('email');
            });
        }

        if (Schema::hasTable('customers') && !Schema::hasColumn('customers', 'membership_tier')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('membership_tier', 20)->default('regular')->after('email');
            });
        }

        if (Schema::hasTable('reservasi_test_drives')) {
            Schema::table('reservasi_test_drives', function (Blueprint $table) {
                if (!Schema::hasColumn('reservasi_test_drives', 'test_drive_location')) {
                    $table->string('test_drive_location', 120)->nullable()->after('schedule_time');
                }
                if (!Schema::hasColumn('reservasi_test_drives', 'is_vip_priority')) {
                    $table->boolean('is_vip_priority')->default(false)->after('status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'membership_tier')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('membership_tier');
            });
        }

        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'membership_tier')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropColumn('membership_tier');
            });
        }

        if (Schema::hasTable('reservasi_test_drives')) {
            Schema::table('reservasi_test_drives', function (Blueprint $table) {
                $cols = [];
                if (Schema::hasColumn('reservasi_test_drives', 'test_drive_location')) {
                    $cols[] = 'test_drive_location';
                }
                if (Schema::hasColumn('reservasi_test_drives', 'is_vip_priority')) {
                    $cols[] = 'is_vip_priority';
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
