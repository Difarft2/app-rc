<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('data_diri_pendaftar', function (Blueprint $table) {
            $table->id();

            $table->string('nama_unit');
            $table->string('nama_lengkap');
            $table->string('nama_panggilan')->nullable();

            $table->text('alamat')->nullable();
            $table->string('telepon', 20)->nullable();

            $table->string('kelas')->nullable();
            $table->enum('jenjang', ['TK', 'SD', 'SMP']);
            $table->unsignedTinyInteger('usia')->nullable();
            $table->string('sekolah')->nullable();

            $table->unsignedTinyInteger('anak_ke')->nullable();

            $table->string('nama_orang_tua')->nullable();
            $table->string('pekerjaan_orang_tua')->nullable();

            $table->string('ayah')->nullable();
            $table->string('ibu')->nullable();

            $table->text('kursus_yang_pernah_diikuti')->nullable();
            $table->text('kesulitan_belajar_anak')->nullable();
            $table->text('gaya_belajar_anak')->nullable();

            // Status Validasi
            $table->enum('status', ['valid', 'belum_valid'])
                  ->default('belum_valid');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_diri_pendaftar');
    }
};