<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataDiriPendaftar extends Model
{
    use HasFactory;

    protected $table = 'data_diri_pendaftar';

    protected $fillable = [

        'nama_unit',

        'nama_lengkap',

        'nama_panggilan',

        'alamat',

        'telepon',

        'kelas',

        'jenjang',

        'usia',

        'sekolah',

        'anak_ke',

        'nama_ayah',

        'pekerjaan_ayah',

        'nama_ibu',

        'pekerjaan_ibu',

        'kursus_yang_pernah_diikuti',

        'kesulitan_belajar_anak',

        'gaya_belajar_anak',

        'status'

    ];

    protected $casts = [
        'usia' => 'integer',
        'anak_ke' => 'integer',
        'jenjang' => 'array',
    ];
}
