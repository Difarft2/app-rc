<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ResetTableController extends Controller
{
    // Reset beberapa tabel terkait gaji dan absensi
    public function resetGaji(Request $request)
    {
        $user = Auth::user();

        // Cek password
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Password salah. Reset dibatalkan.'
            ], 401);
        }

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0'); // matikan sementara FK

            $tables = ['tambahan_anaks', 'tambahan_soals', 'tambahan_gajis', 'log_transaksis', 'kal_abensis', 'laporan_keuangans']; // urutannya dari child ke parent
            foreach ($tables as $table) {
                DB::table($table)->truncate();
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1'); // aktifkan lagi FK

            return response()->json([
                'status' => 'success',
                'message' => 'Tabel berhasil di-reset!'
            ]);
        } catch (\Exception $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1'); // pastikan FK kembali aktif
            Log::error('Reset table error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat reset tabel.'
            ], 500);
        }
    }
}