<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaturan;

class PengaturanController extends Controller
{
    /**
     * Ambil status pendaftaran (public)
     */
    public function status()
    {
        $pengaturan = Pengaturan::first();

        return response()->json([
            'success' => true,
            'pendaftaran_dibuka' => $pengaturan->pendaftaran_dibuka,
            'message' => $pengaturan->pendaftaran_dibuka
                ? 'Pendaftaran dibuka'
                : 'Pendaftaran ditutup'
        ]);
    }

    /**
     * Update status pendaftaran (admin)
     */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'pendaftaran_dibuka' => 'required|boolean'
        ]);

        $pengaturan = Pengaturan::first();

        if (!$pengaturan) {
            $pengaturan = Pengaturan::create([
                'pendaftaran_dibuka' => true
            ]);
        }

        $pengaturan->update([
            'pendaftaran_dibuka' => $request->pendaftaran_dibuka
        ]);

        return response()->json([
            'success' => true,
            'message' => $request->pendaftaran_dibuka
                ? 'Pendaftaran berhasil dibuka'
                : 'Pendaftaran berhasil ditutup',
            'data' => $pengaturan
        ]);
    }

    /**
     * Toggle buka/tutup
     */
    public function toggle()
    {
        $pengaturan = Pengaturan::first();

        if (!$pengaturan) {
            $pengaturan = Pengaturan::create([
                'pendaftaran_dibuka' => true
            ]);
        }

        $pengaturan->update([
            'pendaftaran_dibuka' => !$pengaturan->pendaftaran_dibuka
        ]);

        return response()->json([
            'success' => true,
            'message' => $pengaturan->pendaftaran_dibuka
                ? 'Pendaftaran dibuka'
                : 'Pendaftaran ditutup',
            'data' => $pengaturan
        ]);
    }
}
