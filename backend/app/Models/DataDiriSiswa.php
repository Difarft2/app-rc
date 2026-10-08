<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataDiriSiswa extends Model
{
    use HasFactory;

    protected $table = 'data_diri_siswa';

    protected $fillable = [

        'nama_unit',

        'nama_lengkap',

        'nama_panggilan',

        'alamat',

        'telepon',

        'kelas',

        'jenjang',

        'tahun_ajaran_id',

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

    public function tahunAjaran()
    {
        return $this->belongsTo(
            TahunAjaran::class
        );
    }
}