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
        Schema::table('slip_gajis', function (Blueprint $table) {
            $table->decimal('pendapatan_lain_3_nominal', 10, 2)->default(0);
            $table->string('pendapatan_lain_3_keterangan')->nullable();

            $table->decimal('pendapatan_lain_4_nominal', 10, 2)->default(0);
            $table->string('pendapatan_lain_4_keterangan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('slip_gajis', function (Blueprint $table) {
            $table->dropColumn('pendapatan_lain_3_nominal');
            $table->dropColumn('pendapatan_lain_3_keterangan');

            $table->dropColumn('pendapatan_lain_4_nominal');
            $table->dropColumn('pendapatan_lain_4_keterangan');
        });
    }
};