<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\DataDiri;
use App\Models\JadwalPulang;
use App\Models\AbsensiPulang;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class JadwalPulangGuruController extends Controller
{
    public function index()
    {
        $hariIni = ucfirst(Carbon::now()->locale('id')->dayName);
        $userId = Auth::id();

        $jadwal = JadwalPulang::with(['sesiPulang.dataDiri'])
            ->whereHas('sesiPulang.dataDiri', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->whereHas('sesiPulang', function ($query) use ($hariIni) {
                $query->where('hari', $hariIni);
            })
            ->whereDate('created_at', Carbon::today())
            ->get();

        return response()->json([
            'message' => $jadwal->isEmpty()
                ? 'Tidak ada jadwal pulang untuk hari ini.'
                : 'Jadwal pulang berhasil ditemukan.',
            'hari' => $hariIni,
            'data' => $jadwal,
        ]);
    }

    public function status($id)
    {
        $dataDiri = DataDiri::where('user_id', Auth::id())->first();

        if (!$dataDiri) {
            return response()->json([
                'message' => 'Data diri guru tidak ditemukan.',
            ], 404);
        }

        if ((int) $dataDiri->id !== (int) $id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke data ini.',
            ], 403);
        }

        $hariIni = ucfirst(Carbon::now()->locale('id')->dayName);

        $jadwalIds = JadwalPulang::whereHas('sesiPulang', function ($query) use ($hariIni, $dataDiri) {
            $query->where('hari', $hariIni)
                ->where('data_diri_id', $dataDiri->id);
        })->whereDate('created_at', Carbon::today())->pluck('id');

        $absen = AbsensiPulang::where('data_diri_id', $dataDiri->id)
            ->whereIn('jadwal_pulang_id', $jadwalIds)
            ->whereDate('created_at', Carbon::today())
            ->get([
                'id',
                'jadwal_pulang_id',
                'sesi_pulang_id',
                'data_diri_id',
                'waktu_absen',
                'status_absen',
                'posisi_gl',
                'posisi_gb',
                'lokasi_absen',
            ]);

        return response()->json([
            'message' => 'Status absensi pulang berhasil ditemukan.',
            'hari' => $hariIni,
            'data' => $absen,
        ]);
    }
}
