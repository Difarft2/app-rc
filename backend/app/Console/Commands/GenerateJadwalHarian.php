<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Sesi;
use App\Models\Jadwal;
use App\Models\SesiPulang;
use App\Models\JadwalPulang;
use Illuminate\Support\Facades\DB;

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

        $sesiMasuk = Sesi::where('hari', $hariIni)->get();
        $sesiPulang = SesiPulang::where('hari', $hariIni)->get();

        if ($sesiMasuk->isEmpty() && $sesiPulang->isEmpty()) {
            $this->info("Tidak ada sesi masuk maupun pulang untuk hari {$hariIni}.");

            return Command::SUCCESS;
        }

        DB::transaction(function () use ($sesiMasuk, $sesiPulang) {
            Jadwal::query()->delete();
            JadwalPulang::query()->delete();

            foreach ($sesiMasuk as $sesi) {
                Jadwal::create([
                    'sesi_id' => $sesi->id,
                    'token' => bin2hex(random_bytes(16)),
                    'status_jadwal' => 'belum_mulai',
                ]);
            }

            foreach ($sesiPulang as $sesi) {
                JadwalPulang::create([
                    'sesi_pulang_id' => $sesi->id,
                    'token' => bin2hex(random_bytes(16)),
                    'status_jadwal' => 'belum_mulai',
                ]);
            }
        });

        $this->info("Generate jadwal hari {$hariIni} berhasil.");
        $this->info("Total jadwal masuk: {$sesiMasuk->count()}");
        $this->info("Total jadwal pulang: {$sesiPulang->count()}");

        return Command::SUCCESS;
    }
}
