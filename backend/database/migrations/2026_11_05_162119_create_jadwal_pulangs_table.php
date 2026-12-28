<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pulangs', function (Blueprint $table) {
            $table->id();

            $table->string('token')->unique();

            $table->enum('status_jadwal', [
                'belum_mulai',
                'dimulai',
                'selesai',
            ])->default('belum_mulai');

            $table->foreignId('sesi_pulang_id')
                ->constrained('sesi_pulangs')
                ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pulangs');
    }
};
