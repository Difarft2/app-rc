<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('setting_apps', function (Blueprint $table) {
            $table->id();
            $table->string('nama_setting')->default('global');
            $table->time('jam_masuk');
            $table->integer('toleransi_awal')->default(0); // menit sebelum jam masuk
            $table->integer('toleransi_terlambat')->default(0); // menit setelah jam masuk
            $table->integer('radius_absen')->default(30); // meter
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setting_apps');
    }
};
