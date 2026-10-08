<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rekap_gajis', function (Blueprint $table) {
            $table->decimal('total_jam_malam', 10, 2)->default(0);
            $table->integer('jam_malam_satuan')->default(0);
            $table->decimal('gaji_tambahan_lain', 10, 2)->default(0);
            $table->decimal('uang_jam_malam_satuan', 10, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekap_gajis', function (Blueprint $table) {
            $table->dropColumn('total_jam_malam');
            $table->dropColumn('jam_malam_satuan');
            $table->dropColumn('gaji_tambahan_lain');
            $table->dropColumn('uang_jam_malam_satuan');
        });
    }
};
