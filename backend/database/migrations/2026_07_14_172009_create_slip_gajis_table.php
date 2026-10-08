<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('slip_gajis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('data_diri_id')
                ->constrained('data_diris')
                ->cascadeOnDelete();

            // Periode
            $table->unsignedTinyInteger('bulan');
            $table->year('tahun');

            // Penghasilan
            $table->decimal('gaji_pokok_absensi', 10, 2)->default(0);
            $table->decimal('tunjangan_uang_makan', 10, 2)->default(0);
            $table->decimal('tunjangan_uang_transport', 10, 2)->default(0);
            $table->decimal('tunjangan_pembuatan_soal', 10, 2)->default(0);

            // Tabungan
            $table->decimal('tabungan', 10, 2)->default(0);

            // Lain-lain 1
            $table->string('lain_lain_1_keterangan')->nullable();
            $table->decimal('lain_lain_1_nominal', 10, 2)->default(0);

            // Total Penghasilan
            $table->decimal('penghasilan_pokok', 10, 2)->default(0);

            // Potongan
            $table->decimal('potongan', 10, 2)->default(0);

            // Gaji Mengaji
            $table->decimal('gaji_mengaji', 10, 2)->default(0);

            // Lain-lain 2
            $table->string('lain_lain_2_keterangan')->nullable();
            $table->decimal('lain_lain_2_nominal', 10, 2)->default(0);

            // Total Bersih
            $table->decimal('penghasilan_bersih', 10, 2)->default(0);

            // Status Slip Gaji
            $table->enum('status', [
                'dilaporkan',
                'disetujui'
            ])->default('dilaporkan');

            $table->timestamps();

            // Satu guru hanya boleh memiliki satu slip gaji
            // pada bulan dan tahun yang sama
            $table->unique(['data_diri_id', 'bulan', 'tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slip_gajis');
    }
};
