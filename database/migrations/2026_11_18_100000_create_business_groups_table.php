<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('business_groups', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // dipakai ?kelompok=slug dan business_activities.group_slug
            $table->string('title');
            $table->string('summary');
            $table->string('icon')->default('squares'); // nama ikon bawaan di x-ui.icon
            $table->string('icon_image')->nullable(); // ikon unggahan (path di disk public); jika ada, menggantikan ikon bawaan
            $table->string('image'); // foto kelompok: path file di disk public, atau link luar (https://...)
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_groups');
    }
};
