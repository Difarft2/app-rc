<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('slip_gajis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('data_diri_id')->constrained()->cascadeOnDelete();

            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');

            /*
            |--------------------------------------------------------------------------
            | TUNJANGAN
            |--------------------------------------------------------------------------
            */

            $table->decimal('uang_makan', 10, 2)->default(0);
            $table->decimal('uang_makan_malam', 10, 2)->default(0);
            $table->decimal('uang_transport_tunjangan', 10, 2)->default(0);

            $table->unsignedInteger('pembuatan_soal_kelas_6_jumlah')->default(0);
            $table->decimal('pembuatan_soal_kelas_6_nominal', 10, 2)->default(0);
            $table->decimal('pembuatan_soal_kelas_6_total', 10, 2)->default(0);

            $table->unsignedInteger('pembuatan_soal_kelas_1_5_jumlah')->default(0);
            $table->decimal('pembuatan_soal_kelas_1_5_nominal', 10, 2)->default(0);
            $table->decimal('pembuatan_soal_kelas_1_5_total', 10, 2)->default(0);

            $table->unsignedInteger('tambahan_anak_jumlah')->default(0);
            $table->decimal('tambahan_anak_nominal', 10, 2)->default(0);
            $table->decimal('tambahan_anak_total', 10, 2)->default(0);

            $table->decimal('tunjangan_lain', 10, 2)->default(0);
            $table->decimal('honor_rapat', 10, 2)->default(0);

            $table->decimal('total_gaji_tunjangan', 10, 2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | GAJI POKOK
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('gaji_pokok_jumlah')->default(0);
            $table->decimal('gaji_pokok_nominal', 10, 2)->default(0);
            $table->decimal('gaji_pokok_total', 10, 2)->default(0);

            $table->decimal('gaji_pokok_malam', 10, 2)->default(0);
            $table->decimal('gaji_mengaji', 10, 2)->default(0);

            $table->unsignedInteger('ganti_guru_jumlah')->default(0);
            $table->decimal('ganti_guru_nominal', 10, 2)->default(0);
            $table->decimal('ganti_guru_total', 10, 2)->default(0);

            $table->decimal('total_gaji_pokok', 10, 2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | PENDAPATAN LAIN
            |--------------------------------------------------------------------------
            */

            $table->decimal('pendapatan_lain_1_nominal', 10, 2)->default(0);
            $table->string('pendapatan_lain_1_keterangan')->nullable();

            $table->decimal('pendapatan_lain_2_nominal', 10, 2)->default(0);
            $table->string('pendapatan_lain_2_keterangan')->nullable();

            $table->decimal('total_pendapatan_lain', 10, 2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | POTONGAN
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('izin_jumlah')->default(0);
            $table->decimal('izin_nominal', 10, 2)->default(0);
            $table->decimal('izin_total', 10, 2)->default(0);

            $table->unsignedInteger('mengaji_umi_jumlah')->default(0);
            $table->decimal('mengaji_umi_nominal', 10, 2)->default(0);
            $table->decimal('mengaji_umi_total', 10, 2)->default(0);

            $table->decimal('taawun_nominal', 10, 2)->default(0);
            $table->string('taawun_keterangan')->nullable();

            $table->decimal('transport_tunjangan_izin', 10, 2)->default(0);

            $table->decimal('potongan_lain_nominal', 10, 2)->default(0);
            $table->string('potongan_lain_keterangan')->nullable();

            $table->decimal('total_potongan', 10, 2)->default(0);

            /*
            |--------------------------------------------------------------------------
            | TOTAL
            |--------------------------------------------------------------------------
            */

            $table->decimal('gaji_bersih', 10, 2)->default(0);

            $table->enum('status', [
                'dilaporkan',
                'disetujui',
            ])->default('dilaporkan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slip_gajis');
    }
};
