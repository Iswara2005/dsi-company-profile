<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_activities', function (Blueprint $table) {
            $table->id();
            $table->string('group_slug')->index(); // mengacu ke slug di config('company.business_groups')
            $table->string('slug')->unique(); // alamat halaman detail: /bidang-usaha/{slug}
            $table->string('title');
            $table->string('short');
            $table->text('description'); // paragraf dipisah baris kosong
            $table->string('image')->nullable(); // path file di disk public, atau link luar; kosong = foto kelompok
            $table->json('scope')->nullable(); // [{title, description, items: []}]
            $table->boolean('show_steps')->default(false); // tampilkan langkah konsultasi IoT
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_activities');
    }
};
