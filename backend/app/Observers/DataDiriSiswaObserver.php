<?php

namespace App\Observers;

use App\Models\DataDiriSiswa;
use App\Services\RekapKategoriService;

class DataDiriSiswaObserver
{
    /**
     * Service untuk mengelola rekap kategori.
     */
    public function __construct(
        protected RekapKategoriService $rekapService
    ) {}

    /**
     * Dipanggil ketika siswa baru dibuat.
     */
    public function created(DataDiriSiswa $siswa): void
    {
        // Jika siswa langsung aktif,
        // tambahkan ke rekap.
        if ($siswa->status === 'aktif') {
            $this->rekapService->tambah($siswa);
        }
    }

    /**
     * Dipanggil ketika data siswa diperbarui.
     */
    public function updated(DataDiriSiswa $siswa): void
    {
        // Ambil kondisi sebelum perubahan.
        $statusLama = $siswa->getOriginal('status');
        $jenjangLama = $siswa->getOriginal('jenjang');

        // Kondisi setelah perubahan.
        $statusBaru = $siswa->status;
        $jenjangBaru = $siswa->jenjang;

        // Kalau status dan jenjang tidak berubah,
        // tidak ada yang perlu dihitung ulang.
        if (
            $statusLama === $statusBaru &&
            $jenjangLama === $jenjangBaru
        ) {
            return;
        }

        // Kalau sebelumnya aktif,
        // hapus kontribusi data lama dari rekap.
        if ($statusLama === 'aktif') {
            $siswaLama = clone $siswa;

            $siswaLama->status = $statusLama;
            $siswaLama->jenjang = $jenjangLama;

            $this->rekapService->kurangi($siswaLama);
        }

        // Kalau sekarang aktif,
        // masukkan kontribusi data baru ke rekap.
        if ($statusBaru === 'aktif') {
            $this->rekapService->tambah($siswa);
        }
    }

    /**
     * Dipanggil ketika data siswa dihapus.
     */
    public function deleted(DataDiriSiswa $siswa): void
    {
        // Kalau siswa masih aktif saat dihapus,
        // kurangi kontribusinya dari rekap.
        if ($siswa->status === 'aktif') {
            $this->rekapService->kurangi($siswa);
        }
    }
}
