<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sesi extends Model
{
    use HasFactory;

    protected $fillable = [
        'data_diri_id',
        'jam_mulai',
        'lama_sesi',
        'urutan_sesi',
        'hari',
    ];

    public function dataDiri()
    {
        return $this->belongsTo(DataDiri::class);
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'sesi_id');
    }
}
