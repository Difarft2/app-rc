<?php

namespace App\Http\Controllers\Admin\Gaji;

use App\Http\Controllers\Controller;
use App\Models\SlipGaji;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class SlipGajiController extends Controller
{
    /**
     * Daftar slip gaji (2 tahun terakhir)
     */
    public function index(Request $request)
    {
        $tahun = now()->year;

        $query = SlipGaji::with('dataDiri')
            ->whereBetween('tahun', [$tahun - 1, $tahun]);

        if ($request->filled('search')) {
            $search = strtolower($request->search);

            $bulan = [
                1 => 'januari',
                2 => 'februari',
                3 => 'maret',
                4 => 'april',
                5 => 'mei',
                6 => 'juni',
                7 => 'juli',
                8 => 'agustus',
                9 => 'september',
                10 => 'oktober',
                11 => 'november',
                12 => 'desember',
            ];

            $bulanCari = array_search($search, $bulan);

            $query->where(function ($q) use ($search, $bulanCari) {
                $q->where('status', 'like', "%{$search}%")
                    ->orWhere('tahun', 'like', "%{$search}%")
                    ->orWhereHas('dataDiri', function ($qq) use ($search) {
                        $qq->where('nama_guru', 'like', "%{$search}%");
                    });

                if ($bulanCari !== false) {
                    $q->orWhere('bulan', $bulanCari);
                }
            });
        }

        $data = $query
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->paginate(10);

        return response()->json([
            'data' => $data->items(),
            'meta' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
            ],
        ]);
    }

    /**
     * Detail slip gaji
     */
    public function show($id)
    {
        $slip = SlipGaji::with('dataDiri')->findOrFail($id);

        return response()->json($slip);
    }

    /**
     * Update data (tanpa status)
     */
    public function update(Request $request, $id)
    {
        $slip = SlipGaji::findOrFail($id);

        // Validasi
        $validated = $request->validate([
            'bulan' => 'required|integer|between:1,12',

            // Tunjangan
            'uang_makan' => 'required|numeric|min:0',
            'uang_makan_malam' => 'required|numeric|min:0',
            'uang_transport_tunjangan' => 'required|numeric|min:0',

            'pembuatan_soal_kelas_6_jumlah' => 'required|numeric|min:0',
            'pembuatan_soal_kelas_6_nominal' => 'required|numeric|min:0',

            'pembuatan_soal_kelas_1_5_jumlah' => 'required|numeric|min:0',
            'pembuatan_soal_kelas_1_5_nominal' => 'required|numeric|min:0',

            'tambahan_anak_jumlah' => 'required|numeric|min:0',
            'tambahan_anak_nominal' => 'required|numeric|min:0',

            'tunjangan_lain' => 'required|numeric|min:0',
            'honor_rapat' => 'required|numeric|min:0',

            // Gaji pokok
            'gaji_pokok_jumlah' => 'required|numeric|min:0',
            'gaji_pokok_nominal' => 'required|numeric|min:0',
            'gaji_pokok_malam' => 'required|numeric|min:0',
            'gaji_mengaji' => 'required|numeric|min:0',

            'ganti_guru_jumlah' => 'required|numeric|min:0',
            'ganti_guru_nominal' => 'required|numeric|min:0',

            // Pendapatan lain
            'pendapatan_lain_1_nominal' => 'nullable|numeric|min:0',
            'pendapatan_lain_1_keterangan' => 'nullable|string|max:255',

            'pendapatan_lain_2_nominal' => 'nullable|numeric|min:0',
            'pendapatan_lain_2_keterangan' => 'nullable|string|max:255',
            'pendapatan_lain_3_nominal' => 'nullable|numeric|min:0',
            'pendapatan_lain_3_keterangan' => 'nullable|string|max:255',
            'pendapatan_lain_4_nominal' => 'nullable|numeric|min:0',
            'pendapatan_lain_4_keterangan' => 'nullable|string|max:255',

            // Potongan
            'izin_jumlah' => 'required|numeric|min:0',
            'izin_nominal' => 'required|numeric|min:0',

            'mengaji_umi_jumlah' => 'required|numeric|min:0',
            'mengaji_umi_nominal' => 'required|numeric|min:0',

            'taawun_nominal' => 'required|numeric|min:0',
            'taawun_keterangan' => 'nullable|string|max:255',

            'transport_tunjangan_izin' => 'required|numeric|min:0',

            'potongan_lain_nominal' => 'required|numeric|min:0',
            'potongan_lain_keterangan' => 'nullable|string|max:255',
        ]);

        // Cek duplikat bulan
        $exists = SlipGaji::where('data_diri_id', $slip->data_diri_id)
            ->where('tahun', $slip->tahun)
            ->where('bulan', $validated['bulan'])
            ->where('id', '!=', $slip->id)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Slip gaji pada bulan tersebut sudah ada.'
            ], 422);
        }

        // Hitung pembuatan soal kelas 6
        $pembuatanSoalKelas6Total =
            $validated['pembuatan_soal_kelas_6_jumlah'] *
            $validated['pembuatan_soal_kelas_6_nominal'];

        // Hitung pembuatan soal kelas 1-5
        $pembuatanSoalKelas15Total =
            $validated['pembuatan_soal_kelas_1_5_jumlah'] *
            $validated['pembuatan_soal_kelas_1_5_nominal'];

        // Hitung tambahan anak
        $tambahanAnakTotal =
            $validated['tambahan_anak_jumlah'] *
            $validated['tambahan_anak_nominal'];

        // Total gaji tunjangan
        $totalGajiTunjangan =
            $validated['uang_makan'] +
            $validated['uang_makan_malam'] +
            $validated['uang_transport_tunjangan'] +
            $pembuatanSoalKelas6Total +
            $pembuatanSoalKelas15Total +
            $tambahanAnakTotal +
            $validated['tunjangan_lain'] +
            $validated['honor_rapat'];

        // Hitung gaji pokok
        $gajiPokokTotal =
            $validated['gaji_pokok_jumlah'] *
            $validated['gaji_pokok_nominal'];

        // Hitung ganti guru
        $gantiGuruTotal =
            $validated['ganti_guru_jumlah'] *
            $validated['ganti_guru_nominal'];

        // Total gaji pokok
        $totalGajiPokok =
            $gajiPokokTotal +
            $validated['gaji_pokok_malam'] +
            $validated['gaji_mengaji'] +
            $gantiGuruTotal;

        // Total pendapatan lain
        $pendapatanLain1 = $validated['pendapatan_lain_1_nominal'] ?? 0;
        $pendapatanLain2 = $validated['pendapatan_lain_2_nominal'] ?? 0;
        $pendapatanLain3 = $validated['pendapatan_lain_3_nominal'] ?? 0;
        $pendapatanLain4 = $validated['pendapatan_lain_4_nominal'] ?? 0;

        $totalPendapatanLain =
            $pendapatanLain1 +
            $pendapatanLain2 +
            $pendapatanLain3 +
            $pendapatanLain4;

        // Hitung izin
        $izinTotal =
            $validated['izin_jumlah'] *
            $validated['izin_nominal'];

        // Hitung mengaji umi
        $mengajiUmiTotal =
            $validated['mengaji_umi_jumlah'] *
            $validated['mengaji_umi_nominal'];

        // Total potongan
        $totalPotongan =
            $izinTotal +
            $mengajiUmiTotal +
            $validated['taawun_nominal'] +
            $validated['transport_tunjangan_izin'] +
            $validated['potongan_lain_nominal'];

        // Hitung gaji bersih
        $gajiBersih =
            $totalGajiTunjangan +
            $totalGajiPokok +
            $totalPendapatanLain -
            $totalPotongan;

        // Update slip gaji
        $slip->update([
            'bulan' => $validated['bulan'],

            // Tunjangan
            'uang_makan' => $validated['uang_makan'],
            'uang_makan_malam' => $validated['uang_makan_malam'],
            'uang_transport_tunjangan' => $validated['uang_transport_tunjangan'],

            'pembuatan_soal_kelas_6_jumlah' => $validated['pembuatan_soal_kelas_6_jumlah'],
            'pembuatan_soal_kelas_6_nominal' => $validated['pembuatan_soal_kelas_6_nominal'],
            'pembuatan_soal_kelas_6_total' => $pembuatanSoalKelas6Total,

            'pembuatan_soal_kelas_1_5_jumlah' => $validated['pembuatan_soal_kelas_1_5_jumlah'],
            'pembuatan_soal_kelas_1_5_nominal' => $validated['pembuatan_soal_kelas_1_5_nominal'],
            'pembuatan_soal_kelas_1_5_total' => $pembuatanSoalKelas15Total,

            'tambahan_anak_jumlah' => $validated['tambahan_anak_jumlah'],
            'tambahan_anak_nominal' => $validated['tambahan_anak_nominal'],
            'tambahan_anak_total' => $tambahanAnakTotal,

            'tunjangan_lain' => $validated['tunjangan_lain'],
            'honor_rapat' => $validated['honor_rapat'],
            'total_gaji_tunjangan' => $totalGajiTunjangan,

            // Gaji pokok
            'gaji_pokok_jumlah' => $validated['gaji_pokok_jumlah'],
            'gaji_pokok_nominal' => $validated['gaji_pokok_nominal'],
            'gaji_pokok_total' => $gajiPokokTotal,

            'gaji_pokok_malam' => $validated['gaji_pokok_malam'],
            'gaji_mengaji' => $validated['gaji_mengaji'],

            'ganti_guru_jumlah' => $validated['ganti_guru_jumlah'],
            'ganti_guru_nominal' => $validated['ganti_guru_nominal'],
            'ganti_guru_total' => $gantiGuruTotal,

            'total_gaji_pokok' => $totalGajiPokok,

            // Pendapatan lain
            'pendapatan_lain_1_nominal' => $pendapatanLain1,
            'pendapatan_lain_1_keterangan' => $validated['pendapatan_lain_1_keterangan'] ?? null,

            'pendapatan_lain_2_nominal' => $pendapatanLain2,
            'pendapatan_lain_2_keterangan' => $validated['pendapatan_lain_2_keterangan'] ?? null,

            'pendapatan_lain_3_nominal' => $pendapatanLain3,
            'pendapatan_lain_3_keterangan' => $validated['pendapatan_lain_3_keterangan'] ?? null,

            'pendapatan_lain_4_nominal' => $pendapatanLain4,
            'pendapatan_lain_4_keterangan' => $validated['pendapatan_lain_4_keterangan'] ?? null,

            'total_pendapatan_lain' => $totalPendapatanLain,

            // Potongan
            'izin_jumlah' => $validated['izin_jumlah'],
            'izin_nominal' => $validated['izin_nominal'],
            'izin_total' => $izinTotal,

            'mengaji_umi_jumlah' => $validated['mengaji_umi_jumlah'],
            'mengaji_umi_nominal' => $validated['mengaji_umi_nominal'],
            'mengaji_umi_total' => $mengajiUmiTotal,

            'taawun_nominal' => $validated['taawun_nominal'],
            'taawun_keterangan' => $validated['taawun_keterangan'] ?? null,

            'transport_tunjangan_izin' => $validated['transport_tunjangan_izin'],

            'potongan_lain_nominal' => $validated['potongan_lain_nominal'],
            'potongan_lain_keterangan' => $validated['potongan_lain_keterangan'] ?? null,

            'total_potongan' => $totalPotongan,

            // Hasil akhir
            'gaji_bersih' => $gajiBersih,
        ]);

        return response()->json([
            'message' => 'Slip gaji berhasil diperbarui.',
            'data' => $slip->fresh(),
        ]);
    }

    /**
     * Update status
     */


    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['dilaporkan', 'disetujui']),
            ],
        ]);

        $slip = SlipGaji::findOrFail($id);

        $slip->status = $validated['status'];
        $slip->save();

        return response()->json([
            'message' => 'Status slip gaji berhasil diperbarui.',
            'data' => $slip,
        ]);
    }

    /**
     * Hapus slip gaji
     */
    public function destroy($id)
    {
        $slip = SlipGaji::findOrFail($id);

        $slip->delete();

        return response()->json([
            'message' => 'Slip gaji berhasil dihapus.'
        ]);
    }

    public function cetak(Request $request, $id)
    {
        $slip = SlipGaji::with('dataDiri')->findOrFail($id);

        // Default B5
        $paper = strtolower($request->query('paper', 'b5'));

        // Validasi ukuran kertas
        if (!in_array($paper, ['a4', 'a5', 'b5'])) {
            return response()->json([
                'message' => 'Ukuran kertas tidak valid.'
            ], 422);
        }

        // Tentukan view berdasarkan ukuran kertas
        $view = match ($paper) {
            'a4' => 'pdf.slip-gaji_a4',
            'a5' => 'pdf.slip-gaji_a5',
            'b5' => 'pdf.slip-gaji_b5',
        };

        // Tentukan ukuran kertas PDF
        $pdf = Pdf::loadView($view, [
            'slip' => $slip,
        ])->setPaper(
                match ($paper) {
                    'a4' => 'A4',
                    'a5' => 'A5',
                    'b5' => 'B5',
                },
                'portrait'
            );

        return $pdf->stream(
            'Slip_Gaji_' .
            str_replace(' ', '_', $slip->dataDiri->nama_guru) .
            '_' .
            $slip->bulan .
            '_' .
            $slip->tahun .
            '_' .
            strtoupper($paper) .
            '.pdf'
        );
    }
}
