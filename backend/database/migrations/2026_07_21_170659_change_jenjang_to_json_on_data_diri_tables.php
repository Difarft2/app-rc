<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah data lama menjadi JSON array
        DB::table('data_diri_pendaftar')
            ->whereNotNull('jenjang')
            ->update([
                'jenjang' => DB::raw("JSON_ARRAY(jenjang)")
            ]);

        DB::table('data_diri_siswa')
            ->whereNotNull('jenjang')
            ->update([
                'jenjang' => DB::raw("JSON_ARRAY(jenjang)")
            ]);

        // Ubah tipe kolom menjadi JSON
        Schema::table('data_diri_pendaftar', function (Blueprint $table) {
            $table->json('jenjang')->change();
        });

        Schema::table('data_diri_siswa', function (Blueprint $table) {
            $table->json('jenjang')->change();
        });
    }

    public function down(): void
    {
        Schema::table('data_diri_pendaftar', function (Blueprint $table) {
            $table->string('jenjang', 50)->change();
        });

        Schema::table('data_diri_siswa', function (Blueprint $table) {
            $table->string('jenjang', 50)->change();
        });
    }
};
