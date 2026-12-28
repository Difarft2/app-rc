<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

class SesiPulang extends Model
{
    use HasFactory;

    protected $table = 'sesi_pulangs';

    protected $fillable = [
        'data_diri_id',
        'jam_mulai',
        'lama_sesi',
        'hari',
    ];

    protected function casts(): array
    {
        return [
            'lama_sesi' => 'integer',
        ];
    }

    public function jadwalPulangs(): HasMany
    {
        return $this->hasMany(JadwalPulang::class, 'sesi_pulang_id');
    }

    public function absensiPulangs(): HasMany
    {
        return $this->hasMany(AbsensiPulang::class, 'sesi_pulang_id');
    }

    public function dataDiri()
    {
        return $this->belongsTo(DataDiri::class, 'data_diri_id');
    }
}
