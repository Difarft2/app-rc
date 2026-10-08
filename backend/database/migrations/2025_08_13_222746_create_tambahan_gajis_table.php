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
        Schema::create('tambahan_gajis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_diri_id');
            $table->decimal('mengaji', 10, 2)->default(0);
            $table->decimal('tunjangan_guru', 10, 2)->default(0);
            $table->decimal('manajemen', 10, 2)->default(0);
            $table->decimal('rapat', 10, 2)->default(0);
            $table->decimal('total_semua', 10, 2)->default(0);
            $table->timestamps();

            // Relasi ke data_diri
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
        Schema::dropIfExists('tambahan_gajis');
    }
};
