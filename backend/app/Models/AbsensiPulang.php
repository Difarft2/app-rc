<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbsensiPulang extends Model
{
    use HasFactory;

    protected $table = 'absensi_pulangs';

    protected $fillable = [
        'jadwal_pulang_id',
        'sesi_pulang_id',
        'data_diri_id',
        'periode_id',
        'waktu_absen',
        'status_absen',
        'posisi_gl',
        'posisi_gb',
        'lokasi_absen',
    ];

    protected function casts(): array
    {
        return [
            'waktu_absen' => 'datetime',
            'posisi_gl' => 'decimal:7',
            'posisi_gb' => 'decimal:7',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Absensi pulang dimiliki oleh satu jadwal pulang.
    public function jadwalPulang(): BelongsTo
    {
        return $this->belongsTo(JadwalPulang::class, 'jadwal_pulang_id');
    }

    // Absensi pulang dimiliki oleh satu sesi pulang.
    public function sesiPulang(): BelongsTo
    {
        return $this->belongsTo(SesiPulang::class, 'sesi_pulang_id');
    }

    // Absensi pulang dimiliki oleh satu data diri (guru).
    public function dataDiri(): BelongsTo
    {
        return $this->belongsTo(DataDiri::class, 'data_diri_id');
    }

    // Absensi pulang dimiliki oleh satu periode.
    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }
}
