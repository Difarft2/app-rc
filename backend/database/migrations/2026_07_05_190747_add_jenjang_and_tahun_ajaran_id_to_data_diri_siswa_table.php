<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_diri_siswa', function (Blueprint $table) {

            $table->string('jenjang')
                  ->nullable()
                  ->after('kelas');

            $table->foreignId('tahun_ajaran_id')
                  ->nullable()
                  ->after('jenjang')
                  ->constrained('tahun_ajarans')
                  ->cascadeOnDelete();

        });
    }

    public function down(): void
    {
        Schema::table('data_diri_siswa', function (Blueprint $table) {

            $table->dropForeign([
                'tahun_ajaran_id'
            ]);

            $table->dropColumn([
                'tahun_ajaran_id',
                'jenjang'
            ]);

        });
    }
};
