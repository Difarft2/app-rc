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
        Schema::create('tambahan_soals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tambahan_id');
            $table->integer('jumlah_soal_1_5')->default(0);
            $table->integer('jumlah_soal_6')->default(0);
            $table->decimal('jumlah_1_5', 10, 2)->default(0);
            $table->decimal('jumlah_6', 10, 2)->default(0);
            $table->decimal('total_ts', 10, 2)->default(0);
            $table->timestamps();

            $table->foreign('tambahan_id')
                  ->references('id')
                  ->on('tambahan_gajis')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tambahan_soals');
    }
};
