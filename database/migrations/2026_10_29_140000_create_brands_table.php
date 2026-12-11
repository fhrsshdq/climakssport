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
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('badge')->nullable();
            $table->string('collection_title')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('tagline')->nullable();
            $table->string('slogan')->nullable();
            $table->string('origin')->nullable();
            $table->text('desc')->nullable();
            $table->string('cover_image')->nullable(); // Foto kartu showcase (seperti di screenshot)
            $table->string('hero_img')->nullable(); // Foto hero fallback
            $table->string('video_path')->nullable(); // File video yang diupload ke storage
            $table->string('video_url', 500)->nullable(); // URL video eksternal / CDN
            $table->string('logo')->nullable(); // SVG atau PNG logo resmi
            $table->string('accent_color')->default('#ffffff');
            $table->string('accent_hex')->default('#e30613');
            $table->json('keywords')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
