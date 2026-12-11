<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamTugas extends Model
{
    protected $table = 'team_tugas';

    protected $primaryKey = 'id';

    protected $fillable = [
        'team_id',
        'id_proyek',
        'id_tugas',
        'id_pengguna',
        'skor_kecocokan',
        'status_rekomendasi',
    ];

    protected $casts = [
        'skor_kecocokan' => 'decimal:2',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(
            Team::class,
            'team_id',
            'id'
        );
    }

    public function proyek(): BelongsTo
    {
        return $this->belongsTo(
            Proyek::class,
            'id_proyek',
            'id_proyek'
        );
    }

    public function tugas(): BelongsTo
    {
        return $this->belongsTo(
            Tugas::class,
            'id_tugas',
            'id_tugas'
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
}
