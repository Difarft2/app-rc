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
        Schema::create('kal_absensis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_diri_id');
            $table->integer('terlambat')->default(0);
            $table->integer('tepat_waktu')->default(0);
            $table->integer('libur')->default(0);
            $table->integer('uang_makan')->default(0);
            $table->integer('uang_transport')->default(0);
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
        Schema::dropIfExists('kal_absensis');
    }
};
