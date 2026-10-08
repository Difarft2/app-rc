<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel rekap jumlah data siswa dan pendaftar.
     */
    public function up(): void
    {
        Schema::create('rekap_data_siswa', function (Blueprint $table) {
            $table->id();

            /**
             * Jenis data:
             * - pendaftar
             * - siswa
             */
            $table->string('jenis');

            /**
             * Status tahun ajaran.
             *
             * Untuk pendaftar tidak digunakan sehingga bernilai null.
             * Untuk siswa:
             * - aktif
             * - nonaktif
             */
            $table->string('status_tahun_ajaran')->nullable();

            /**
             * Jumlah data.
             */
            $table->unsignedBigInteger('jumlah')->default(0);

            $table->timestamps();

            /**
             * Satu kombinasi jenis + status tahun ajaran
             * hanya boleh memiliki satu record.
             */
            $table->unique([
                'jenis',
                'status_tahun_ajaran',
            ]);
        });
    }

    /**
     * Menghapus tabel rekap.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_data_siswa');
    }
};
