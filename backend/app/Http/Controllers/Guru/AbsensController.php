<?php

namespace App\Http\Controllers\Guru;

use Carbon\Carbon;
use App\Models\Jadwal;
use App\Models\Absensi;
use App\Models\DataDiri;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\SettingApps;
use App\Helpers\PeriodeHelper;

class AbsensController extends Controller
{
    public function absen(Request $request)
    {
        $validated = $request->validate([
            'jadwal_id' => 'required|integer|exists:jadwals,id',
            'token' => 'required|string',
            'posisi_gl' => 'required|numeric|between:-90,90',
            'posisi_gb' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric',
            'address' => 'nullable|string'
        ]);

        $user = Auth::user();

        $jadwal = Jadwal::findOrFail($validated['jadwal_id']);
        $dataDiri = DataDiri::where('user_id', $user->id)->firstOrFail();
        $setting = SettingApps::firstOrFail();

        $today = Carbon::today();
        $now = Carbon::now()->startOfMinute();


        // ==============================
        // VALIDASI TOKEN
        // ==============================

        if ($validated['token'] !== $jadwal->token) {
            return response()->json(['success' => false, 'message' => 'Token tidak valid'], 403);
        }

        if ($jadwal->token_expired_at && now()->gt($jadwal->token_expired_at)) {
            return response()->json(['success' => false, 'message' => 'Token kadaluarsa'], 403);
        }

        // ==============================
        // VALIDASI GPS
        // ==============================

        // if ($validated['accuracy'] && $validated['accuracy'] > 50) {
        //     return response()->json(['success' => false, 'message' => 'Akurasi GPS rendah'], 400);
        // }

        // ==============================
        // CEK LOKASI
        // ==============================

        $distance1 = $this->haversineDistance(
            $setting->latitude,
            $setting->longitude,
            $validated['posisi_gl'],
            $validated['posisi_gb']
        );

        $distance2 = null;

        if ($setting->latitude_2 && $setting->longitude_2) {
            $distance2 = $this->haversineDistance(
                $setting->latitude_2,
                $setting->longitude_2,
                $validated['posisi_gl'],
                $validated['posisi_gb']
            );
        }

        $insideRadius = false;
        $usedLocation = null;
        $distanceUsed = null;

        if ($distance1 <= $setting->radius_absen) {
            $insideRadius = true;
            $usedLocation = 'lokasi_1';
            $distanceUsed = $distance1;
        }

        if (!$insideRadius && $distance2 !== null && $distance2 <= $setting->radius_absen) {
            $insideRadius = true;
            $usedLocation = 'lokasi_2';
            $distanceUsed = $distance2;
        }

        // if (!$insideRadius) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Di luar radius',
        //     ], 403);
        // }

        if (!$insideRadius) {

            // bypass sementara
            $insideRadius = true;
            $usedLocation = 'bypass';
            $distanceUsed = $distance1;
        }

        // ==============================
        // CEK SUDAH ABSEN
        // ==============================

        $cekAbsen = Absensi::where('jadwal_id', $validated['jadwal_id'])
            ->where('data_diri_id', $dataDiri->id)
            ->whereDate('waktu_absen', $today)
            ->first();

        if ($cekAbsen) {
            return response()->json([
                'success' => false,
                'message' => 'Sudah absen'
            ], 400);
        }

        // $periode = PeriodeHelper::getOrCreateCurrentPeriode();

        // ==============================
        // HITUNG STATUS ABSEN
        // ==============================

        // Pastikan relasi sesi tersedia]
        $jadwal->loadMissing('sesi');

        if (!$jadwal->sesi) {
            return response()->json([
                'success' => false,
                'message' => 'Data sesi tidak ditemukan.'
            ], 400);
        }

        // Jam mulai sesuai sesi hari ini
        $jamMulai = Carbon::parse(
            $today->format('Y-m-d') . ' ' . $jadwal->sesi->jam_mulai
        )->startOfMinute();

        // Ambil toleransi dari setting (menit)
        $toleransi = (int) ($setting->toleransi_terlambat ?? 0);

        // Batas masih dianggap tepat waktu
        $batas = $jamMulai->copy()->addMinutes($toleransi);

        // Default
        $statusAbsen = 'tepat_waktu';
        $keterlambatan = 0;

        // Jika melewati batas toleransi
        if ($now->gt($batas)) {
            $statusAbsen = 'terlambat';
            $keterlambatan = $batas->diffInMinutes($now);
        }

        // ==============================
        // PERIODE
        // ==============================

        $periode = PeriodeHelper::getOrCreateCurrentPeriode();

        // ==============================
        // SIMPAN ABSENSI
        // ==============================

        Absensi::create([
            'jadwal_id' => $jadwal->id,
            'sesi_id' => $jadwal->sesi_id,
            'data_diri_id' => $dataDiri->id,
            'periode_id' => $periode->id,
            'waktu_absen' => $now,
            'status_absen' => $statusAbsen,
            'keterlambatan' => $keterlambatan,
            'posisi_gl' => $validated['posisi_gl'],
            'posisi_gb' => $validated['posisi_gb'],
            'lokasi_absen' => $validated['address']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Absen berhasil',
            'status' => $statusAbsen,
            'keterlambatan' => $keterlambatan,
            'toleransi' => $toleransi,
            'lokasi' => $usedLocation,
            'jarak' => round($distanceUsed, 2),
        ]);
    }

    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000;

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(
            pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) *
            pow(sin($lonDelta / 2), 2)
        ));

        return $earthRadius * $angle;
    }
}
