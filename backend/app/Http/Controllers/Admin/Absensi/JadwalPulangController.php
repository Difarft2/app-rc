<?php

namespace App\Http\Controllers\Admin\Absensi;

use App\Http\Controllers\Controller;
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
        // Jangan hapus jadwal jika sudah memiliki riwayat absensi.
        $memilikiAbsensi = JadwalPulang::whereHas(
            'absensiPulangs'
        )->exists();

        if ($memilikiAbsensi) {
            return response()->json([
                'message' => 'Jadwal tidak dapat dihapus karena sudah memiliki data absensi pulang.',
            ], 422);
        }

        $jumlahDihapus = JadwalPulang::count();

        JadwalPulang::query()->delete();

        return response()->json([
            'message' => 'Semua jadwal pulang berhasil dihapus.',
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

        $jadwal->update($validated);

        return response()->json([
            'message' => 'Jadwal pulang berhasil diperbarui.',
            'data' => $jadwal->fresh()->load('sesiPulang.dataDiri'),
        ]);
    }

    // EDIT STATUS JADWAL

    public function editStatusJadwal($id, $status)
    {
        $jadwal = JadwalPulang::findOrFail($id);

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

        $jadwal->update([
            'status_jadwal' => $status,
        ]);

        return response()->json([
            'message' => 'Status jadwal pulang berhasil diperbarui.',
            'data' => $jadwal->fresh()->load('sesiPulang.dataDiri'),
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

        $jadwal->delete();

        return response()->json([
            'message' => 'Jadwal pulang berhasil dihapus.',
        ]);
    }
}
