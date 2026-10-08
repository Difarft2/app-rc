<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SettingApps;


class PanelController extends Controller
{
    //  Menampilkan pengaturan aplikasi
    public function index()
    {
        $setting = SettingApps::first();
        return response()->json([
            'success' => true,
            'data' => $setting,
        ]);
    }

    // Memperbarui pengaturan aplikasi
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|exists:setting_apps,id',
            'nama_setting' => 'required|string|max:255',
            'jam_masuk' => 'required|date_format:H:i',
            'toleransi_awal' => 'required|integer|min:0',
            'toleransi_terlambat' => 'required|integer|min:0',
            'radius_absen' => 'required|integer|min:1',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'latitude_2' => 'required|numeric|between:-90,90',
            'longitude_2' => 'required|numeric|between:-180,180',
        ]);

        $setting = SettingApps::find($validated['id']);

        $setting->update($validated);

        return response()->json([
            'success' => true,
            'data' => $setting,
        ]);
    }
}
