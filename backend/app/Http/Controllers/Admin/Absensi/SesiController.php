<?php

namespace App\Http\Controllers\Admin\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use App\Models\Sesi;
use App\Models\DataDiri;

class SesiController extends Controller
{
    // Menampilkan semua sesi beserta data diri guru
    public function index()
    {
        $sesi = Sesi::with('dataDiri')->get();

        return response()->json([
            'status' => true,
            'data' => $sesi
        ]);
    }

    // Menampilkan list nama guru untuk dropdown
    public function namagurulist() {
        return response()->json([
            'status' => true,
            'data' => DataDiri::select('id', 'nama_guru')->get()
        ]);
    }

    // Menyimpan sesi baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'data_diri_id' => 'required|exists:data_diris,id',
            'hari' => 'required|string',
            'jam_mulai' => 'required|date_format:H:i',
            'lama_sesi' => 'required|integer|min:1',
            'urutan_sesi' => 'required|integer|min:1'
        ]);

        $sesi = Sesi::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Sesi berhasil ditambahkan',
            'data' => $sesi
        ]);
    }

    // Memperbarui sesi yang ada
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'hari' => 'required|string',
            'jam_mulai' => 'required|date_format:H:i',
            'lama_sesi' => 'required|integer|min:1',
            'urutan_sesi' => 'required|integer',
        ]);

        $sesi = Sesi::find($id);

        if (!$sesi) {
            return response()->json([
                'success' => false,
                'message' => 'Data sesi tidak ditemukan.',
            ], 404);
        }

        $sesi->hari = $validated['hari'];
        $sesi->jam_mulai = $validated['jam_mulai'];
        $sesi->lama_sesi = $validated['lama_sesi'];
        $sesi->urutan_sesi = $validated['urutan_sesi'];

        $sesi->save();

        return response()->json([
            'success' => true,
            'message' => 'Data sesi berhasil diperbarui.',
            'data' => $sesi
        ]);
    }

    // Menghapus sesi
    public function destroy($id)
    {
        $sesi = Sesi::find($id);

        if (!$sesi) {
            return response()->json([
                'success' => false,
                'message' => 'Data sesi tidak ditemukan',
            ], 404);
        }

        $sesi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data sesi berhasil dihapus',
        ]);
    }

    public function getAbsensi()
    {
        $now = now();
        $twoWeeksAgo = $now->copy()->subWeeks(2); // 2 minggu ke belakang

        $absensi = Absensi::with(['dataDiri', 'periode'])
            ->whereBetween('created_at', [$twoWeeksAgo, $now])
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $absensi
        ]);
    }
}