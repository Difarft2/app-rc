<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataDiriPendaftar;
use App\Models\DataDiriSiswa;
use App\Models\User;
use App\Models\RekapKategori;
use App\Models\RekapDataSiswa;

class DashboardController extends Controller
{
    public function kalkulasiUsers()
    {
        $totalSiswa = DataDiriSiswa::count();
        $totalPendaftar = DataDiriPendaftar::count();

        return response()->json([

            // USER
            'total_users' => User::count(),

            'admin_aktif' => User::where('role', 'admin')
                ->where('status_user', 'aktif')
                ->count(),

            'admin_non_aktif' => User::where('role', 'admin')
                ->where('status_user', 'tidak_aktif')
                ->count(),

            'guru_aktif' => User::where('role', 'guru')
                ->where('status_user', 'aktif')
                ->count(),

            'guru_non_aktif' => User::where('role', 'guru')
                ->where('status_user', 'tidak_aktif')
                ->count(),

            // DATA DIRI
            'total_siswa' => $totalSiswa,

            'total_pendaftar' => $totalPendaftar,

            'total_data_diri' => $totalSiswa + $totalPendaftar,

        ]);
    }

    public function rekapKategori()
    {
        $rekap = RekapKategori::query()
            ->orderBy('kategori')
            ->get([
                'id',
                'kategori',
                'jumlah',
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Data rekap kategori berhasil diambil.',
            'data' => $rekap,
        ]);
    }

    public function kalkulasiDataSiswa()
    {
        $pendaftar = RekapDataSiswa::where('jenis', 'pendaftar')
            ->whereNull('status_tahun_ajaran')
            ->value('jumlah') ?? 0;

        $siswaAktif = RekapDataSiswa::where('jenis', 'siswa')
            ->where('status_tahun_ajaran', 'aktif')
            ->value('jumlah') ?? 0;

        $siswaNonaktif = RekapDataSiswa::where('jenis', 'siswa')
            ->where('status_tahun_ajaran', 'nonaktif')
            ->value('jumlah') ?? 0;

        return response()->json([
            'pendaftar' => $pendaftar,

            'siswa' => [
                'aktif' => $siswaAktif,
                'nonaktif' => $siswaNonaktif,
                'total' => $siswaAktif + $siswaNonaktif,
            ],
        ]);
    }
}
