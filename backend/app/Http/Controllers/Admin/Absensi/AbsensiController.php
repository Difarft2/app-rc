<?php

namespace App\Http\Controllers\Admin\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Periode;
use Illuminate\Http\JsonResponse;
// use App\Exports\AbsensiExport;
// use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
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

        $duaMingguLalu = Carbon::now()->subWeeks(1);

        $absensi = Absensi::with([
            'dataDiri.user',
            'sesi',
            'periode',
        ])
            ->where('periode_id', $periode->id)
            ->where('waktu_absen', '>=', $duaMingguLalu)
            ->orderByDesc('waktu_absen')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Data absensi berhasil diambil',
            'data' => $absensi,
        ]);
    }

    // public function export()
    // {
    //     return Excel::download(
    //         new AbsensiExport(),
    //         'absensi.xlsx'
    //     );
    // }

    public function cetakAbsensi(Request $request)
    {
        $tanggal = $request->tanggal
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $data = Absensi::with([
            'dataDiri',
            'jadwal.sesi'
        ])
            ->whereDate('waktu_absen', $tanggal)
            ->orderBy('waktu_absen', 'asc')
            ->get();

        $pdf = Pdf::loadView('pdf.rekap-absensi', [
            'today' => $tanggal,
            'data' => $data,
        ]);

        return $pdf
            ->setPaper('A4', 'portrait')
            ->stream(
                'rekap-absensi-' . $tanggal->format('Y-m-d') . '.pdf'
            );
    }
}
