<?php

namespace App\Http\Controllers\Admin\Absensi;


use Carbon\Carbon;
use App\Models\Absensi;
use App\Models\Sesi;
use App\Models\Jadwal;
use App\Http\Controllers\Controller;

class JadwalController extends Controller
{
    // Menampilkan jadwal hari ini beserta data diri guru
    public function index()
    {
        // $hariIni = ucfirst(Carbon::now()->locale('id')->dayName);

        // $sesi = Sesi::where('hari', $hariIni)->get();

        // if ($sesi->isEmpty()) {
        //     return response()->json([
        //         'message' => 'Tidak ada jadwal untuk hari ini',
        //     ], 404);
        // }

        $jadwal = Jadwal::with([
            'sesi.dataDiri'
        ])
            ->whereDate('created_at', Carbon::today())
            ->get();

        return response()->json([
            'message' => 'Jadwal berhasil ditemukan',
            'data' => $jadwal,
        ]);
    }

    // Membuat jadwal untuk hari ini berdasarkan sesi yang ada
    public function buatJadwalHariIni()
    {
        $hariIni = ucfirst(Carbon::now()->locale('id')->dayName);

        $sesi = Sesi::where('hari', $hariIni)->get();

        if ($sesi->isEmpty()) {
            return response()->json([
                'message' => 'Tidak ada jadwal untuk hari ini',
            ], 404);
        }

        $created = 0;
        foreach ($sesi as $s) {
            // Cek apakah sesi ini sudah punya jadwal
            $jadwal = Jadwal::where('sesi_id', $s->id)
                ->whereDate('created_at', Carbon::today())
                ->first();

            if (!$jadwal) {
                Jadwal::create([
                    'sesi_id' => $s->id,
                    'token' => bin2hex(random_bytes(16)),
                    'status_jadwal' => 'belum_mulai',
                ]);
                $created++;
            }
        }

        return response()->json([
            'message' => "$created jadwal baru berhasil dibuat. Jadwal lama tetap dipertahankan.",
        ]);
    }

    // Menghapus semua jadwal yang ada
    public function hapusJadwal()
    {
        $hariIni = Carbon::now()->locale('id')->dayName;

        $hariIni = ucfirst($hariIni);

        // $sesi = Sesi::where('hari', $hariIni)->get();

        // if ($sesi->isEmpty()) {
        //     return response()->json([
        //         'message' => 'Tidak ada jadwal untuk hari ini',
        //     ], 404);
        // }

        $jadwalIdsHariIni = Jadwal::whereDate('created_at', Carbon::today())
            ->pluck('id');

        $memilikiAbsensi = Absensi::whereIn('jadwal_id', $jadwalIdsHariIni)
            ->exists();

        if ($memilikiAbsensi) {
            return response()->json([
                'message' => 'Jadwal hari ini tidak dapat dihapus karena sudah memiliki riwayat absensi.',
            ], 422);
        }

        $jumlahDihapus = $jadwalHariIni->delete();

        return response()->json([
            'message' => 'Jadwal hari ini berhasil dihapus.',
            'jumlah_dihapus' => $jumlahDihapus,
        ]);
    }

    public function editStatusJadwal($id, $status)
    {
        $statusValid = [
            'belum_mulai',
            'dimulai',
            'libur',
            'selesai',
        ];

        if (!in_array($status, $statusValid)) {
            return response()->json([
                'message' => 'Status jadwal tidak valid',
            ], 422);
        }

        $jadwal = Jadwal::find($id);

        if (!$jadwal) {
            return response()->json([
                'message' => 'Jadwal tidak ditemukan',
            ], 404);
        }

        $jadwal->status_jadwal = $status;
        $jadwal->save();

        return response()->json([
            'message' => 'Status jadwal berhasil diubah',
            'data' => $jadwal,
        ]);
    }
}
