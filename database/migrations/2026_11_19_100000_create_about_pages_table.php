 <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Halaman Tentang Kami hanya punya satu data (satu baris), bukan daftar
    public function up(): void
    {
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable(); // foto profil: path file di disk public, atau link luar; kosong = panel hitam
            $table->text('profile'); // paragraf dipisah baris kosong
            $table->text('vision');
            $table->json('missions'); // [{text}]
            $table->text('advantages_intro')->nullable();
            $table->string('advantages_image')->nullable(); // foto latar bagian Keunggulan; kosong = latar hitam polos
            $table->json('advantages'); // [{icon, title, description}]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};
