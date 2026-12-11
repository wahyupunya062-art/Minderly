<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_tugas', function (Blueprint $table) {
            $table->id();

            // Relasi ke tim
            $table->foreignId('team_id')
                ->constrained('teams')
                ->cascadeOnDelete();

            // Relasi ke tugas
            $table->integer('id_tugas');

            // Anggota yang direkomendasikan
            $table->integer('id_pengguna');

            // Hasil perhitungan Weighted Scoring
            $table->decimal('skor_kecocokan', 5, 2)
                ->default(0);

            // Status pembagian tugas
            $table->string('status_rekomendasi', 30)
                ->default('direkomendasikan');

            $table->timestamps();

            $table->unique(
                ['team_id', 'id_tugas'],
                'team_tugas_unique'
            );

            $table->index('id_tugas');
            $table->index('id_pengguna');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_tugas');
    }
};
