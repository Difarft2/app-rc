<?php

namespace App\Http\Controllers\Guru;

use Carbon\Carbon;
use App\Models\JadwalPulang;
use App\Models\AbsensiPulang;
use App\Models\DataDiri;
use App\Models\SettingApps;
use App\Helpers\PeriodeHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AbsensPulangController extends Controller
{
    public function absen(Request $request)
    {
        $validated = $request->validate([
            'jadwal_pulang_id' => 'required|integer|exists:jadwal_pulangs,id',
            'token' => 'required|string',
            'posisi_gl' => 'required|numeric|between:-90,90',
            'posisi_gb' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric',
            'address' => 'nullable|string',
        ]);

        $user = Auth::user();

        $dataDiri = DataDiri::where('user_id', $user->id)->firstOrFail();

        $jadwal = JadwalPulang::with('sesiPulang')
            ->findOrFail($validated['jadwal_pulang_id']);

        $setting = SettingApps::firstOrFail();

        $today = Carbon::today();
        $now = Carbon::now();

        // Validasi token
        if (!hash_equals($jadwal->token, $validated['token'])) {
            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid.',
            ], 403);
        }

        // Validasi sesi
        if (!$jadwal->sesiPulang) {
            return response()->json([
                'success' => false,
                'message' => 'Data sesi pulang tidak ditemukan.',
            ], 400);
        }

        $sesi = $jadwal->sesiPulang;

        if ($sesi->data_diri_id != $dataDiri->id) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal ini bukan milik Anda.',
            ], 403);
        }

        // Validasi status jadwal
        if ($jadwal->status_jadwal !== 'dimulai') {
            return response()->json([
                'success' => false,
                'message' => $jadwal->status_jadwal === 'selesai'
                    ? 'Jadwal absensi pulang sudah selesai.'
                    : 'Absensi pulang belum dimulai oleh admin.',
            ], 403);
        }

        // Validasi hari
        $daftarHari = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        $hariIni = $daftarHari[$today->format('l')];

        if (strtolower($sesi->hari) !== strtolower($hariIni)) {
            return response()->json([
                'success' => false,
                'message' => 'Jadwal pulang ini bukan untuk hari ini.',
            ], 403);
        }

        // Validasi waktu absensi
        $jamMulai = Carbon::parse(
            $today->format('Y-m-d') . ' ' . $sesi->jam_mulai
        );

        $batasAkhir = $jamMulai->copy()->addHours(2);

        if ($now->lt($jamMulai)) {
            return response()->json([
                'success' => false,
                'message' => 'Waktu absensi pulang belum dibuka.',
                'jam_mulai' => $jamMulai->format('H:i'),
            ], 403);
        }

        if ($now->gt($batasAkhir)) {
            return response()->json([
                'success' => false,
                'message' => 'Waktu absensi pulang sudah berakhir.',
                'batas_absen' => $batasAkhir->format('H:i'),
            ], 403);
        }

        // Cek sudah absen
        $cekAbsen = AbsensiPulang::where('jadwal_pulang_id', $jadwal->id)
            ->where('data_diri_id', $dataDiri->id)
            ->exists();

        if ($cekAbsen) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absensi pulang.',
            ], 400);
        }

        // Validasi GPS
        $distance1 = $this->haversineDistance(
            $setting->latitude,
            $setting->longitude,
            $validated['posisi_gl'],
            $validated['posisi_gb']
        );

        $distance2 = null;

        if (
            $setting->latitude_2 !== null &&
            $setting->longitude_2 !== null
        ) {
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

        if (
            !$insideRadius &&
            $distance2 !== null &&
            $distance2 <= $setting->radius_absen
        ) {
            $insideRadius = true;
            $usedLocation = 'lokasi_2';
            $distanceUsed = $distance2;
        }

        if (!$insideRadius) {
            return response()->json([
                'success' => false,
                'message' => 'Anda berada di luar radius lokasi absensi.',
                'jarak_lokasi_1' => round($distance1, 2),
                'jarak_lokasi_2' => $distance2 !== null
                    ? round($distance2, 2)
                    : null,
                'radius' => $setting->radius_absen,
            ], 403);
        }

        // Periode
        $periode = PeriodeHelper::getOrCreateCurrentPeriode();

        // Simpan absensi
        try {
            $absensi = DB::transaction(function () use (
                $jadwal,
                $sesi,
                $dataDiri,
                $periode,
                $validated,
                $now
            ) {
                return AbsensiPulang::create([
                    'jadwal_pulang_id' => $jadwal->id,
                    'sesi_pulang_id' => $sesi->id,
                    'data_diri_id' => $dataDiri->id,
                    'periode_id' => $periode->id,
                    'waktu_absen' => $now,
                    'status_absen' => 'absen',
                    'posisi_gl' => $validated['posisi_gl'],
                    'posisi_gb' => $validated['posisi_gb'],
                    'lokasi_absen' => $validated['address'] ?? null,
                ]);
            });
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah melakukan absensi pulang.',
                ], 409);
            }

            throw $e;
        }

        return response()->json([
            'success' => true,
            'message' => 'Absensi pulang berhasil.',
            'data' => [
                'id' => $absensi->id,
                'waktu_absen' => $absensi->waktu_absen,
                'status_absen' => $absensi->status_absen,
                'lokasi' => $usedLocation,
                'jarak' => round($distanceUsed, 2),
                'batas_absen' => $batasAkhir->format('H:i'),
            ],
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