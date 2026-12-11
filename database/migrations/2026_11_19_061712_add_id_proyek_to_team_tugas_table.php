<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_tugas', function (Blueprint $table) {
            $table->integer('id_proyek')
                ->nullable()
                ->after('team_id');
        });
    }

    public function down(): void
    {
        Schema::table('team_tugas', function (Blueprint $table) {
            $table->dropColumn('id_proyek');
        });
    }
};
