<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_kategori', function (Blueprint $table) {
            $table->id();

            // Nama kategori/jenis yang dihitung
            $table->string('kategori');

            // Jumlah data aktif pada kategori tersebut
            $table->unsignedBigInteger('jumlah')->default(0);

            $table->timestamps();

            // Satu kategori hanya boleh memiliki satu baris rekap
            $table->unique('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_kategori');
    }
};
