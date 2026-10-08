<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    protected $table = 'absensis';

    protected $fillable = [
        'jadwal_id',
        'sesi_id',
        'data_diri_id',
        'periode_id',
        'waktu_absen',
        'status_absen',
        'keterlambatan',
        'posisi_gl',
        'posisi_gb',
        'lokasi_absen',
    ];

    // Relasi ke jadwal
    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class);
    }

    // Relasi ke data diri
    public function dataDiri()
    {
        return $this->belongsTo(DataDiri::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function sesi()
    {
        return $this->belongsTo(Sesi::class);
    }
}
