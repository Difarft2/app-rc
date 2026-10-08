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
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->string('token')->unique();
            $table->enum('status_jadwal', ['belum_mulai', 'dimulai', 'libur', 'selesai'])->default('belum_mulai');

            // Foreign key ke tabel sesi
            $table->unsignedBigInteger('sesi_id');
            $table->foreign('sesi_id')
                  ->references('id')->on('sesi')
                  ->onDelete('cascade'); // jika sesi dihapus, jadwal terkait ikut terhapus

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
