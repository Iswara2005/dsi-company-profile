<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Halaman Beranda hanya punya satu data (satu baris), bukan daftar
    public function up(): void
    {
        Schema::create('home_pages', function (Blueprint $table) {
            $table->id();
            $table->string('hero_image')->nullable(); // path file di disk public, atau link luar; kosong = latar hitam
            $table->string('hero_title');
            $table->text('hero_description');
            $table->string('hero_button_label')->nullable(); // kosong = hero tanpa tombol
            $table->text('highlights_intro')->nullable();
            $table->json('highlights'); // [{icon, title, description, image}]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_pages');
    }
};
