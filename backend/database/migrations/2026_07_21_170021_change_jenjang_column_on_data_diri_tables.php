<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_diri_pendaftar', function (Blueprint $table) {
            $table->string('jenjang', 50)->change();
        });

        Schema::table('data_diri_siswa', function (Blueprint $table) {
            $table->string('jenjang', 50)->change();
        });
    }

    public function down(): void
    {
        Schema::table('data_diri_pendaftar', function (Blueprint $table) {
            $table->string('jenjang')->change();
        });

        Schema::table('data_diri_siswa', function (Blueprint $table) {
            $table->string('jenjang')->change();
        });
    }
};
