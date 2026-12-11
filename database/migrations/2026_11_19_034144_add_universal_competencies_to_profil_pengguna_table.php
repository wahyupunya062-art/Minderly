
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_pengguna', function (Blueprint $table) {
            $table->unsignedTinyInteger('pemecahan_masalah')->nullable();
            $table->unsignedTinyInteger('memahami_instruksi')->nullable();
            $table->unsignedTinyInteger('kreativitas')->nullable();
            $table->unsignedTinyInteger('penguasaan_teknologi')->nullable();
            $table->unsignedTinyInteger('komunikasi')->nullable();
            $table->unsignedTinyInteger('kepemimpinan')->nullable();
            $table->unsignedTinyInteger('prioritas')->nullable();
            $table->unsignedTinyInteger('adaptasi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('profil_pengguna', function (Blueprint $table) {
            $table->dropColumn([
                'pemecahan_masalah',
                'memahami_instruksi',
                'kreativitas',
                'penguasaan_teknologi',
                'komunikasi',
                'kepemimpinan',
                'prioritas',
                'adaptasi',
            ]);
        });
    }
};
