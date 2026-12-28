<?php

namespace App\Console\Commands;

use App\Models\SettingApps;
use Illuminate\Console\Command;
use App\Models\Jadwal;
use App\Models\JadwalPulang;
use App\Models\Absensi;
use App\Models\AbsensiPulang;
use App\Helpers\PeriodeHelper;
use Carbon\Carbon;

class UpdateStatusSesi extends Command
{
    protected $signature = 'app:update-status-sesi';

    protected $description = 'Update status jadwal dari belum_mulai ke dimulai lalu ke selesai dan membuat absensi tidak_absen otomatis untuk guru SD';

    public function handle()
    {
        // AMBIL SETTING

        $setting = SettingApps::first();

        $toleransi_awal = (int) (
            $setting->toleransi_awal ?? 0
        );

        // Waktu sekarang
        $now = Carbon::now()->format('H:i:s');

        $updatedCount = 0;

        // AMBIL SEMUA JADWAL

        $jadwals = Jadwal::with('sesi.dataDiri')
            ->where('status_jadwal', '!=', 'libur')
            ->get();

        foreach ($jadwals as $jadwal) {

            // Pastikan ada sesi
            if (!$jadwal->sesi) {
                continue;
            }

            // JAM MULAI SESI

            $jamMulai = Carbon::parse(
                $jadwal->sesi->jam_mulai
            );

            // Lama sesi dalam menit
            $lamaSesi = (int) $jadwal->sesi->lama_sesi;

            // Jam mulai dikurangi toleransi awal
            $jamMulaiDenganToleransi = $jamMulai
                ->copy()
                ->subMinutes($toleransi_awal);

            // Jam selesai sesi
            $jamSelesai = $jamMulai
                ->copy()
                ->addMinutes($lamaSesi);

            // Waktu sekarang
            $nowTime = Carbon::createFromFormat(
                'H:i:s',
                $now
            );

            // BELUM MULAI → DIMULAI

            if (
                $jadwal->status_jadwal === 'belum_mulai'
                && $nowTime->greaterThanOrEqualTo(
                    $jamMulaiDenganToleransi
                )
            ) {

                $jadwal->status_jadwal = 'dimulai';

                $jadwal->save();

                $updatedCount++;

                // $this->info(
                //     "Jadwal ID {$jadwal->id} dimulai"
                // );
            }

            // DIMULAI → SELESAI

            if (
                $jadwal->status_jadwal === 'dimulai'
                && $nowTime->greaterThanOrEqualTo(
                    $jamSelesai
                )
            ) {

                // Ubah status menjadi selesai
                $jadwal->status_jadwal = 'selesai';

                $jadwal->save();

                $updatedCount++;

                // BUAT ABSENSI OTOMATIS
                // KHUSUS GURU SD

                $this->buatAbsensiTidakAbsen($jadwal);

                $this->info(
                    "Jadwal ID {$jadwal->id} selesai"
                );
            }
        }

        // $this->info(
        //     "{$updatedCount} jadwal berhasil diupdate."
        // );

        $this->updateStatusJadwalPulang($toleransi_awal);

        return Command::SUCCESS;
    }

    /**
     * Siklus jadwal pulang mengikuti pola jadwal masuk, tetapi durasinya
     * berasal dari sesi_pulangs.lama_sesi dan dihitung dari dimulai_pada.
     */
    private function updateStatusJadwalPulang(int $toleransiAwal): void
    {
        $now = Carbon::now();
        $jadwals = JadwalPulang::with('sesiPulang.dataDiri')
            ->whereDate('created_at', Carbon::today())
            ->whereIn('status_jadwal', ['belum_mulai', 'dimulai'])
            ->get();

        foreach ($jadwals as $jadwal) {
            $sesi = $jadwal->sesiPulang;

            if (!$sesi) {
                continue;
            }

            $jamMulai = Carbon::today()->setTimeFromTimeString((string) $sesi->jam_mulai);
            $mulaiOtomatis = $jamMulai->copy()->subMinutes($toleransiAwal);

            if (
                $jadwal->status_jadwal === 'belum_mulai' &&
                $now->greaterThanOrEqualTo($mulaiOtomatis)
            ) {
                $jadwal->update([
                    'status_jadwal' => 'dimulai',
                    'dimulai_pada' => $now,
                ]);
            }

            if ($jadwal->status_jadwal !== 'dimulai') {
                continue;
            }

            $waktuMulai = $jadwal->dimulai_pada;

            // Backfill aman untuk jadwal dimulai sebelum kolom dimulai_pada tersedia.
            if (!$waktuMulai) {
                $waktuMulai = $jamMulai;
                $jadwal->update(['dimulai_pada' => $waktuMulai]);
            }

            $waktuSelesai = $waktuMulai->copy()->addMinutes(max(1, (int) $sesi->lama_sesi));

            if ($now->greaterThanOrEqualTo($waktuSelesai)) {
                $jadwal->update(['status_jadwal' => 'selesai']);

                $dataDiri = $sesi->dataDiri;
                if (!$dataDiri) {
                    continue;
                }

                $periode = PeriodeHelper::getOrCreateCurrentPeriode();

                AbsensiPulang::firstOrCreate(
                    [
                        'jadwal_pulang_id' => $jadwal->id,
                        'data_diri_id' => $dataDiri->id,
                    ],
                    [
                        'sesi_pulang_id' => $sesi->id,
                        'periode_id' => $periode->id,
                        'waktu_absen' => null,
                        'status_absen' => 'tidak_absen',
                    ]
                );
            }
        }
    }


    // BUAT ABSENSI OTOMATIS "TIDAK ABSEN"
    // KHUSUS GURU SD

    private function buatAbsensiTidakAbsen(Jadwal $jadwal)
    {
        $dataDiri = $jadwal->sesi?->dataDiri;

        // Kalau data guru tidak ditemukan
        if (!$dataDiri) {
            return;
        }

        // HANYA UNTUK GURU SD

        if ($dataDiri->jenis_guru !== 'SD') {
            return;
        }

        $today = Carbon::today();

        // CEK APAKAH SUDAH ABSEN

        $sudahAbsen = Absensi::where(
            'jadwal_id',
            $jadwal->id
        )
            ->where(
                'data_diri_id',
                $dataDiri->id
            )
            ->whereDate(
                'waktu_absen',
                $today
            )
            ->exists();

        // Kalau sudah ada absensi,
        // jangan buat absensi lagi
        if ($sudahAbsen) {
            return;
        }

        // AMBIL PERIODE AKTIF

        $periode = PeriodeHelper::getOrCreateCurrentPeriode();

        // BUAT ABSENSI OTOMATIS

        Absensi::create([

            'jadwal_id' => $jadwal->id,
            'sesi_id' => $jadwal->sesi_id,
            'data_diri_id' => $dataDiri->id,
            'periode_id' => $periode->id,
            // Dicatat otomatis oleh sistem
            // ketika sesi selesai
            'waktu_absen' => Carbon::now(),

            // Status khusus
            'status_absen' => 'tidak_absen',

            // Bukan terlambat
            'keterlambatan' => 0,

            // Tidak ada GPS karena
            // absensi dibuat oleh sistem
            'posisi_gl' => null,
            'posisi_gb' => null,

        ]);

        // $this->info(
        //     "Absensi TIDAK ABSEN dibuat otomatis untuk: {$dataDiri->nama_guru}"
        // );
    }
}
