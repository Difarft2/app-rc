<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\SlipGaji;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class SlipGajiGuruController extends Controller
{
    /**
     * Daftar slip gaji guru (2 tahun terakhir)
     */
    public function index(Request $request)
    {
        $user = auth()->user()->load('dataDiri');

        if (!$user->dataDiri) {
            return response()->json([
                'message' => 'Data diri guru belum ditemukan.'
            ], 404);
        }

        $tahun = now()->year;
        $dataDiriId = $user->dataDiri->id;

        $query = SlipGaji::with('dataDiri')
            ->where('data_diri_id', $dataDiriId)
            ->whereBetween('tahun', [$tahun - 1, $tahun]);

        // Search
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

            $bulanYangDicari = array_search($search, $bulan);

            $query->where(function ($q) use ($search, $bulanYangDicari) {
                $q->where('tahun', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");

                if ($bulanYangDicari !== false) {
                    $q->orWhere('bulan', $bulanYangDicari);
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
        $user = Auth::user()->load('dataDiri');

        if (!$user->dataDiri) {
            return response()->json([
                'message' => 'Data diri guru belum ditemukan.'
            ], 404);
        }

        $slip = SlipGaji::with('dataDiri')
            ->where('data_diri_id', $user->dataDiri->id)
            ->findOrFail($id);

        return response()->json([
            'data' => $slip
        ]);
    }

    /**
     * Edit slip gaji (tanpa status)
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user()->load('dataDiri');

        if (!$user->dataDiri) {
            return response()->json([
                'message' => 'Data diri guru belum ditemukan.'
            ], 404);
        }

        $dataDiriId = $user->dataDiri->id;

        $slip = SlipGaji::where('data_diri_id', $dataDiriId)
            ->findOrFail($id);

        // Validasi
        $validated = $request->validate([
            'bulan' => [
                'required',
                'integer',
                'between:1,12',
                Rule::unique('slip_gajis')
                    ->ignore($slip->id)
                    ->where(function ($query) use ($dataDiriId) {
                        return $query
                            ->where('data_diri_id', $dataDiriId)
                            ->where('tahun', now()->year);
                    }),
            ],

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

        $tahun = now()->year;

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
        $pendapatanLain1 =
            $validated['pendapatan_lain_1_nominal'] ?? 0;

        $pendapatanLain2 =
            $validated['pendapatan_lain_2_nominal'] ?? 0;

        $totalPendapatanLain =
            $pendapatanLain1 +
            $pendapatanLain2;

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
            'tahun' => $tahun,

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

            'pendapatan_lain_3_nominal' => $validated['pendapatan_lain_3_nominal'] ?? 0,
            'pendapatan_lain_3_keterangan' => $validated['pendapatan_lain_3_keterangan'] ?? null,

            'pendapatan_lain_4_nominal' => $validated['pendapatan_lain_4_nominal'] ?? 0,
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

            // Status tetap
            'status' => $slip->status,
        ]);

        return response()->json([
            'message' => 'Slip gaji berhasil diperbarui.',
            'data' => $slip->fresh()
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user()->load('dataDiri');

        $dataDiri = $user->dataDiri;

        if (!$dataDiri) {
            return response()->json([
                'message' => 'Data diri guru belum ditemukan.'
            ], 404);
        }

        $dataDiriId = $dataDiri->id;
        $tahun = now()->year;

        // Validasi
        $validated = $request->validate([
            'bulan' => [
                'required',
                'integer',
                'between:1,12',
                Rule::unique('slip_gajis')->where(function ($query) use ($dataDiriId, $tahun) {
                    return $query
                        ->where('data_diri_id', $dataDiriId)
                        ->where('tahun', $tahun);
                }),
            ],

            // Tunjangan
            'uang_makan' => 'required|numeric|min:0',
            'uang_makan_malam' => 'required|numeric|min:0',
            'uang_transport_tunjangan' => 'required|numeric|min:0',

            'pembuatan_soal_kelas_6_jumlah' => 'required|integer|min:0',
            'pembuatan_soal_kelas_6_nominal' => 'required|numeric|min:0',

            'pembuatan_soal_kelas_1_5_jumlah' => 'required|integer|min:0',
            'pembuatan_soal_kelas_1_5_nominal' => 'required|numeric|min:0',

            'tambahan_anak_jumlah' => 'required|integer|min:0',
            'tambahan_anak_nominal' => 'required|numeric|min:0',

            'tunjangan_lain' => 'required|numeric|min:0',
            'honor_rapat' => 'required|numeric|min:0',

            // Gaji pokok
            'gaji_pokok_jumlah' => 'required|integer|min:0',
            'gaji_pokok_nominal' => 'required|numeric|min:0',

            'gaji_pokok_malam' => 'required|numeric|min:0',
            'gaji_mengaji' => 'required|numeric|min:0',

            'ganti_guru_jumlah' => 'required|integer|min:0',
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
            'izin_jumlah' => 'required|integer|min:0',
            'izin_nominal' => 'required|numeric|min:0',

            'mengaji_umi_jumlah' => 'required|integer|min:0',
            'mengaji_umi_nominal' => 'required|numeric|min:0',

            'taawun_nominal' => 'required|numeric|min:0',
            'taawun_keterangan' => 'nullable|string|max:255',

            'transport_tunjangan_izin' => 'required|numeric|min:0',

            'potongan_lain_nominal' => 'required|numeric|min:0',
            'potongan_lain_keterangan' => 'nullable|string|max:255',
        ]);

        // Hitung total perkalian
        $pembuatanSoalKelas6Total =
            $validated['pembuatan_soal_kelas_6_jumlah'] *
            $validated['pembuatan_soal_kelas_6_nominal'];

        $pembuatanSoalKelas15Total =
            $validated['pembuatan_soal_kelas_1_5_jumlah'] *
            $validated['pembuatan_soal_kelas_1_5_nominal'];

        $tambahanAnakTotal =
            $validated['tambahan_anak_jumlah'] *
            $validated['tambahan_anak_nominal'];

        $gajiPokokTotal =
            $validated['gaji_pokok_jumlah'] *
            $validated['gaji_pokok_nominal'];

        $gantiGuruTotal =
            $validated['ganti_guru_jumlah'] *
            $validated['ganti_guru_nominal'];

        $izinTotal =
            $validated['izin_jumlah'] *
            $validated['izin_nominal'];

        $mengajiUmiTotal =
            $validated['mengaji_umi_jumlah'] *
            $validated['mengaji_umi_nominal'];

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

        // Total gaji pokok
        $totalGajiPokok =
            $gajiPokokTotal +
            $validated['gaji_pokok_malam'] +
            $validated['gaji_mengaji'] +
            $gantiGuruTotal;

        // Total pendapatan lain
        $totalPendapatanLain =
            ($validated['pendapatan_lain_1_nominal'] ?? 0) +
            ($validated['pendapatan_lain_2_nominal'] ?? 0) +
            ($validated['pendapatan_lain_3_nominal'] ?? 0) +
            ($validated['pendapatan_lain_4_nominal'] ?? 0);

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

        // Simpan slip gaji
        $slip = SlipGaji::create([
            'data_diri_id' => $dataDiriId,

            'bulan' => $validated['bulan'],
            'tahun' => $tahun,
            'status' => 'dilaporkan',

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
            'pendapatan_lain_1_nominal' => $validated['pendapatan_lain_1_nominal'] ?? 0,
            'pendapatan_lain_1_keterangan' => $validated['pendapatan_lain_1_keterangan'] ?? null,

            'pendapatan_lain_2_nominal' => $validated['pendapatan_lain_2_nominal'] ?? 0,
            'pendapatan_lain_2_keterangan' => $validated['pendapatan_lain_2_keterangan'] ?? null,

            'pendapatan_lain_3_nominal' => $validated['pendapatan_lain_3_nominal'] ?? 0,
            'pendapatan_lain_3_keterangan' => $validated['pendapatan_lain_3_keterangan'] ?? null,

            'pendapatan_lain_4_nominal' => $validated['pendapatan_lain_4_nominal'] ?? 0,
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
            'message' => 'Slip gaji berhasil ditambahkan.',
            'data' => $slip,
        ], 201);
    }

    public function destroy($id)
    {
        $user = Auth::user()->load('dataDiri');

        if (!$user->dataDiri) {
            return response()->json([
                'message' => 'Data diri guru belum ditemukan.'
            ], 404);
        }

        $slip = SlipGaji::where('data_diri_id', $user->dataDiri->id)
            ->findOrFail($id);

        $slip->delete();

        return response()->json([
            'message' => 'Slip gaji berhasil dihapus.'
        ]);
    }

    public function cetakGuru(Request $request, $id)
    {
        $user = auth()->user();

        $slip = SlipGaji::with('dataDiri')
            ->where('id', $id)
            ->whereHas('dataDiri', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->firstOrFail();

        // Default A4
        $paper = strtolower($request->query('paper', 'a4'));

        // Validasi ukuran kertas
        if (!in_array($paper, ['a4', 'a5', 'b5'])) {
            return response()->json([
                'message' => 'Ukuran kertas tidak valid.',
            ], 422);
        }

        // Tentukan view berdasarkan ukuran kertas
        $view = match ($paper) {
            'a4' => 'pdf.slip-gaji',
            'a5' => 'pdf.slip-gaji_a5',
            'b5' => 'pdf.slip-gaji_b5',
        };

        // Tentukan ukuran kertas PDF
        $paperSize = match ($paper) {
            'a4' => 'A4',
            'a5' => 'A5',
            'b5' => 'B5',
        };

        $pdf = Pdf::loadView($view, [
            'slip' => $slip,
        ])->setPaper($paperSize, 'portrait');

        $namaGuru = str_replace(
            ' ',
            '_',
            $slip->dataDiri->nama_guru
        );

        $namaFile =
            'Slip_Gaji_' .
            $namaGuru .
            '_' .
            $slip->bulan .
            '_' .
            $slip->tahun .
            '_' .
            strtoupper($paper) .
            '.pdf';

        return $pdf->download($namaFile);
    }
}