<?php

namespace App\Observers;

use App\Models\TahunAjaran;
use App\Services\RekapKategoriService;
use App\Services\RekapDataSiswaService;

class TahunAjaranObserver
{
    /**
     * Dipanggil setelah tahun ajaran diperbarui.
     */
    public function updated(TahunAjaran $tahunAjaran): void
    {
        /**
         * Jika status aktif berubah,
         * semua rekap yang bergantung pada tahun ajaran
         * harus dihitung ulang.
         */
        if ($tahunAjaran->wasChanged('aktif')) {

            // Rekap kategori/jenjang siswa.
            app(RekapKategoriService::class)->generate();

            // Rekap jumlah siswa aktif/nonaktif.
            app(RekapDataSiswaService::class)->generate();
        }
    }
}
