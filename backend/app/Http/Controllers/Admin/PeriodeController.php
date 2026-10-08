<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeriodeController extends Controller
{

    public function index(Request $request)
    {
        $query = Periode::query();

        // Tampilkan hanya data 2 tahun terakhir
        $query->where('tanggal_mulai', '>=', Carbon::now()->subYears(2)->startOfDay());

        // Search
        if ($request->search) {
            $query->where('nama_periode', 'like', '%' . $request->search . '%');
        }

        $periodes = $query
            ->orderBy('tanggal_mulai', 'desc')
            ->paginate(10);

        return response()->json([
            'data' => $periodes->items(),
            'meta' => [
                'current_page' => $periodes->currentPage(),
                'last_page' => $periodes->lastPage(),
                'total' => $periodes->total(),
            ]
        ]);
    }

    // 📄 GET DETAIL
    public function show($id)
    {
        $periode = Periode::find($id);

        if (!$periode) {
            return response()->json([
                'message' => 'Periode tidak ditemukan'
            ], 404);
        }

        return response()->json($periode);
    }

    // ➕ CREATE
    public function store(Request $request)
    {
        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        // 🔥 Paksa format ke DATE (hindari bug jam & timezone)
        $tanggalMulai = date('Y-m-d', strtotime($request->tanggal_mulai));
        $tanggalAkhir = date('Y-m-d', strtotime($request->tanggal_akhir));

        // 🔥 Cek overlap (versi clean & aman)
        $exists = Periode::where(function ($query) use ($tanggalMulai, $tanggalAkhir) {
            $query->where('tanggal_mulai', '<=', $tanggalAkhir)
                ->where('tanggal_akhir', '>=', $tanggalMulai);
        })->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Periode bertabrakan dengan periode lain'
            ], 422);
        }

        $periode = Periode::create([
            'nama_periode' => $request->nama_periode,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir,
            'is_auto' => false,
        ]);

        return response()->json([
            'message' => 'Periode berhasil dibuat',
            'data' => $periode
        ], 201);
    }

    // ✏️ UPDATE
    public function update(Request $request, $id)
    {
        $periode = Periode::find($id);

        if (!$periode) {
            return response()->json([
                'message' => 'Periode tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        // 🔥 Normalisasi tanggal (hindari timezone & jam)
        $tanggalMulai = date('Y-m-d', strtotime($request->tanggal_mulai));
        $tanggalAkhir = date('Y-m-d', strtotime($request->tanggal_akhir));

        // 🔥 Cek overlap (exclude diri sendiri + rumus clean)
        // $exists = Periode::where('id', '!=', $id)
        //     ->where(function ($query) use ($tanggalMulai, $tanggalAkhir) {
        //         $query->where('tanggal_mulai', '<=', $tanggalAkhir)
        //               ->where('tanggal_akhir', '>=', $tanggalMulai);
        //     })
        //     ->exists();

        // if ($exists) {
        //     return response()->json([
        //         'message' => 'Periode bertabrakan dengan periode lain'
        //     ], 422);
        // }

        $periode->update([
            'nama_periode' => $request->nama_periode,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir,
            'is_auto' => false,
        ]);

        return response()->json([
            'message' => 'Periode berhasil diupdate',
            'data' => $periode
        ]);
    }

    public function destroy($id)
    {
        $periode = Periode::find($id);

        if (!$periode) {
            return response()->json([
                'message' => 'Periode tidak ditemukan'
            ], 404);
        }

        // 🔥 Cegah hapus kalau sudah dipakai
        if ($periode->absensis()->count() > 0 || $periode->kalAbsensis()->count() > 0) {
            return response()->json([
                'message' => 'Periode tidak bisa dihapus karena sudah digunakan'
            ], 422);
        }

        $periode->delete();

        return response()->json([
            'message' => 'Periode berhasil dihapus'
        ]);
    }

    public function cekPeriodeHampirHabis()
    {
        $today = Carbon::today();

        // Cari periode yang aktif saat ini
        $periode = Periode::whereDate('tanggal_mulai', '<=', $today)
            ->whereDate('tanggal_akhir', '>=', $today)
            ->orderBy('tanggal_akhir')
            ->first();

        // Tidak ada periode aktif
        if (!$periode) {
            return response()->json([
                'status' => false,
                'warning' => false,
                'expired' => false,
                'message' => 'Tidak ada periode aktif'
            ]);
        }

        // Hitung sisa hari
        $sisaHari = $today->diffInDays(
            Carbon::parse($periode->tanggal_akhir),
            false
        );

        // Sudah habis
        if ($sisaHari < 0) {
            return response()->json([
                'status' => true,
                'warning' => true,
                'expired' => true,
                'message' => "Periode {$periode->nama_periode} sudah berakhir",
                'data' => [
                    'id' => $periode->id,
                    'nama_periode' => $periode->nama_periode,
                    'tanggal_mulai' => $periode->tanggal_mulai,
                    'tanggal_akhir' => $periode->tanggal_akhir,
                    'sisa_hari' => $sisaHari
                ]
            ]);
        }

        // Hampir habis (≤ 5 hari)
        if ($sisaHari <= 5) {
            return response()->json([
                'status' => true,
                'warning' => true,
                'expired' => false,
                'message' => "Periode {$periode->nama_periode} akan berakhir dalam {$sisaHari} hari",
                'data' => [
                    'id' => $periode->id,
                    'nama_periode' => $periode->nama_periode,
                    'tanggal_mulai' => $periode->tanggal_mulai,
                    'tanggal_akhir' => $periode->tanggal_akhir,
                    'sisa_hari' => $sisaHari
                ]
            ]);
        }

        // Masih aman
        return response()->json([
            'status' => true,
            'warning' => false,
            'expired' => false,
            'message' => 'Periode masih aktif',
            'data' => [
                'id' => $periode->id,
                'nama_periode' => $periode->nama_periode,
                'tanggal_mulai' => $periode->tanggal_mulai,
                'tanggal_akhir' => $periode->tanggal_akhir,
                'sisa_hari' => $sisaHari
            ]
        ]);
    }
}
