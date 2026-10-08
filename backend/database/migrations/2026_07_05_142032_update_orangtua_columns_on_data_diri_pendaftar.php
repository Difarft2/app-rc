<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_diri_pendaftar', function (Blueprint $table) {

            $table->renameColumn('ayah', 'nama_ayah');
            $table->renameColumn('ibu', 'nama_ibu');

            $table->dropColumn([
                'nama_orang_tua',
                'pekerjaan_orang_tua'
            ]);

            $table->string('pekerjaan_ayah')->nullable();
            $table->string('pekerjaan_ibu')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('data_diri_pendaftar', function (Blueprint $table) {

            $table->renameColumn('nama_ayah','ayah');

            $table->renameColumn('nama_ibu','ibu');

            $table->string('nama_orang_tua')->nullable();

            $table->string('pekerjaan_orang_tua')->nullable();

            $table->dropColumn([
                'pekerjaan_ayah',
                'pekerjaan_ibu'
            ]);

        });
    }
};
