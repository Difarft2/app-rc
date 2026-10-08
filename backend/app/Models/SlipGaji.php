<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlipGaji extends Model
{
    protected $fillable = [
        'data_diri_id',
        'bulan',
        'tahun',
        'status',

        'uang_makan',
        'uang_makan_malam',
        'uang_transport_tunjangan',

        'pembuatan_soal_kelas_6_jumlah',
        'pembuatan_soal_kelas_6_nominal',
        'pembuatan_soal_kelas_6_total',

        'pembuatan_soal_kelas_1_5_jumlah',
        'pembuatan_soal_kelas_1_5_nominal',
        'pembuatan_soal_kelas_1_5_total',

        'tambahan_anak_jumlah',
        'tambahan_anak_nominal',
        'tambahan_anak_total',

        'tunjangan_lain',
        'honor_rapat',
        'total_gaji_tunjangan',

        'gaji_pokok_jumlah',
        'gaji_pokok_nominal',
        'gaji_pokok_total',

        'gaji_pokok_malam',
        'gaji_mengaji',

        'ganti_guru_jumlah',
        'ganti_guru_nominal',
        'ganti_guru_total',

        'total_gaji_pokok',

        'pendapatan_lain_1_nominal',
        'pendapatan_lain_1_keterangan',
        'pendapatan_lain_2_nominal',
        'pendapatan_lain_2_keterangan',
        'pendapatan_lain_3_nominal',
        'pendapatan_lain_3_keterangan',
        'pendapatan_lain_4_nominal',
        'pendapatan_lain_4_keterangan',
        'total_pendapatan_lain',

        'izin_jumlah',
        'izin_nominal',
        'izin_total',

        'mengaji_umi_jumlah',
        'mengaji_umi_nominal',
        'mengaji_umi_total',

        'taawun_nominal',
        'taawun_keterangan',

        'transport_tunjangan_izin',

        'potongan_lain_nominal',
        'potongan_lain_keterangan',

        'total_potongan',

        'gaji_bersih',
    ];

    protected $casts = [
        'tanggal_cetak' => 'date',
    ];

    public function dataDiri(): BelongsTo
    {
        return $this->belongsTo(DataDiri::class);
    }
}
