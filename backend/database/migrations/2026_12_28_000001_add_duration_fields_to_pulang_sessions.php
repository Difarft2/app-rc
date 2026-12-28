<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sesi_pulangs', function (Blueprint $table) {
            $table->unsignedInteger('lama_sesi')->default(60)->after('jam_mulai');
        });

        Schema::table('jadwal_pulangs', function (Blueprint $table) {
            $table->timestamp('dimulai_pada')->nullable()->after('status_jadwal');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_pulangs', function (Blueprint $table) {
            $table->dropColumn('dimulai_pada');
        });

        Schema::table('sesi_pulangs', function (Blueprint $table) {
            $table->dropColumn('lama_sesi');
        });
    }
};
