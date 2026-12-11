<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Team extends Model
{
    protected $table = 'teams';

    protected $fillable = [
        'name',
        'description',
        'owner_id',
        'invite_token',
    ];

    // Relasi Team dengan Proyek
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(
            Proyek::class,
            'project_teams',
            'team_id',
            'id_proyek',
            'id',
            'id_proyek'
        )->withTimestamps();
    }

    // Relasi Team dengan Anggota
    public function members(): HasMany
    {
        return $this->hasMany(
            TeamMember::class,
            'team_id'
        );
    }

    // Relasi Team dengan Owner
    public function owner(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'owner_id',
            'id_pengguna'
        );
    }

    // Relasi Team dengan Tugas
    public function tugasTim(): HasMany
    {
        return $this->hasMany(
            TeamTugas::class,
            'team_id',
            'id'
        );
    }
}
