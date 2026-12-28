<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi_pulangs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_pulang_id')
                ->constrained('jadwal_pulangs')
                ->cascadeOnDelete();

            $table->foreignId('sesi_pulang_id')
                ->constrained('sesi_pulangs')
                ->cascadeOnDelete();

            $table->foreignId('data_diri_id')
                ->constrained('data_diris')
                ->cascadeOnDelete();

            $table->foreignId('periode_id')
                ->constrained('periodes')
                ->restrictOnDelete();

            $table->timestamp('waktu_absen')->nullable();

            $table->enum('status_absen', [
                'absen',
                'tidak_absen',
            ])->default('tidak_absen');

            $table->decimal('posisi_gl', 10, 7)->nullable();
            $table->decimal('posisi_gb', 10, 7)->nullable();

            $table->text('lokasi_absen')->nullable();

            $table->timestamps();

            $table->unique([
                'jadwal_pulang_id',
                'data_diri_id',
            ], 'absensi_pulang_jadwal_data_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_pulangs');
    }
};
