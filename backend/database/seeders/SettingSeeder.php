<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SettingApps;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default settings
        SettingApps::create([
            'nama_setting' => 'Gelobal Setting',
            'jam_masuk' => '07:00',
            'toleransi_awal' => 15,
            'toleransi_terlambat' => 30,
            'radius_absen' => 100,
            'latitude' => -6.200000,
            'longitude' => 106.816666,
        ]);
    }
}
