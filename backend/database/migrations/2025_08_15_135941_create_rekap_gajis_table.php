<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('rekap_gajis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_diri_id');
            $table->date('bulan_tahun');
            $table->date('tanggal_awal');
            $table->date('tanggal_ahir');
            $table->integer('terlambat')->default(0);
            $table->integer('tepat_waktu')->default(0);
            $table->integer('uang_transport')->default(0);
            $table->integer('uang_makan')->default(0);
            $table->integer('libur')->default(0);
            $table->text('persen_terlambat')->nullable();
            $table->decimal('gaji_pokok', 10, 2)->default(0);
            $table->decimal('mengaji', 10, 2)->default(0);
            $table->decimal('tunjangan_guru', 10, 2)->default(0);
            $table->decimal('manajemen', 10, 2)->default(0);
            $table->decimal('rapat', 10, 2)->default(0);
            $table->integer('jumlah_anak')->default(0);
            $table->integer('pertemuan')->default(0);
            $table->decimal('total_ta', 10, 2)->default(0);
            $table->integer('jumlah_1_5')->default(0);
            $table->integer('jumlah_6')->default(0);
            $table->decimal('uang_soal_15', 10, 2)->default(0);
            $table->decimal('uang_soal_6', 10, 2)->default(0);
            $table->decimal('total_ts', 10, 2)->default(0);
            $table->decimal('gaji_tambahan', 10, 2)->default(0);
            $table->decimal('gaji_bersih', 10, 2)->default(0);
            $table->decimal('uang_tunjangan', 10, 2)->default(0);
            $table->decimal('uang_anak', 10, 2)->default(0);
            $table->decimal('uang_satuan_transport', 10, 2)->default(0);
            $table->decimal('uang_satuan_makan', 10, 2)->default(0);
            $table->timestamps();

            $table->foreign('data_diri_id')
                  ->references('id')
                  ->on('data_diris')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekap_gajis');
    }
};
