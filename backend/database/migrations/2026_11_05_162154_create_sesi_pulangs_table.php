<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesi_pulangs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('data_diri_id')
                ->constrained('data_diris')
                ->cascadeOnDelete();

            $table->time('jam_mulai');
            $table->string('hari', 20);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesi_pulangs');
    }
};
