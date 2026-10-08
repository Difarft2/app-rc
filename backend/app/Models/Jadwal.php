<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jadwal extends Model
{
    use HasFactory;

    protected $table = 'jadwals';
    protected $fillable = [
        'token',
        'status_jadwal',
        'sesi_id',
    ];

    /**
     * Relasi ke model Sesi
     * Setiap Jadwal milik satu Sesi
     */
    public function sesi()
    {
        return $this->belongsTo(Sesi::class, 'sesi_id');
    }
}