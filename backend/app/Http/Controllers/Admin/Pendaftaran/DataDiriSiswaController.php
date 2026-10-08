<?php

namespace App\Http\Controllers\Admin\Pendaftaran;

use App\Http\Controllers\Controller;

use App\Models\DataDiriPendaftar;
use App\Models\DataDiriSiswa;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;

class DataDiriSiswaController extends Controller
{

    public function index(Request $request, $jenjang)
    {
        $jenjang = strtolower($jenjang);

        $query = DataDiriSiswa::with('tahunAjaran')
            ->whereRaw(
                "JSON_SEARCH(LOWER(jenjang), 'one', ?) IS NOT NULL",
                [$jenjang]
            );

        // Jika tahun ajaran dipilih
        if ($request->filled('tahun_ajaran_id')) {
            $query->where(
                'tahun_ajaran_id',
                $request->tahun_ajaran_id
            );
        } else {
            // Default: hanya ambil tahun ajaran yang aktif
            $tahunAjaranAktif = TahunAjaran::where('aktif', true)
                ->pluck('id');

            $query->whereIn(
                'tahun_ajaran_id',
                $tahunAjaranAktif
            );
        }

        $data = $query
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'pendaftar_id' => 'required|exists:data_diri_pendaftar,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ]);

        DB::beginTransaction();

        try {
            $pendaftar = DataDiriPendaftar::findOrFail(
                $request->pendaftar_id
            );

            $siswa = DataDiriSiswa::create([
                'nama_unit' => $pendaftar->nama_unit,
                'nama_lengkap' => $pendaftar->nama_lengkap,
                'nama_panggilan' => $pendaftar->nama_panggilan,
                'alamat' => $pendaftar->alamat,
                'telepon' => $pendaftar->telepon,
                'kelas' => $pendaftar->kelas,

                // JSON ARRAY
                'jenjang' => $pendaftar->jenjang,

                'tahun_ajaran_id' => $request->tahun_ajaran_id,
                'usia' => $pendaftar->usia,
                'sekolah' => $pendaftar->sekolah,
                'anak_ke' => $pendaftar->anak_ke,
                'nama_ayah' => $pendaftar->nama_ayah,
                'pekerjaan_ayah' => $pendaftar->pekerjaan_ayah,
                'nama_ibu' => $pendaftar->nama_ibu,
                'pekerjaan_ibu' => $pendaftar->pekerjaan_ibu,

                'kursus_yang_pernah_diikuti'
                => $pendaftar->kursus_yang_pernah_diikuti,

                'kesulitan_belajar_anak'
                => $pendaftar->kesulitan_belajar_anak,

                'gaya_belajar_anak'
                => $pendaftar->gaya_belajar_anak,

                'status' => 'valid',
            ]);

            $pendaftar->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pendaftar berhasil dipindahkan menjadi siswa',
                'data' => $siswa,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $siswa = DataDiriSiswa::findOrFail($id);

        $validated = $request->validate([
            'nama_unit' => 'required',
            'nama_lengkap' => 'required',
            'telepon' => 'nullable',
            'kelas' => 'nullable',

            'jenjang' => 'nullable|array|min:1',

            'jenjang.*' => [
                Rule::in([
                    'SD',
                    'SMP',
                    'calistung',
                    'english-kidz',
                    'jari-cerdas',
                    'baca-cepat',
                    'mengaji',
                    'informatika',
                ]),
            ],

            'tahun_ajaran_id' => 'nullable|exists:tahun_ajarans,id',
        ]);

        $siswa->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil diperbarui',
            'data' => $siswa->load('tahunAjaran'),
        ]);
    }

    public function kembalikanKePendaftar($id)
    {
        DB::beginTransaction();

        try {
            $siswa = DataDiriSiswa::findOrFail($id);

            DataDiriPendaftar::create([
                'nama_unit' => $siswa->nama_unit,
                'nama_lengkap' => $siswa->nama_lengkap,
                'nama_panggilan' => $siswa->nama_panggilan,
                'alamat' => $siswa->alamat,
                'telepon' => $siswa->telepon,
                'kelas' => $siswa->kelas,

                // JSON ARRAY
                'jenjang' => $siswa->jenjang,

                'usia' => $siswa->usia,
                'sekolah' => $siswa->sekolah,
                'anak_ke' => $siswa->anak_ke,
                'nama_ayah' => $siswa->nama_ayah,
                'pekerjaan_ayah' => $siswa->pekerjaan_ayah,
                'nama_ibu' => $siswa->nama_ibu,
                'pekerjaan_ibu' => $siswa->pekerjaan_ibu,

                'kursus_yang_pernah_diikuti'
                => $siswa->kursus_yang_pernah_diikuti,

                'kesulitan_belajar_anak'
                => $siswa->kesulitan_belajar_anak,

                'gaya_belajar_anak'
                => $siswa->gaya_belajar_anak,

                'status' => 'belum_valid',
            ]);

            $siswa->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil dikembalikan ke pendaftar',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {

        $siswa = DataDiriSiswa::findOrFail($id);

        $siswa->delete();

        return response()->json([

            'success' => true,

            'message' => 'Data siswa berhasil dihapus'

        ]);

    }


    public function cetakPDF($id)
    {
        $siswa = DataDiriSiswa::with('tahunAjaran')->findOrFail($id);

        return $this->generatePdf($siswa)->download(
            'Data_Diri_' . str_replace(' ', '_', $siswa->nama_lengkap) . '.pdf'
        );
    }

    public function cetakBanyak(Request $request)
    {
        $request->validate([
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
        ]);

        $tahunAjaran = TahunAjaran::with('siswa')
            ->findOrFail($request->tahun_ajaran_id);

        if ($tahunAjaran->siswa->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada data siswa pada tahun ajaran tersebut.'
            ], 404);
        }

        $tempPath = storage_path('app/temp/pdf');
        $zipPath = storage_path('app/temp');

        // Bersihkan folder sementara
        File::ensureDirectoryExists($tempPath);

        foreach (File::files($tempPath) as $file) {
            File::delete($file);
        }

        foreach ($tahunAjaran->siswa as $siswa) {

            $fileName = 'Data_Diri_' .
                str_replace(' ', '_', $siswa->nama_lengkap) .
                '.pdf';

            $this->generatePdf($siswa)
                ->save($tempPath . DIRECTORY_SEPARATOR . $fileName);
        }

        $zipName = 'Data_Diri_' .
            str_replace('/', '-', $tahunAjaran->tahun) .
            '.zip';

        $zipFile = $zipPath . DIRECTORY_SEPARATOR . $zipName;

        if (File::exists($zipFile)) {
            File::delete($zipFile);
        }

        $zip = new \ZipArchive;

        if ($zip->open($zipFile, \ZipArchive::CREATE) !== true) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat file ZIP.'
            ], 500);
        }

        foreach (File::files($tempPath) as $file) {
            $zip->addFile(
                $file->getRealPath(),
                $file->getFilename()
            );
        }

        $zip->close();

        // Hapus PDF sementara
        foreach (File::files($tempPath) as $file) {
            File::delete($file);
        }

        return response()->download($zipFile, $zipName)
            ->deleteFileAfterSend(true);
    }

    private function generatePdf($siswa)
    {
        return Pdf::loadView('pdf.data_diri_siswa', compact('siswa'))
            ->setPaper('A4', 'portrait');
    }
}
