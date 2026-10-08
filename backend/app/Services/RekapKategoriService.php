<?php

namespace App\Services;

use App\Models\DataDiriSiswa;
use App\Models\RekapKategori;
use Illuminate\Support\Facades\DB;

class RekapKategoriService
{
    /**
     * Menentukan apakah siswa memenuhi syarat untuk masuk
     * ke dalam rekap kategori.
     *
     * Syarat:
     * - Status siswa harus valid.
     * - Tahun ajaran siswa harus aktif.
     */
    private function bolehDirekap(DataDiriSiswa $siswa): bool
    {
        return $siswa->status === 'valid'
            && $siswa->tahunAjaran !== null
            && $siswa->tahunAjaran->aktif === true;
    }

    /**
     * Menambahkan siswa ke dalam rekap kategori.
     *
     * Siswa hanya ditambahkan jika statusnya valid
     * dan tahun ajarannya sedang aktif.
     */
    public function tambah(DataDiriSiswa $siswa): void
    {
        if (!$this->bolehDirekap($siswa)) {
            return;
        }

        foreach ($siswa->jenjang ?? [] as $kategori) {

            // Abaikan kategori yang kosong.
            if (empty($kategori)) {
                continue;
            }

            RekapKategori::updateOrCreate(
                [
                    'kategori' => $kategori,
                ],
                [
                    'jumlah' => DB::raw('jumlah + 1'),
                ]
            );
        }
    }

    /**
     * Mengurangi siswa dari rekap kategori.
     *
     * Digunakan ketika siswa yang sebelumnya masuk rekap
     * menjadi tidak memenuhi syarat.
     */
    public function kurangi(DataDiriSiswa $siswa): void
    {
        foreach ($siswa->jenjang ?? [] as $kategori) {

            // Abaikan kategori yang kosong.
            if (empty($kategori)) {
                continue;
            }

            RekapKategori::where('kategori', $kategori)
                ->where('jumlah', '>', 0)
                ->decrement('jumlah');
        }
    }

    /**
     * Menghapus dan membangun ulang seluruh rekap kategori.
     *
     * Hanya siswa dengan:
     * - status = valid
     * - tahun ajaran aktif
     *
     * yang akan dihitung.
     */
    public function generate(): void
    {
        DB::transaction(function () {

            $rekap = [];

            DataDiriSiswa::query()
                ->where('status', 'valid')
                ->whereHas('tahunAjaran', function ($query) {
                    $query->where('aktif', true);
                })
                ->chunkById(1000, function ($siswas) use (&$rekap) {

                    foreach ($siswas as $siswa) {

                        foreach ($siswa->jenjang ?? [] as $kategori) {

                            // Abaikan kategori kosong.
                            if (empty($kategori)) {
                                continue;
                            }

                            if (!isset($rekap[$kategori])) {
                                $rekap[$kategori] = 0;
                            }

                            $rekap[$kategori]++;
                        }
                    }
                });

            // Hapus seluruh rekap lama.
            RekapKategori::query()->delete();

            // Simpan hasil rekap terbaru.
            foreach ($rekap as $kategori => $jumlah) {

                RekapKategori::create([
                    'kategori' => $kategori,
                    'jumlah' => $jumlah,
                ]);
            }
        });
    }
}
