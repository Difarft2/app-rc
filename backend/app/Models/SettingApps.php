<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SettingApps extends Model
{
    protected $table = 'setting_apps';
    protected $fillable = [
        'nama_setting',
        'jam_masuk',
        'toleransi_awal',
        'toleransi_terlambat',
        'radius_absen',
        'latitude',
        'longitude',
        'latitude_2',
        'longitude_2',
    ];
}
