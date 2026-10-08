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
        Schema::create('log_transaksis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_diri_id');
            $table->date('tanggal_transaksi');
            $table->string('asal_transaksi')->nullable();
            $table->string('keterangan')->nullable();
            $table->decimal('nominal', 10, 2)->default(0);
            $table->timestamps();

            $table->foreign('data_diri_id')->references('id')->on('data_diris')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_transaksis');
    }
};
