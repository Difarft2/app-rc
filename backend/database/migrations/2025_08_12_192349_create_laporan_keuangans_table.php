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
        Schema::create('laporan_keuangans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_diri_id');
            $table->decimal('saldo_absen', 10, 2)->default(0);
            $table->decimal('saldo_tambahan', 10, 2)->default(0);
            $table->decimal('saldo_ahir', 10, 2)->default(0);
            $table->string('catatan')->nullable();
            $table->timestamps();

            $table->foreign('data_diri_id')->references('id')->on('data_diris')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_keuangans');
    }
};
