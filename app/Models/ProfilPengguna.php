<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPengguna extends Model
{
    protected $table = 'profil_pengguna';

    protected $primaryKey = 'id_profil';

    /*
    |--------------------------------------------------------------------------
    | Kolom yang boleh disimpan
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'id_pengguna',

        // Kemampuan kognitif
        'riset',
        'menulis',
        'desain',
        'presentasi',
        'analisis',
        'pemecahan_masalah',
        'memahami_instruksi',

        // Kemampuan pelaksanaan
        'kreativitas',
        'penguasaan_teknologi',
        'ketelitian',

        // Kemampuan sosial
        'komunikasi',
        'kolaborasi',
        'kepemimpinan',

        // Manajemen dan tanggung jawab
        'perencanaan',
        'disiplin_deadline',
        'mandiri',
        'prioritas',

        // Adaptasi dan kapasitas
        'adaptasi',
        'waktu_tersedia',
        'beban_kerja',
        'kualitas_pekerjaan',
    ];

    /*
    |--------------------------------------------------------------------------
    | Konversi tipe data
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'riset' => 'integer',
        'menulis' => 'integer',
        'desain' => 'integer',
        'presentasi' => 'integer',
        'analisis' => 'integer',
        'pemecahan_masalah' => 'integer',
        'memahami_instruksi' => 'integer',

        'kreativitas' => 'integer',
        'penguasaan_teknologi' => 'integer',
        'ketelitian' => 'integer',

        'komunikasi' => 'integer',
        'kolaborasi' => 'integer',
        'kepemimpinan' => 'integer',

        'perencanaan' => 'integer',
        'disiplin_deadline' => 'integer',
        'mandiri' => 'integer',
        'prioritas' => 'integer',

        'adaptasi' => 'integer',
        'waktu_tersedia' => 'integer',
        'beban_kerja' => 'integer',
        'kualitas_pekerjaan' => 'integer',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relasi dengan pengguna
    |--------------------------------------------------------------------------
    */

    public function pengguna()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}
