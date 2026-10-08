<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapDataSiswa extends Model
{
    use HasFactory;

    protected $table = 'rekap_data_siswa';

    protected $fillable = [
        'jenis',
        'status_tahun_ajaran',
        'jumlah',
    ];

    protected $casts = [
        'jumlah' => 'integer',
    ];
}
