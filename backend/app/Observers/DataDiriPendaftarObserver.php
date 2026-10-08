<?php

namespace App\Observers;

use App\Models\DataDiriPendaftar;
use App\Services\RekapDataSiswaService;

class DataDiriPendaftarObserver
{
    /**
     * Dipanggil setelah data pendaftar dibuat.
     */
    public function created(DataDiriPendaftar $pendaftar): void
    {
        app(RekapDataSiswaService::class)->generate();
    }

    /**
     * Dipanggil setelah data pendaftar diperbarui.
     */
    public function updated(DataDiriPendaftar $pendaftar): void
    {
        app(RekapDataSiswaService::class)->generate();
    }

    /**
     * Dipanggil setelah data pendaftar dihapus.
     */
    public function deleted(DataDiriPendaftar $pendaftar): void
    {
        app(RekapDataSiswaService::class)->generate();
    }
}
