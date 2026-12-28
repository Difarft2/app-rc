<?php

namespace App\\Console\\Commands;

use Illuminate\\Console\\Command;
use Carbon\\Carbon;
use App\\Models\\Sesi;
use App\\Models\\Jadwal;
use App\\Models\\SesiPulang;
use App\\Models\\JadwalPulang;
use Illuminate\\Support\\Facades\\DB;

class GenerateJadwalHarian extends Command
{
    protected $signature = 'jadwal:generate';

    protected $description = 'Generate jadwal masuk dan pulang berdasarkan sesi hari ini';

    public function handle()
    {
        $hariIni = ucfirst(
            Carbon::now()
                ->locale('id')
                ->dayName
        );

        $tanggalHariIni = Carbon::today();

        $sesiMasuk = Sesi::where('hari', $hariIni)->get();
        $sesiPulang = SesiPulang::where('hari', $hariIni)->get();

        if ($sesiMasuk->isEmpty() && $sesiPulang->isEmpty()) {
            $this->info("Tidak ada sesi masuk maupun pulang untuk hari {$hariIni}.");

            return Command::SUCCESS;
        }

        $jadwalMasukDibuat = 0;
        $jadwalPulangDibuat = 0;

        DB::transaction(function () use (
            $sesiMasuk,
            $sesiPulang,
            $tanggalHariIni,
            &$jadwalMasukDibuat,
            &$jadwalPulangDibuat
        ) {
            // created_at dipakai sebagai penanda tanggal karena skema jadwal
            // saat ini belum memiliki kolom tanggal khusus.
            foreach ($sesiMasuk as $sesi) {
                $sudahAda = Jadwal::where('sesi_id', $sesi->id)
                    ->whereDate('created_at', $tanggalHariIni)
                    ->exists();

                if ($sudahAda) {
                    continue;
                }

                Jadwal::create([
                    'sesi_id' => $sesi->id,
                    'token' => bin2hex(random_bytes(16)),
                    'status_jadwal' => 'belum_mulai',
                ]);

                $jadwalMasukDibuat++;
            }

            foreach ($sesiPulang as $sesi) {
                $sudahAda = JadwalPulang::where('sesi_pulang_id', $sesi->id)
                    ->whereDate('created_at', $tanggalHariIni)
                    ->exists();

                if ($sudahAda) {
                    continue;
                }

                JadwalPulang::create([
                    'sesi_pulang_id' => $sesi->id,
                    'token' => bin2hex(random_bytes(16)),
                    'status_jadwal' => 'belum_mulai',
                ]);

                $jadwalPulangDibuat++;
            }
        });

        $this->info("Generate jadwal hari {$hariIni} selesai.");
        $this->info("Jadwal masuk baru: {$jadwalMasukDibuat}");
        $this->info("Jadwal pulang baru: {$jadwalPulangDibuat}");
        $this->info('Jadwal dan riwayat hari sebelumnya tetap dipertahankan.');

        return Command::SUCCESS;
    }
}
