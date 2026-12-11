<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $primaryKey = 'id_tugas';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'id_kategori',
        'penanggung_jawab',
        'judul',
        'deskripsi',
        'deadline',
        'tingkat_kesulitan',
        'dampak',
        'skor_prioritas',
        'status',
    ];

    protected $casts = [
        'deadline' => 'date',
        'tingkat_kesulitan' => 'integer',
        'dampak' => 'integer',
        'skor_prioritas' => 'decimal:2',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(
            Kategori::class,
            'id_kategori',
            'id_kategori'
        );
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    public function pembagianTim(): HasMany
    {
        return $this->hasMany(
            TeamTugas::class,
            'id_tugas',
            'id_tugas'
        );
    }
}
