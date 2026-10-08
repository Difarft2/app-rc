<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration {
    public function up()
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->index(['data_diri_id', 'periode_id', 'waktu_absen']);
        });
    }

    public function down()
    {
        Schema::table('absensis', function (Blueprint $table) {
            $table->dropIndex(['data_diri_id', 'periode_id', 'waktu_absen']);
        });
    }
};
