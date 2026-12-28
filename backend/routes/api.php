<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

use App\Http\Controllers\Guru\AbsensController;
use App\Http\Controllers\Guru\AbsensPulangController;
use App\Http\Controllers\Guru\DataDiriGuruController;
use App\Http\Controllers\Guru\JadwalGuruController;
use App\Http\Controllers\Guru\JadwalPulangGuruController;
use App\Http\Controllers\Guru\GetDataController;
use App\Http\Controllers\Guru\SlipGajiGuruController;

use App\Http\Controllers\Admin\DatadirisController;
use App\Http\Controllers\Admin\PanelController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\Absensi\SesiController;
use App\Http\Controllers\Admin\Absensi\JadwalController;
use App\Http\Controllers\Admin\Absensi\AbsensiController;
use App\Http\Controllers\Admin\Pendaftaran\DataDiriSiswaController;
use App\Http\Controllers\Admin\Pendaftaran\DataDiriPendaftarController;
use App\Http\Controllers\Admin\Pendaftaran\TahunAjaranController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PeriodeController;
use App\Http\Controllers\Admin\Gaji\SlipGajiController;
use App\Http\Controllers\Admin\Absensi\AbsensiPulangController;
use App\Http\Controllers\Admin\Absensi\SesiPulangController;
use App\Http\Controllers\Admin\Absensi\JadwalPulangController;


Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/account-update', [AuthController::class, 'updateProfile']);
});

Route::post(
    '/pendaftaran-siswa',
    [DataDiriPendaftarController::class, 'store']
)->middleware([
            'pendaftaran',
            'throttle:5,20'
        ]);

Route::get(
    '/status-pendaftaran',
    [PengaturanController::class, 'status']
);

// Admin Routes
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard/kalkulasi-users', [DashboardController::class, 'kalkulasiUsers']);
    Route::get('/dashboard/kalkulasi-jenjang', [DashboardController::class, 'kalkulasiJenjang']);
    Route::get('/dashboard/rekap-kategori', [DashboardController::class, 'rekapKategori']);
    Route::get('/dashboard/kalkulasi-data-siswa', [DashboardController::class, 'kalkulasiDataSiswa']);

    // Panel Settings
    Route::get('/panel', [PanelController::class, 'index']);
    Route::put('/panel/update-settings/{id}', [PanelController::class, 'updateSettings']);

    //Users Manage
    Route::get('/users/get-users', [UsersController::class, 'index']);
    Route::put('/users/update-user/{id}', [UsersController::class, 'update']);
    Route::delete('/users/delete-user/{id}', [UsersController::class, 'destroy']);
    Route::post('/users/create-user', [UsersController::class, 'store']);
    Route::get('/users/get-username', [UsersController::class, 'getGuruUsernames']);

    //Data Diri
    Route::get('/data-diri/getall-data-diri', [DatadirisController::class, 'index']);
    Route::put('/data-diri/update-data/{id}', [DatadirisController::class, 'update']);
    Route::delete('/data-diri/delete/{id}', [DataDirisController::class, 'destroy']);
    Route::post('/data-diri/create-data', [DataDirisController::class, 'storeByAdmin']);

    // Sesi
    Route::get('/sesi/get-allsesi', [SesiController::class, 'index']);
    Route::post('/sesi/create-sesi', [SesiController::class, 'store']);
    Route::get('/sesi/list-namaguru', [SesiController::class, 'namagurulist']);
    Route::put('/sesi/update-sesi/{id}', [SesiController::class, 'update']);
    Route::delete('/sesi/delete-sesi/{id}', [SesiController::class, 'destroy']);
    Route::get('/sesi/get-absensi', [SesiController::class, 'getAbsensi']);
    Route::get('/sesi/kal-absensi', [SesiController::class, 'kalAbsensi']);

    // Jadwal
    Route::get('/jadwal/get-alljadwal', [JadwalController::class, 'index']);
    Route::get('/jadwal/buat-jadwal-hari-ini', [JadwalController::class, 'buatJadwalHariIni']);
    Route::get('/jadwal/libur-hari-ini', [JadwalController::class, 'liburHariIni']);
    Route::get('/jadwal/hapus-jadwal', [JadwalController::class, 'hapusJadwal']);
    Route::get('/jadwal/edit-status/{id}/{status}', [JadwalController::class, 'editStatusJadwal']);

    // Periode
    Route::get('/periode/get-all', [PeriodeController::class, 'index']);

    //Absensi
    Route::get('/absensi/get-all', [AbsensiController::class, 'index']);
    Route::get('/absensi/export', [AbsensiController::class, 'export']);
    Route::get('/absensi/cetak', [AbsensiController::class, 'cetakAbsensi']);

    //pengaturan
    Route::get('/pengaturan/status-pendaftaran', [PengaturanController::class, 'status']);
    Route::put('/pengaturan/update-status', [PengaturanController::class, 'updateStatus']);
    Route::post('/pengaturan/toggle-status', [PengaturanController::class, 'toggle']);

    //data diri siswa
    Route::get('/data-diri-siswa/{jenjang}', [DataDiriSiswaController::class, 'index']);
    Route::put('/data-diri-siswa/update/{id}', [DataDiriSiswaController::class, 'update']);
    Route::post('/data-diri-siswa/create', [DataDiriSiswaController::class, 'store']);
    Route::delete('/data-diri-siswa/delete/{id}', [DataDiriSiswaController::class, 'destroy']);
    Route::post('/data-diri-siswa/kembalikan/{id}', [DataDiriSiswaController::class, 'kembalikanKePendaftar']);
    Route::get('/data-diri-siswa/cetak-pdf/{id}', [DataDiriSiswaController::class, 'cetakPDF']);
    Route::post('/data-diri-siswa/cetak-banyak', [DataDiriSiswaController::class, 'cetakBanyak']);

    //data diri pendaftar
    Route::get('/data-diri-pendaftar/get-all', [DataDiriPendaftarController::class, 'index']);
    Route::put('/data-diri-pendaftar/update/{id}', [DataDiriPendaftarController::class, 'update']);
    Route::delete('/data-diri-pendaftar/delete/{id}', [DataDiriPendaftarController::class, 'destroy']);

    //tahun ajaran
    Route::get('/tahun-ajaran/get-all', [TahunAjaranController::class, 'index']);
    Route::get('/tahun-ajaran/get-all-2', [TahunAjaranController::class, 'index2']);
    Route::post('/tahun-ajaran/create', [TahunAjaranController::class, 'store']);
    Route::put('/tahun-ajaran/update/{id}', [TahunAjaranController::class, 'update']);
    Route::delete('/tahun-ajaran/delete/{id}', [TahunAjaranController::class, 'destroy']);
    Route::patch('/tahun-ajaran/{id}/toggle-aktif', [TahunAjaranController::class, 'toggleAktif']);

    // Slip Gaji
    Route::get('/slip-gaji', [SlipGajiController::class, 'index']);
    Route::get('/slip-gaji/{id}', [SlipGajiController::class, 'show']);
    Route::put('/slip-gaji/update/{id}', [SlipGajiController::class, 'update']);
    Route::patch('/slip-gaji/status/{id}', [SlipGajiController::class, 'updateStatus']);
    Route::delete('/slip-gaji/delete/{id}', [SlipGajiController::class, 'destroy']);
    Route::get('/slip-gaji/{id}/cetak', [SlipGajiController::class, 'cetak']);

    // Absensi Pulang
// Absensi Pulang
    Route::get('/absensi-pulang/get-all', [AbsensiPulangController::class, 'index']);
    Route::get('/absensi-pulang/cetak', [AbsensiPulangController::class, 'cetakAbsensi']);
    Route::get('/absensi-pulang/detail/{id}', [AbsensiPulangController::class, 'show']);
    // Route::post('/absensi-pulang/create', [AbsensiPulangController::class, 'store']);
    // Route::put('/absensi-pulang/update/{id}', [AbsensiPulangController::class, 'update']);
    // Route::delete('/absensi-pulang/delete/{id}', [AbsensiPulangController::class, 'destroy']);

    //sesi pulang
    Route::get('/sesi-pulang/get-all', [SesiPulangController::class, 'index']);
    Route::post('/sesi-pulang/create', [SesiPulangController::class, 'store']);
    Route::get('/sesi-pulang/detail/{id}', [SesiPulangController::class, 'show']);
    Route::put('/sesi-pulang/update/{id}', [SesiPulangController::class, 'update']);
    Route::delete('/sesi-pulang/delete/{id}', [SesiPulangController::class, 'destroy']);

    //jadwal pulang
    Route::get('/jadwal-pulang/get-all', [JadwalPulangController::class, 'index']);
    Route::post('/jadwal-pulang/create', [JadwalPulangController::class, 'store']);
    Route::get('/jadwal-pulang/detail/{id}', [JadwalPulangController::class, 'show']);
    Route::put('/jadwal-pulang/update/{id}', [JadwalPulangController::class, 'update']);
    Route::delete('/jadwal-pulang/delete/{id}', [JadwalPulangController::class, 'destroy']);
    Route::put('/jadwal-pulang/edit-status/{id}/{status}', [JadwalPulangController::class, 'editStatusJadwal']);
    Route::get('/jadwal-pulang/buat-jadwal-hari-ini', [JadwalPulangController::class, 'buatJadwalHariIni']);
    Route::get('/jadwal-pulang/hapus-jadwal', [JadwalPulangController::class, 'hapusJadwal']);
});

// Guru Routes
Route::middleware(['auth:sanctum', 'role:guru'])->prefix('guru')->group(function () {
    // Jadwal Guru
    Route::get('/jadwal', [JadwalGuruController::class, 'index']);
    Route::get('/jadwal/absen/{id}', [JadwalGuruController::class, 'statusAbsen']);

    //Data Diri Guru
    Route::get('/data-diri/get-data-diri', [DataDiriGuruController::class, 'showMyDataDiri']);
    Route::post('/data-diri/create-data-diri', [DataDiriGuruController::class, 'createDataDiri']);
    Route::put('/data-diri/update', [DataDiriGuruController::class, 'updateDataDiri']);

    // Absensi
    Route::post('/absen', [AbsensController::class, 'absen']);

    // Log Absensi
    Route::get('/log-absensi', [GetDataController::class, 'logAbsensi']);

    //  Slip Gaji
    Route::get('/slip-gaji', [SlipGajiGuruController::class, 'index']);
    Route::get('/slip-gaji/{id}', [SlipGajiGuruController::class, 'show']);
    Route::put('/slip-gaji/update/{id}', [SlipGajiGuruController::class, 'update']);
    Route::delete('/slip-gaji/delete/{id}', [SlipGajiGuruController::class, 'destroy']);
    Route::post('/slip-gaji/create', [SlipGajiGuruController::class, 'store']);
    Route::get('/slip-gaji/{id}/cetak', [SlipGajiGuruController::class, 'cetakGuru']);

    // Absensi Pulang
    Route::post('/absensi-pulang/absen', [
        AbsensPulangController::class,
        'absen'
    ]);

    // Jadwal Pulang
    Route::get('/jadwal-pulang', [
        JadwalPulangGuruController::class,
        'index',
    ]);

    Route::get('/jadwal-pulang/absen/{id}', [
        JadwalPulangGuruController::class,
        'status',
    ]);
});
