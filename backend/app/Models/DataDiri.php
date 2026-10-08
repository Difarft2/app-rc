<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataDiri extends Model
{
    use HasFactory;

    protected $table = 'data_diris';

    protected $fillable = [
        'user_id',
        'nama_guru',
        'no_hp',
        'alamat',
        'jenis_kelamin',
        'jenis_guru',
        'gaji_awal',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sesi()
    {
        return $this->hasMany(Sesi::class);
    }
}
