<?php

namespace App\Http\Controllers\Admin\pendaftaran;

use App\Http\Controllers\Controller;
use App\Models\DataDiriPendaftar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class DataDiriPendaftarController extends Controller
{

    public function index()
    {
        $data = DataDiriPendaftar::where('status', 'belum_valid')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function store(Request $request)
    {
        // Sanitasi data angka
        $request->merge([
            'usia' => $request->filled('usia')
                ? filter_var(trim((string) $request->usia), FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE)
                : null,

            'anak_ke' => $request->filled('anak_ke')
                ? filter_var(trim((string) $request->anak_ke), FILTER_VALIDATE_INT, FILTER_NULL_ON_FAILURE)
                : null,
        ]);

        $validated = $request->validate([

            'nama_unit' => [
                'required',
                'in:gedung_1,gedung_2'
            ],

            'nama_lengkap' => 'required|string|max:255',
            'nama_panggilan' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:20',
            'kelas' => 'nullable|string|max:100',
            'jenjang' => [
                'required',
                'array',
                'min:1',
            ],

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

            'usia' => 'nullable|integer|min:1|max:25',

            'sekolah' => 'nullable|string|max:255',

            'anak_ke' => 'nullable|integer|min:1|max:20',

            'nama_ayah' => 'required|string|max:255',
            'pekerjaan_ayah' => 'nullable|string|max:255',

            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ibu' => 'nullable|string|max:255',

            'kursus_yang_pernah_diikuti' => 'nullable|string',
            'kesulitan_belajar_anak' => 'nullable|string',
            'gaya_belajar_anak' => 'nullable|string',

        ]);

        DB::beginTransaction();

        try {

            $siswa = DataDiriPendaftar::create([
                'nama_unit' => strip_tags($validated['nama_unit']),
                'nama_lengkap' => strip_tags($validated['nama_lengkap']),
                'nama_panggilan' => strip_tags($validated['nama_panggilan'] ?? ''),
                'alamat' => strip_tags($validated['alamat'] ?? ''),
                'telepon' => strip_tags($validated['telepon'] ?? ''),
                'kelas' => strip_tags($validated['kelas'] ?? ''),
                'usia' => $validated['usia'],
                'jenjang' => $validated['jenjang'],
                'sekolah' => strip_tags($validated['sekolah'] ?? ''),
                'anak_ke' => $validated['anak_ke'],
                'nama_ayah' => strip_tags($validated['nama_ayah']),
                'pekerjaan_ayah' => strip_tags($validated['pekerjaan_ayah'] ?? ''),
                'nama_ibu' => strip_tags($validated['nama_ibu']),
                'pekerjaan_ibu' => strip_tags($validated['pekerjaan_ibu'] ?? ''),
                'kursus_yang_pernah_diikuti' => strip_tags($validated['kursus_yang_pernah_diikuti'] ?? ''),
                'kesulitan_belajar_anak' => strip_tags($validated['kesulitan_belajar_anak'] ?? ''),
                'gaya_belajar_anak' => strip_tags($validated['gaya_belajar_anak'] ?? ''),
                'status' => 'belum_valid',
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran berhasil dikirim',
                'data' => $siswa,
            ], 201);

        } catch (\Throwable $e) {

            DB::rollBack();

            \Log::error($e);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan server',
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {

        $siswa = DataDiriPendaftar::find($id);

        if (!$siswa) {

            return response()->json([

                'success' => false,

                'message' => 'Data tidak ditemukan'

            ], 404);

        }


        $validated = $request->validate([

            'nama_unit' => 'required|in:gedung_1,gedung_2',

            'nama_lengkap' => 'required|string|max:255',

            'nama_panggilan' => 'nullable|string|max:255',

            'alamat' => 'nullable|string',

            'telepon' => 'nullable|string|max:20',

            'kelas' => 'nullable|string|max:100',

            'jenjang' => [
                'required',
                'array',
                'min:1',
            ],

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

            'usia' => 'nullable|integer',

            'sekolah' => 'nullable|string|max:255',

            'anak_ke' => 'nullable|integer',

            'nama_ayah' => 'required|string|max:255',

            'pekerjaan_ayah' => 'nullable|string|max:255',

            'nama_ibu' => 'required|string|max:255',

            'pekerjaan_ibu' => 'nullable|string|max:255',

            'kursus_yang_pernah_diikuti' => 'nullable|string',

            'kesulitan_belajar_anak' => 'nullable|string',

            'gaya_belajar_anak' => 'nullable|string',

            'status' => 'required|in:valid,belum_valid'

        ]);


        $siswa->update($validated);


        return response()->json([

            'success' => true,

            'message' => 'Data berhasil diperbarui',

            'data' => $siswa

        ]);

    }



    public function destroy($id)
    {

        $siswa = DataDiriPendaftar::find($id);

        if (!$siswa) {

            return response()->json([

                'success' => false,

                'message' => 'Data tidak ditemukan'

            ], 404);

        }


        $siswa->delete();


        return response()->json([

            'success' => true,

            'message' => 'Data berhasil dihapus'

        ]);

    }


    public function validasi($id)
    {

        $siswa = DataDiriPendaftar::find($id);

        if (!$siswa) {

            return response()->json([

                'success' => false,

                'message' => 'Data tidak ditemukan'

            ], 404);

        }


        $siswa->update([

            'status' => 'valid'

        ]);


        return response()->json([

            'success' => true,

            'message' => 'Data berhasil divalidasi'

        ]);

    }


}
