<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RekapDataSiswaService;

class GenerateRekapDataSiswa extends Command
{
    /**
     * Nama dan signature command.
     */
    protected $signature = 'rekap:data-siswa';

    /**
     * Deskripsi command.
     */
    protected $description = 'Generate rekap jumlah data pendaftar dan siswa';

    /**
     * Menjalankan proses generate rekap.
     */
    public function handle(RekapDataSiswaService $service): int
    {
        $this->info('Generate rekap data siswa...');

        $service->generate();

        $this->info('Rekap data siswa berhasil dibuat.');

        return self::SUCCESS;
    }
}
