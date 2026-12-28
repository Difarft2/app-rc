<?php

namespace App\Http\Controllers\Admin\Absensi;

use App\Http\Controllers\Controller;
use App\Models\AbsensiPulang;
// use App\Models\JadwalPulang;
use App\Models\Periode;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
// use Illuminate\Validation\Rule;

class AbsensiPulangController extends Controller
{
    public function index(): JsonResponse
    {
        $periode = Periode::orderByDesc('tanggal_mulai')->first();

        if (!$periode) {
            return response()->json([
                'success' => true,
                'message' => 'Belum ada periode.',
                'data' => [],
            ]);
        }

        $semingguLalu = Carbon::now()->subWeek();

        $absensi = AbsensiPulang::with([
            'dataDiri.user',
            'jadwalPulang.sesiPulang',
            'sesiPulang',
            'periode',
        ])
            ->where('periode_id', $periode->id)
            ->where('created_at', '>=', $semingguLalu)
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Data absensi pulang berhasil diambil.',
            'data' => $absensi,
        ]);
    }

    public function cetakAbsensi(Request $request)
    {
        $tanggal = $request->tanggal
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $data = AbsensiPulang::with([
            'dataDiri',
            'jadwalPulang.sesiPulang',
            'sesiPulang',
            'periode',
        ])
            ->whereDate('created_at', $tanggal)
            ->orderBy('created_at', 'asc')
            ->get();

        $pdf = Pdf::loadView('pdf.rekap-absensi-pulang', [
            'today' => $tanggal,
            'data' => $data,
        ]);

        return $pdf
            ->setPaper('A4', 'portrait')
            ->stream(
                'rekap-absensi-pulang-' . $tanggal->format('Y-m-d') . '.pdf'
            );
    }

    public function show($id)
    {
        $absensi = AbsensiPulang::with([
            'dataDiri.user',
            'jadwalPulang.sesiPulang',
            'sesiPulang',
            'periode',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail absensi pulang berhasil diambil.',
            'data' => $absensi,
        ]);
    }

    // public function store(Request $request)
    // {
    //     $validated = $request->validate([
    //         'jadwal_pulang_id' => [
    //             'required',
    //             'integer',
    //             'exists:jadwal_pulangs,id',
    //         ],
    //         'data_diri_id' => [
    //             'required',
    //             'integer',
    //             'exists:data_diris,id',
    //         ],
    //         'periode_id' => [
    //             'required',
    //             'integer',
    //             'exists:periodes,id',
    //         ],
    //         'waktu_absen' => [
    //             'nullable',
    //             'date',
    //         ],
    //         'status_absen' => [
    //             'required',
    //             Rule::in(['absen', 'tidak_absen']),
    //         ],
    //         'posisi_gl' => [
    //             'nullable',
    //             'numeric',
    //             'between:-90,90',
    //         ],
    //         'posisi_gb' => [
    //             'nullable',
    //             'numeric',
    //             'between:-180,180',
    //         ],
    //         'lokasi_absen' => [
    //             'nullable',
    //             'string',
    //         ],
    //     ]);

    //     $jadwal = JadwalPulang::findOrFail(
    //         $validated['jadwal_pulang_id']
    //     );

    //     $sudahAda = AbsensiPulang::where(
    //         'jadwal_pulang_id',
    //         $jadwal->id
    //     )
    //         ->where('data_diri_id', $validated['data_diri_id'])
    //         ->exists();

    //     if ($sudahAda) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Data absensi untuk guru dan jadwal tersebut sudah tersedia.',
    //         ], 409);
    //     }

    //     $status = $validated['status_absen'];

    //     $absensi = AbsensiPulang::create([
    //         'jadwal_pulang_id' => $jadwal->id,
    //         'sesi_pulang_id' => $jadwal->sesi_pulang_id,
    //         'data_diri_id' => $validated['data_diri_id'],
    //         'periode_id' => $validated['periode_id'],
    //         'waktu_absen' => $status === 'absen'
    //             ? ($validated['waktu_absen'] ?? now())
    //             : null,
    //         'status_absen' => $status,
    //         'posisi_gl' => $status === 'absen'
    //             ? ($validated['posisi_gl'] ?? null)
    //             : null,
    //         'posisi_gb' => $status === 'absen'
    //             ? ($validated['posisi_gb'] ?? null)
    //             : null,
    //         'lokasi_absen' => $status === 'absen'
    //             ? ($validated['lokasi_absen'] ?? null)
    //             : null,
    //     ]);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Data absensi pulang berhasil ditambahkan.',
    //         'data' => $absensi->load([
    //             'dataDiri.user',
    //             'jadwalPulang.sesiPulang',
    //             'sesiPulang',
    //             'periode',
    //         ]),
    //     ], 201);
    // }

    // public function update(Request $request, $id)
    // {
    //     $absensi = AbsensiPulang::findOrFail($id);

    //     $validated = $request->validate([
    //         'waktu_absen' => [
    //             'sometimes',
    //             'nullable',
    //             'date',
    //         ],
    //         'status_absen' => [
    //             'sometimes',
    //             'required',
    //             Rule::in(['absen', 'tidak_absen']),
    //         ],
    //         'posisi_gl' => [
    //             'sometimes',
    //             'nullable',
    //             'numeric',
    //             'between:-90,90',
    //         ],
    //         'posisi_gb' => [
    //             'sometimes',
    //             'nullable',
    //             'numeric',
    //             'between:-180,180',
    //         ],
    //         'lokasi_absen' => [
    //             'sometimes',
    //             'nullable',
    //             'string',
    //         ],
    //     ]);

    //     $status = $validated['status_absen'] ?? $absensi->status_absen;

    //     if ($status === 'tidak_absen') {
    //         $validated['waktu_absen'] = null;
    //         $validated['posisi_gl'] = null;
    //         $validated['posisi_gb'] = null;
    //         $validated['lokasi_absen'] = null;
    //     } elseif (
    //         $status === 'absen' &&
    //         !isset($validated['waktu_absen']) &&
    //         !$absensi->waktu_absen
    //     ) {
    //         $validated['waktu_absen'] = now();
    //     }

    //     $absensi->update($validated);

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Data absensi pulang berhasil diperbarui.',
    //         'data' => $absensi->fresh()->load([
    //             'dataDiri.user',
    //             'jadwalPulang.sesiPulang',
    //             'sesiPulang',
    //             'periode',
    //         ]),
    //     ]);
    // }

    // public function destroy($id)
    // {
    //     $absensi = AbsensiPulang::findOrFail($id);

    //     $absensi->delete();

    //     return response()->json([
    //         'success' => true,
    //         'message' => 'Data absensi pulang berhasil dihapus.',
    //     ]);
    // }
}