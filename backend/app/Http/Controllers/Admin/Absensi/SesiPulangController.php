<?php

namespace App\\Http\\Controllers\\Admin\\Absensi;

use App\\Http\\Controllers\\Controller;
use App\\Models\\SesiPulang;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;

class SesiPulangController extends Controller
{
    public function index()
    {
        $data = SesiPulang::with('dataDiri')->latest()->get();

        return response()->json([
            'message' => 'Data sesi pulang berhasil diambil',
            'data' => $data,
        ]);
    }

    public function show($id)
    {
        $data = SesiPulang::with('dataDiri')->findOrFail($id);

        return response()->json([
            'message' => 'Detail sesi pulang berhasil diambil',
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'data_diri_id' => ['required', 'integer', 'exists:data_diris,id'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'lama_sesi' => ['required', 'integer', 'min:1', 'max:1440'],
            'hari' => ['required', 'string', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])],
        ]);

        $sesiSudahAda = SesiPulang::where('data_diri_id', $validated['data_diri_id'])
            ->where('hari', $validated['hari'])
            ->exists();

        if ($sesiSudahAda) {
            return response()->json([
                'message' => 'Guru sudah memiliki sesi pulang pada hari tersebut.',
            ], 409);
        }

        $sesi = SesiPulang::create($validated);

        return response()->json([
            'message' => 'Sesi pulang berhasil ditambahkan.',
            'data' => $sesi,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $sesi = SesiPulang::findOrFail($id);

        $validated = $request->validate([
            'data_diri_id' => ['sometimes', 'required', 'integer', 'exists:data_diris,id'],
            'jam_mulai' => ['sometimes', 'required', 'date_format:H:i'],
            'lama_sesi' => ['sometimes', 'required', 'integer', 'min:1', 'max:1440'],
            'hari' => ['sometimes', 'required', 'string', Rule::in(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'])],
        ]);

        $perubahanIdentitasSesi = (
            isset($validated['data_diri_id']) &&
            (int) $validated['data_diri_id'] !== (int) $sesi->data_diri_id
        ) || (
            isset($validated['hari']) &&
            $validated['hari'] !== $sesi->hari
        ) || (
            isset($validated['jam_mulai']) &&
            $validated['jam_mulai'] !== substr((string) $sesi->jam_mulai, 0, 5)
        );

        if ($perubahanIdentitasSesi && $sesi->absensiPulangs()->exists()) {
            return response()->json([
                'message' => 'Identitas sesi tidak dapat diubah karena sudah memiliki riwayat absensi pulang.',
            ], 422);
        }

        if (isset($validated['lama_sesi']) && $sesi->jadwalPulangs()
            ->where('status_jadwal', 'dimulai')->exists()) {
            return response()->json([
                'message' => 'Durasi tidak dapat diubah ketika sesi pulang sedang berlangsung.',
            ], 422);
        }

        $dataDiriId = $validated['data_diri_id'] ?? $sesi->data_diri_id;
        $hari = $validated['hari'] ?? $sesi->hari;

        $duplikat = SesiPulang::where('data_diri_id', $dataDiriId)
            ->where('hari', $hari)
            ->where('id', '!=', $sesi->id)
            ->exists();

        if ($duplikat) {
            return response()->json([
                'message' => 'Guru sudah memiliki sesi pulang pada hari tersebut.',
            ], 409);
        }

        $sesi->update($validated);

        return response()->json([
            'message' => 'Sesi pulang berhasil diperbarui.',
            'data' => $sesi->fresh(),
        ]);
    }

    public function destroy($id)
    {
        $sesi = SesiPulang::findOrFail($id);

        if ($sesi->absensiPulangs()->exists() || $sesi->jadwalPulangs()->exists()) {
            return response()->json([
                'message' => 'Sesi tidak dapat dihapus karena sudah digunakan oleh jadwal atau riwayat absensi pulang.',
            ], 422);
        }

        $sesi->delete();

        return response()->json([
            'message' => 'Sesi pulang berhasil dihapus.',
        ]);
    }
}
