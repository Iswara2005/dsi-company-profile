<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Hero halaman yang isinya bukan satu baris data (Tentang Kami, Layanan, Galeri): satu baris per halaman
    public function up(): void
    {
        Schema::create('page_heroes', function (Blueprint $table) {
            $table->id();
            $table->string('page')->unique(); // kunci halaman: about, business-lines, gallery
            $table->string('hero_image')->nullable(); // path file di disk public, atau link luar; kosong = foto bawaan website
            $table->string('hero_title');
            $table->text('hero_description');
            $table->string('hero_button_label')->nullable(); // kosong = hero tanpa tombol
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_heroes');
    }
};
