<?php

namespace App\Http\Controllers\Admin;

use Hash;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class UsersController extends Controller
{
    /**
     * Menampilkan data user berdasarkan role admin dan guru
     */
    public function index(Request $request)
    {
        // Ambil query ?role=admin atau ?role=guru jika dikirim
        $role = $request->query('role');

        $query = User::query();

        // Filter berdasarkan role jika ada
        if (in_array($role, ['admin', 'guru'])) {
            $query->where('role', $role);
        }

        // Ambil data user
        $users = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => $users
        ]);
    }

    // Memperbarui data user
    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,guru',
            'status_user' => 'required|in:aktif,tidak_aktif',
        ]);

        // Cari user berdasarkan ID
        $user = User::findOrFail($id);

        // Update data
        $user->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil diperbarui',
            'data' => $user
        ]);
    }

    //
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak ditemukan',
            ], 404);
        }

        $user->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil dihapus',
        ]);
    }

    // Menyimpan user baru
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,guru',
            'status_user' => 'required|in:aktif,tidak_aktif',
        ]);

        // Buat user baru
        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status_users' => $validated['status_user'], // Sesuaikan key-nya
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'User berhasil ditambahkan',
            'data' => $user,
        ]);
    }

    // Mendapatkan daftar username guru yang belum punya data diri
    public function getGuruUsernames()
    {
        // Ambil semua user guru yang belum punya data diri
        $users = User::where('role', 'guru')
            ->whereDoesntHave('dataDiri')
            ->select('id', 'username')
            ->get();

        return response()->json([
            'data' => $users,
        ]);
    }
}
