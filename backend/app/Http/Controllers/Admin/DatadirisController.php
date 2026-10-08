<?php

namespace App\Http\Controllers\Admin;
use App\Models\User;
use App\Models\DataDiri;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DatadirisController extends Controller
{
    // Menampilkan semua data diri guru
    public function index()
    {
        $data = DataDiri::select(
            'id',
            'nama_guru',
            'alamat',
            'no_hp',
            'jenis_kelamin',
            'gaji_awal',
            'jenis_guru'
        )->orderBy('nama_guru')->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    // Menyimpan data diri guru baru
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_guru' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'jenis_kelamin' => 'nullable|in:lk,pr',
            'gaji_awal' => 'nullable|numeric|min:0',
            'jenis_guru' => 'nullable|in:SD,SMP,SMA',
        ]);

        $data = DataDiri::findOrFail($id);
        $data->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diperbarui',
        ]);
    }

    public function destroy($id)
    {
        $data = DataDiri::find($id);

        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $data->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus',
        ]);
    }

    // Menyimpan data diri guru baru oleh admin
    public function storeByAdmin(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama_guru' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:lk,pr',
            'jenis_guru' => 'required|in:SD,SMP,SMA',
            'gaji_awal' => 'required|numeric|min:0',
        ]);

        // Cari user berdasarkan ID dan pastikan dia guru
        $user = User::where('id', $validated['user_id'])
            ->where('role', 'guru')
            ->first();

        if (!$user) {
            return response()->json(['message' => 'User guru tidak ditemukan.'], 404);
        }

        // Cek apakah data diri sudah ada
        $existingData = DataDiri::where('user_id', $user->id)->first();
        if ($existingData) {
            return response()->json(['message' => 'Data diri sudah ada untuk user ini.'], 400);
        }

        // Simpan data diri
        $dataDiri = new DataDiri();
        $dataDiri->user_id = $user->id;
        $dataDiri->nama_guru = $validated['nama_guru'];
        $dataDiri->alamat = $validated['alamat'];
        $dataDiri->no_hp = $validated['no_hp'];
        $dataDiri->jenis_kelamin = $validated['jenis_kelamin'];
        $dataDiri->jenis_guru = $validated['jenis_guru'];
        $dataDiri->gaji_awal = $validated['gaji_awal'];
        $dataDiri->save();

        return response()->json([
            'message' => 'Data diri guru berhasil ditambahkan.',
            'data' => $dataDiri
        ]);
    }
}