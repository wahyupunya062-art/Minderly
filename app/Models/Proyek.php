<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Proyek extends Model
{
    protected $table = 'proyek';

    protected $primaryKey = 'id_proyek';

    public $timestamps = false;

    protected $fillable = [
        'nama_proyek',
        'deskripsi',
        'id_pembuat',
    ];

    // Relasi dengan pengguna pembuat proyek
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pembuat',
            'id_pengguna'
        );
    }

    // Relasi proyek dengan tim
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(
            Team::class,
            'project_teams',
            'id_proyek',
            'team_id',
            'id_proyek',
            'id'
        );
    }

    // Relasi proyek dengan tugas
    public function tugas(): BelongsToMany
    {
        return $this->belongsToMany(
            Tugas::class,
            'tugas_tim',
            'id_proyek',
            'id_tugas',
            'id_proyek',
            'id_tugas'
        );
    }
        public function teamTugas()
    {
        return $this->hasMany(
            TeamTugas::class,
            'id_proyek',
            'id_proyek'
        );
    }
}
