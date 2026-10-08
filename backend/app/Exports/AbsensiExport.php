<?php

namespace App\Exports;

use App\Models\Absensi;
use App\Models\Periode;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;

class AbsensiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        $periodeIds = Periode::orderByDesc('tanggal_mulai')
            ->limit(2)
            ->pluck('id');

        return Absensi::with([
            'jadwal.sesi.dataDiri.user'
        ])
            ->whereIn('periode_id', $periodeIds)
            ->orderByDesc('waktu_absen')
            ->get()
            ->map(function ($absensi) {
                return [
                    $absensi->jadwal?->sesi?->dataDiri?->nama_guru
                    ?? $absensi->jadwal?->sesi?->dataDiri?->nama,

                    $absensi->jadwal?->sesi?->urutan_sesi,

                    // Jam Mulai -> HH:mm
                    Carbon::parse($absensi->jadwal?->sesi?->jam_mulai)->format('H:i'),

                    // Waktu Absen -> HH:mm:ss
                    Carbon::parse($absensi->waktu_absen)->format('H:i:s'),

                    $absensi->posisi_gl,
                    $absensi->posisi_gb,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nama Guru',
            'Urutan Sesi',
            'Jam Mulai',
            'Waktu Absen',
            'Posisi GL',
            'Posisi GB',
        ];
    }
}