<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    protected $table = 'tahun_ajarans';

    protected $fillable = [
        'tahun',
        'aktif'
    ];

    protected $casts = [
        'aktif' => 'boolean'
    ];

    public function siswa()
    {
        return $this->hasMany(
            DataDiriSiswa::class,
            'tahun_ajaran_id'
        );
    }
}