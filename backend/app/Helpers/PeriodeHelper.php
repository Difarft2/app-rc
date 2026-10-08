<?php

namespace App\Helpers;

use App\Models\Periode;

class PeriodeHelper
{
    public static function getOrCreateCurrentPeriode()
    {
        $today = now();

        // Cari berdasarkan bulan & tahun
        $periode = Periode::whereYear('tanggal_mulai', $today->year)
            ->whereMonth('tanggal_mulai', $today->month)
            ->first();

        if (!$periode) {
            $periode = Periode::create([
                'nama_periode'   => $today->translatedFormat('F Y'),
                'tanggal_mulai'  => $today->copy()->startOfMonth()->toDateString(),
                'tanggal_akhir'  => $today->copy()->endOfMonth()->toDateString(),
                'is_auto'        => true,
            ]);
        }

        return $periode;
    }
}
