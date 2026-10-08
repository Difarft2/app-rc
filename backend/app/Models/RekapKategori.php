<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekapKategori extends Model
{
    use HasFactory;

    protected $table = 'rekap_kategori';

    protected $fillable = [
        'kategori',
        'jumlah',
    ];

    protected $casts = [
        'jumlah' => 'integer',
    ];
}
