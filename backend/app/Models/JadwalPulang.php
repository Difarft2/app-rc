<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

class JadwalPulang extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pulangs';

    protected $fillable = [
        'token',
        'status_jadwal',
        'dimulai_pada',
        'sesi_pulang_id',
    ];

    protected function casts(): array
    {
        return [
            'dimulai_pada' => 'datetime',
        ];
    }

    public function sesiPulang(): BelongsTo
    {
        return $this->belongsTo(SesiPulang::class, 'sesi_pulang_id');
    }

    public function absensiPulangs(): HasMany
    {
        return $this->hasMany(AbsensiPulang::class, 'jadwal_pulang_id');
    }
}
