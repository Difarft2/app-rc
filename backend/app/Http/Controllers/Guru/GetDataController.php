<?php

namespace App\Http\Controllers\Guru;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DataDiri;
use App\Models\Absensi;
use Carbon\Carbon;

class GetDataController extends Controller
{
    // Mendapatkan log absensi guru berdasarkan ID
    public function logAbsensi(Request $request)
    {
        $user = Auth::user();

        $dataDiri = DataDiri::where('user_id', $user->id)->first();

        if (!$dataDiri) {
            return response()->json([
                'message' => 'Data guru tidak ditemukan.'
            ], 404);
        }

        $duaMingguLalu = Carbon::now()->subWeeks(2);

        $query = Absensi::where('data_diri_id', $dataDiri->id)
            ->where('waktu_absen', '>=', $duaMingguLalu);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('status_absen', 'like', "%{$request->search}%")
                    ->orWhereDate('waktu_absen', $request->search);
            });
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('waktu_absen', $request->bulan);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('waktu_absen', $request->tahun);
        }

        $absensi = $query
            ->with([
                'sesi',
                'periode'
            ])
            ->latest('waktu_absen')
            ->paginate(10);

        return response()->json([
            'data' => $absensi->items(),
            'meta' => [
                'current_page' => $absensi->currentPage(),
                'last_page' => $absensi->lastPage(),
                'per_page' => $absensi->perPage(),
                'total' => $absensi->total(),
            ],
        ]);
    }
}
