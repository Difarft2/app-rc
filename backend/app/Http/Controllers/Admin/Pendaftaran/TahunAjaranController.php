<?php

namespace App\Http\Controllers\Admin\Pendaftaran;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TahunAjaranController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => TahunAjaran::where('aktif', true)
                ->orderBy('tahun', 'desc')
                ->get()
        ]);
    }

    public function index2()
    {
        return response()->json([
            'success' => true,
            'data' => TahunAjaran::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => [
                'required',
                'regex:/^\d{4}\/\d{4}$/',
                'unique:tahun_ajarans,tahun'
            ]
        ]);

        $tahun = TahunAjaran::create([
            'tahun' => $request->tahun,
            'aktif' => true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tahun ajaran berhasil ditambahkan',
            'data' => $tahun
        ]);
    }

    public function update(Request $request, $id)
    {
        $tahun = TahunAjaran::findOrFail($id);

        $request->validate([
            'tahun' => [
                'required',
                'regex:/^\d{4}\/\d{4}$/',
                Rule::unique('tahun_ajarans', 'tahun')
                    ->ignore($id)
            ]
        ]);

        $tahun->update([
            'tahun' => $request->tahun
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil diperbarui',
            'data' => $tahun
        ]);
    }

    public function destroy($id)
    {
        TahunAjaran::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Berhasil dihapus'
        ]);
    }

    public function toggleAktif($id)
    {
        $tahun = TahunAjaran::findOrFail($id);

        $tahun->update([
            'aktif' => !$tahun->aktif
        ]);

        return response()->json([
            'success' => true,
            'message' => $tahun->aktif
                ? 'Tahun ajaran berhasil diaktifkan'
                : 'Tahun ajaran berhasil dinonaktifkan',
            'data' => $tahun
        ]);
    }
}
