<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataDiri;
use Illuminate\Support\Facades\Auth;

class DataDiriGuruController extends Controller
{
    // Menampilkan data diri guru yang sedang login
    public function showMyDataDiri()
    {
        $user = Auth::user();

        $dataDiri = $user->dataDiri;

        if (!$dataDiri) {
            return response()->json([
                'success' => false,
                'message' => 'Data diri belum diisi.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $dataDiri,
        ]);
    }

    // Membuat data diri guru yang sedang login
    public function createDataDiri(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'guru') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $existing = DataDiri::where('user_id', $user->id)->first();
        if ($existing) {
            return response()->json(['message' => 'Data diri sudah dibuat'], 409);
        }

        $validated = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:lk,pr',
        ]);

        $data = new DataDiri();
        $data->user_id = $user->id;
        $data->nama_guru = $validated['nama_guru'];
        $data->alamat = $validated['alamat'];
        $data->no_hp = $validated['no_hp'];
        $data->jenis_kelamin = $validated['jenis_kelamin'];
        $data->save();

        return response()->json(['message' => 'Data diri berhasil dibuat']);
    }

    // Memperbarui data diri guru yang sedang login
    public function updateDataDiri(Request $request)
    {
        $user = Auth::user();

        // Validasi
        $validated = $request->validate([
            'nama_guru'     => 'required|string|max:255',
            'alamat'        => 'required|string|max:255',
            'no_hp'         => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:lk,pr',
        ]);

        // Cari data guru berdasarkan user_id
        $guru = DataDiri::where('user_id', $user->id)->first();

        if (!$guru) {
            return response()->json([
                'message' => 'Data guru tidak ditemukan.',
            ], 404);
        }

        // Update data
        $guru->update([
            'nama_guru'     => $validated['nama_guru'],
            'alamat'        => $validated['alamat'],
            'no_hp'         => $validated['no_hp'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
        ]);

        return response()->json([
            'message' => 'Data diri berhasil diperbarui.',
            'data'    => $guru,
        ]);
    }
}