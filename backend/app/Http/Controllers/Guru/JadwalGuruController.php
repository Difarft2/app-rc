<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Jadwal;

class JadwalGuruController extends Controller
{
    // Menampilkan jadwal hari ini untuk guru yang sedang login
    public function index()
    {
        $hariIni = ucfirst(Carbon::now()->locale('id')->dayName);
        $userId = Auth::id();

        $jadwal = Jadwal::with(['sesi.dataDiri'])
            ->whereHas('sesi.dataDiri', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereHas('sesi', function ($query) use ($hariIni) {
                $query->where('hari', $hariIni);
            })
            ->whereDate('created_at', Carbon::today())
            ->get();

        if ($jadwal->isEmpty()) {
            return response()->json([
                'message' => 'Tidak ada jadwal untuk hari ini untuk akun Anda',
                'data' => [],
            ], 200);
        }

        return response()->json([
            'message' => 'Jadwal berhasil ditemukan',
            'data' => $jadwal,
        ]);
    }

    // Mendapatkan status absen guru berdasarkan ID
    // public function statusAbsen($id)
    // {
    //     $absen = Absensi::where('data_diri_id', $id)->get();

    //     if(!$absen){
    //         $absen->status_absen = 'belum_absen';
    //     }

    //     return response()->json([
    //         'message' => 'Absen berhasil ditemukan',
    //         'data' => $absen,
    //     ]);
    // }

    public function statusAbsen($id)
    {
        $absen = Absensi::where('data_diri_id', $id)
            ->whereDate('waktu_absen', Carbon::today())
            ->get();

        return response()->json([
            'message' => 'Absen berhasil ditemukan',
            'data' => $absen,
        ]);
    }
}