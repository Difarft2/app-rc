<?php

namespace App\Console\Commands;

use App\Services\RekapKategoriService;
use Illuminate\Console\Command;

class GenerateRekapKategori extends Command
{
    /**
     * Nama dan signature dari Artisan command.
     */
    protected $signature = 'rekap:generate';

    /**
     * Deskripsi dari Artisan command.
     */
    protected $description = 'Generate ulang rekap kategori siswa aktif';

    /**
     * Menjalankan Artisan command.
     */
    public function handle(RekapKategoriService $rekapService): int
    {
        $this->info('Memulai generate rekap kategori...');

        $rekapService->generate();

        $this->info('Rekap kategori berhasil dibuat.');

        return self::SUCCESS;
    }
}
