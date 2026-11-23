<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Halaman Kontak hanya punya satu data (satu baris), bukan daftar
    public function up(): void
    {
        Schema::create('contact_pages', function (Blueprint $table) {
            $table->id();
            $table->string('hero_image')->nullable(); // path file di disk public, atau link luar; kosong = latar hitam
            $table->string('hero_title');
            $table->text('hero_description');
            $table->text('address');
            $table->text('maps_url'); // link Google Maps untuk alamat
            $table->text('maps_embed_url'); // link sematan peta (iframe); bisa panjang, jadi memakai text
            $table->string('phone'); // tampilan, mis. 0851-0042-9026
            $table->string('whatsapp_number'); // hanya angka dengan kode negara, mis. 6285100429026
            $table->string('email')->nullable(); // kosong = baris email disembunyikan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_pages');
    }
};
