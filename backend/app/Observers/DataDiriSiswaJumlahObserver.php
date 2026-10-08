<?php

namespace App\Observers;

use App\Models\DataDiriSiswa;
use App\Services\RekapDataSiswaService;

class DataDiriSiswaJumlahObserver
{
    /**
     * Dipanggil setelah data siswa dibuat.
     */
    public function created(DataDiriSiswa $siswa): void
    {
        app(RekapDataSiswaService::class)->generate();
    }

    /**
     * Dipanggil setelah data siswa diperbarui.
     */
    public function updated(DataDiriSiswa $siswa): void
    {
        app(RekapDataSiswaService::class)->generate();
    }

    /**
     * Dipanggil setelah data siswa dihapus.
     */
    public function deleted(DataDiriSiswa $siswa): void
    {
        app(RekapDataSiswaService::class)->generate();
    }
}
