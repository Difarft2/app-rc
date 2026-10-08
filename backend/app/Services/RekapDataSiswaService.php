<?php

namespace App\Services;

use App\Models\DataDiriPendaftar;
use App\Models\DataDiriSiswa;
use App\Models\RekapDataSiswa;
use Illuminate\Support\Facades\DB;

class RekapDataSiswaService
{
    /**
     * Menghitung ulang seluruh rekap jumlah data.
     *
     * Rekap yang dibuat:
     *
     * Pendaftar:
     * - seluruh data pendaftar
     *
     * Siswa:
     * - tahun ajaran aktif
     * - tahun ajaran nonaktif
     */
    public function generate(): void
    {
        DB::transaction(function () {

            /**
             * ==========================================
             * REKAP DATA PENDAFTAR
             * ==========================================
             */
            $totalPendaftar = DataDiriPendaftar::count();

            RekapDataSiswa::updateOrCreate(
                [
                    'jenis' => 'pendaftar',
                    'status_tahun_ajaran' => null,
                ],
                [
                    'jumlah' => $totalPendaftar,
                ]
            );

            /**
             * ==========================================
             * REKAP DATA SISWA - TAHUN AJARAN AKTIF
             * ==========================================
             */
            $totalSiswaAktif = DataDiriSiswa::whereHas(
                'tahunAjaran',
                function ($query) {
                    $query->where('aktif', true);
                }
            )->count();

            RekapDataSiswa::updateOrCreate(
                [
                    'jenis' => 'siswa',
                    'status_tahun_ajaran' => 'aktif',
                ],
                [
                    'jumlah' => $totalSiswaAktif,
                ]
            );

            /**
             * ==========================================
             * REKAP DATA SISWA - TAHUN AJARAN NONAKTIF
             * ==========================================
             */
            $totalSiswaNonaktif = DataDiriSiswa::whereHas(
                'tahunAjaran',
                function ($query) {
                    $query->where('aktif', false);
                }
            )->count();

            RekapDataSiswa::updateOrCreate(
                [
                    'jenis' => 'siswa',
                    'status_tahun_ajaran' => 'nonaktif',
                ],
                [
                    'jumlah' => $totalSiswaNonaktif,
                ]
            );
        });
    }
}