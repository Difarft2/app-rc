<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Sesi;
use App\Models\Jadwal;
use Illuminate\Support\Facades\DB;

class GenerateJadwalHarian extends Command
{
    protected $signature = 'jadwal:generate';

    protected $description = 'Generate jadwal harian berdasarkan sesi hari ini';

    public function handle()
    {
        // Gunakan timezone Indonesia
        $hariIni = ucfirst(
            Carbon::now('Asia/Jakarta')
                ->locale('id')
                ->dayName
        );

        // Ambil sesi sesuai hari ini
        $sesi = Sesi::where('hari', $hariIni)->get();

        if ($sesi->isEmpty()) {
            $this->info("Tidak ada sesi untuk hari {$hariIni}.");

            return Command::SUCCESS;
        }

        DB::transaction(function () use ($sesi) {

            // Hapus jadwal lama
            Jadwal::query()->delete();

            // Buat jadwal baru
            foreach ($sesi as $s) {
                Jadwal::create([
                    'sesi_id' => $s->id,
                    'token' => bin2hex(random_bytes(16)),
                    'status_jadwal' => 'belum_mulai',
                ]);
            }
        });

        $this->info(
            "Jadwal hari {$hariIni} berhasil dibuat. Total: {$sesi->count()} jadwal."
        );

        return Command::SUCCESS;
    }
}
