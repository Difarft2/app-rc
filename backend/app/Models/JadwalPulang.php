<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JadwalPulang extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pulangs';

    protected $fillable = [
        'token',
        'status_jadwal',
        'sesi_pulang_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Jadwal pulang dimiliki oleh satu sesi pulang.
    public function sesiPulang(): BelongsTo
    {
        return $this->belongsTo(SesiPulang::class, 'sesi_pulang_id');
    }

    // Satu jadwal pulang memiliki banyak data absensi.
    public function absensiPulangs(): HasMany
    {
        return $this->hasMany(AbsensiPulang::class, 'jadwal_pulang_id');
    }
}
