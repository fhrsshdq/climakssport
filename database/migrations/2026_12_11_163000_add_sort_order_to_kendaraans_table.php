<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('kendaraans', 'sort_order')) {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->integer('sort_order')->default(0)->index();
            });
        }

        // Isi nilai awal sort_order secara berurutan berdasarkan id saat ini
        $ids = DB::table('kendaraans')->orderBy('id', 'asc')->pluck('id');
        foreach ($ids as $index => $id) {
            DB::table('kendaraans')
                ->where('id', $id)
                ->update(['sort_order' => $index + 1]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kendaraans', 'sort_order')) {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->dropColumn('sort_order');
            });
        }
    }
};
