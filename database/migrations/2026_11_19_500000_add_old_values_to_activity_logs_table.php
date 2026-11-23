<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            // Isi lama untuk kolom yang berubah (kolom "changes" berisi isi baru). Bukan bernama "original" karena bentrok dengan properti internal Eloquent.
            $table->json('old_values')->nullable()->after('changes');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn('old_values');
        });
    }
};
