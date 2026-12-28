<?php

namespace App\Http\Controllers\Admin\Absensi;

use App\Helpers\PeriodeHelper;
use App\Http\Controllers\Controller;
use App\Models\AbsensiPulang;
use App\Models\JadwalPulang;
use App\Models\SesiPulang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class JadwalPulangController extends Controller
{

    // MENAMPILKAN SEMUA JADWAL PULANG   // ========================================

    public function index()
    {
        $jadwal = JadwalPulang::with([
            'sesiPulang.dataDiri',
        ])
            ->whereDate('created_at', now()->toDateString())
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Data jadwal pulang berhasil diambil.',
            'data' => $jadwal,
        ]);
    }

    // DETAIL JADWAL PULANG

    public function show($id)
    {
        $jadwal = JadwalPulang::with([
            'sesiPulang.dataDiri',
        ])->findOrFail($id);

        return response()->json([
            'message' => 'Detail jadwal pulang berhasil diambil.',
            'data' => $jadwal,
        ]);
    }

    // MEMBUAT JADWAL SECARA MANUAL

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sesi_pulang_id' => [
                'required',
                'integer',
                'exists:sesi_pulangs,id',
            ],
        ]);

        $jadwalHariIniSudahAda = JadwalPulang::where('sesi_pulang_id', $validated['sesi_pulang_id'])
            ->whereDate('created_at', now()->toDateString())
            ->exists();

        if ($jadwalHariIniSudahAda) {
            return response()->json([
                'message' => 'Jadwal untuk sesi ini sudah dibuat hari ini.',
            ], 409);
        }

        $jadwal = JadwalPulang::create([
            'token' => Str::random(64),
            'status_jadwal' => 'belum_mulai',
            'sesi_pulang_id' => $validated['sesi_pulang_id'],
        ]);

        return response()->json([
            'message' => 'Jadwal pulang berhasil dibuat.',
            'data' => $jadwal->load('sesiPulang.dataDiri'),
        ], 201);
    }

    // MEMBUAT JADWAL PULANG HARI INI

    public function buatJadwalHariIni()
    {
        // Konversi nomor hari menjadi bahasa Indonesia.
        $hariIndonesia = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];

        $tanggalHariIni = now()->toDateString();

        $hariIni = $hariIndonesia[now()->dayOfWeekIso];

        // Ambil sesi pulang berdasarkan hari sekarang.
        $sesiHariIni = SesiPulang::where('hari', $hariIni)->get();

        if ($sesiHariIni->isEmpty()) {
            return response()->json([
                'message' => "Tidak ada sesi pulang untuk hari {$hariIni}.",
            ], 404);
        }

        // Ambil sesi yang jadwalnya sudah dibuat hari ini.
        $sesiSudahDibuat = JadwalPulang::whereDate(
            'created_at',
            $tanggalHariIni
        )
            ->pluck('sesi_pulang_id')
            ->toArray();

        // Hindari membuat jadwal yang sama dua kali.
        $sesiBelumDibuat = $sesiHariIni->whereNotIn(
            'id',
            $sesiSudahDibuat
        );

        if ($sesiBelumDibuat->isEmpty()) {
            return response()->json([
                'message' => "Semua jadwal pulang hari {$hariIni} sudah dibuat.",
                'jumlah_dibuat' => 0,
            ]);
        }

        DB::transaction(function () use ($sesiBelumDibuat) {
            foreach ($sesiBelumDibuat as $sesi) {
                JadwalPulang::create([
                    'token' => Str::random(64),
                    'status_jadwal' => 'belum_mulai',
                    'sesi_pulang_id' => $sesi->id,
                ]);
            }
        });

        return response()->json([
            'message' => "Jadwal pulang hari {$hariIni} berhasil dibuat.",
            'jumlah_dibuat' => $sesiBelumDibuat->count(),
        ]);
    }

    // MENGHAPUS SEMUA JADWAL PULANG

    public function hapusJadwal()
    {
        // Periksa hanya jadwal hari ini yang belum dimulai. Riwayat
        // dari hari sebelumnya tidak boleh menghalangi pengelolaan hari ini.
        $memilikiAbsensi = JadwalPulang::whereDate('created_at', now()->toDateString())
            ->where('status_jadwal', 'belum_mulai')
            ->whereHas('absensiPulangs')
            ->exists();

        if ($memilikiAbsensi) {
            return response()->json([
                'message' => 'Jadwal tidak dapat dihapus karena sudah memiliki data absensi pulang.',
            ], 422);
        }

        $jadwalHariIni = JadwalPulang::whereDate('created_at', now()->toDateString())
            ->where('status_jadwal', 'belum_mulai');

        $jumlahDihapus = $jadwalHariIni->delete();

        return response()->json([
            'message' => 'Jadwal pulang hari ini yang belum dimulai berhasil dihapus. Riwayat hari sebelumnya tetap dipertahankan.',
            'jumlah_dihapus' => $jumlahDihapus,
        ]);
    }

    // UPDATE JADWAL

    public function update(Request $request, $id)
    {
        $jadwal = JadwalPulang::findOrFail($id);

        $validated = $request->validate([
            'sesi_pulang_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:sesi_pulangs,id',
            ],
        ]);

        if (
            isset($validated['sesi_pulang_id']) &&
            (int) $validated['sesi_pulang_id'] !== (int) $jadwal->sesi_pulang_id &&
            ($jadwal->status_jadwal !== 'belum_mulai' || $jadwal->absensiPulangs()->exists())
        ) {
            return response()->json([
                'message' => 'Sesi jadwal tidak dapat diubah setelah jadwal dimulai atau memiliki riwayat absensi.',
            ], 422);
        }

        $jadwal->update($validated);

        return response()->json([
            'message' => 'Jadwal pulang berhasil diperbarui.',
            'data' => $jadwal->fresh()->load('sesiPulang.dataDiri'),
        ]);
    }

    // EDIT STATUS JADWAL

    public function editStatusJadwal($id, $status)
    {
        $jadwal = JadwalPulang::with('sesiPulang')->findOrFail($id);

        validator(
            ['status' => $status],
            [
                'status' => [
                    'required',
                    Rule::in([
                        'belum_mulai',
                        'dimulai',
                        'selesai',
                    ]),
                ],
            ]
        )->validate();

        if (
            $jadwal->status_jadwal === 'selesai' &&
            $status !== 'selesai'
        ) {
            return response()->json([
                'message' => 'Jadwal yang sudah selesai tidak dapat dibuka kembali.',
            ], 422);
        }

        if (
            $jadwal->status_jadwal === 'dimulai' &&
            $status === 'belum_mulai'
        ) {
            return response()->json([
                'message' => 'Jadwal yang sudah dimulai tidak dapat dikembalikan ke status belum dimulai.',
            ], 422);
        }

        DB::transaction(function () use ($jadwal, $status) {
            $changes = ['status_jadwal' => $status];

            if ($status === 'dimulai' && $jadwal->status_jadwal !== 'dimulai') {
                $changes['dimulai_pada'] = now();
            }

            $jadwal->update($changes);

            if ($status !== 'selesai' || !$jadwal->sesiPulang) {
                return;
            }

            $periode = PeriodeHelper::getOrCreateCurrentPeriode();

            // Catat ketidakhadiran saat admin menutup jadwal. Unique key
            // jadwal + guru membuat proses ini aman dipanggil berulang.
            AbsensiPulang::firstOrCreate(
                [
                    'jadwal_pulang_id' => $jadwal->id,
                    'data_diri_id' => $jadwal->sesiPulang->data_diri_id,
                ],
                [
                    'sesi_pulang_id' => $jadwal->sesi_pulang_id,
                    'periode_id' => $periode->id,
                    'waktu_absen' => null,
                    'status_absen' => 'tidak_absen',
                ]
            );
        });

        return response()->json([
            'message' => $status === 'selesai'
                ? 'Jadwal pulang selesai dan status absensi yang belum tercatat telah ditandai tidak absen.'
                : 'Status jadwal pulang berhasil diperbarui.',
            'data' => $jadwal->fresh()->load('sesiPulang.dataDiri', 'absensiPulangs'),
        ]);
    }

    // HAPUS SATU JADWAL

    public function destroy($id)
    {
        $jadwal = JadwalPulang::findOrFail($id);

        if ($jadwal->absensiPulangs()->exists()) {
            return response()->json([
                'message' => 'Jadwal tidak dapat dihapus karena sudah memiliki data absensi pulang.',
            ], 422);
        }

        if ($jadwal->status_jadwal !== 'belum_mulai') {
            return response()->json([
                'message' => 'Jadwal hanya dapat dihapus sebelum dimulai.',
            ], 422);
        }

        $jadwal->delete();

        return response()->json([
            'message' => 'Jadwal pulang berhasil dihapus.',
        ]);
    }
}
