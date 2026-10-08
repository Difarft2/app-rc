<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('jadwal_id');
            $table->unsignedBigInteger('data_diri_id');
            $table->dateTime('waktu_absen')->nullable();
            $table->enum('status_absen', ['tepat_waktu', 'terlambat', 'tidak_absen'])->default('tepat_waktu');
            $table->integer('keterlambatan')->default(0)->nullable();
            $table->string('posisi_gl')->nullable();
            $table->string('posisi_gb')->nullable();
            $table->timestamps();

            // Foreign keys
            $table->foreign('jadwal_id')->references('id')->on('jadwals')->onDelete('cascade');
            $table->foreign('data_diri_id')->references('id')->on('data_diris')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
