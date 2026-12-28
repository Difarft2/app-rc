<?php

namespace App\Http\Controllers\Admin\Absensi;

use App\Http\Controllers\Controller;
use App\Models\SesiPulang;
use Illuminate\Http\Request;
// use Illuminate\Validation\Rule;

class SesiPulangController extends Controller
{
    public function index()
    {
        $data = SesiPulang::with('dataDiri')
            ->latest()
            ->get();

        return response()->json([
            'message' => 'Data sesi pulang berhasil diambil',
            'data' => $data,
        ]);
    }
    public function show($id)
    {
        $data = SesiPulang::with('dataDiri')
            ->findOrFail($id);

        return response()->json([
            'message' => 'Detail sesi pulang berhasil diambil',
            'data' => $data,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'data_diri_id' => [
                'required',
                'integer',
                'exists:data_diris,id',
            ],
            'jam_mulai' => [
                'required',
                'date_format:H:i',
            ],
            'hari' => [
                'required',
                'string',
                'max:20',
            ],
        ]);

        $sesi = SesiPulang::create($validated);

        return response()->json([
            'message' => 'Sesi pulang berhasil ditambahkan.',
            'data' => $sesi,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $sesi = SesiPulang::findOrFail($id);

        $validated = $request->validate([
            'data_diri_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:data_diris,id',
            ],
            'jam_mulai' => [
                'sometimes',
                'required',
                'date_format:H:i',
            ],
            'hari' => [
                'sometimes',
                'required',
                'string',
                'max:20',
            ],
        ]);

        $sesi->update($validated);

        return response()->json([
            'message' => 'Sesi pulang berhasil diperbarui.',
            'data' => $sesi->fresh(),
        ]);
    }

    public function destroy($id)
    {
        $sesi = SesiPulang::findOrFail($id);

        $sesi->delete();

        return response()->json([
            'message' => 'Sesi pulang berhasil dihapus.',
        ]);
    }
}
