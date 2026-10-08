<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

return new class extends Migration
{
    public function up()
    {
        Schema::table('periodes', function (Blueprint $table) {
            // Tambah kolom baru
            $table->date('tanggal_mulai')->nullable()->after('nama_periode');
            $table->date('tanggal_akhir')->nullable()->after('tanggal_mulai');
            $table->boolean('is_auto')->default(false)->after('tanggal_akhir');
        });

        // 🔁 Convert data lama (bulan & tahun → tanggal)
        $periodes = DB::table('periodes')->get();

        foreach ($periodes as $p) {
            if ($p->bulan && $p->tahun) {
                $start = Carbon::create($p->tahun, $p->bulan, 1);
                $end = $start->copy()->endOfMonth();

                DB::table('periodes')
                    ->where('id', $p->id)
                    ->update([
                        'tanggal_mulai' => $start,
                        'tanggal_akhir' => $end,
                    ]);
            }
        }

        Schema::table('periodes', function (Blueprint $table) {
            // Hapus kolom lama
            $table->dropColumn(['bulan', 'tahun']);
        });
    }

    public function down()
    {
        Schema::table('periodes', function (Blueprint $table) {
            // Balikin lagi kolom lama
            $table->integer('bulan')->nullable();
            $table->integer('tahun')->nullable();
        });

        // 🔁 Convert balik ke bulan & tahun
        $periodes = DB::table('periodes')->get();

        foreach ($periodes as $p) {
            if ($p->tanggal_mulai) {
                $date = Carbon::parse($p->tanggal_mulai);

                DB::table('periodes')
                    ->where('id', $p->id)
                    ->update([
                        'bulan' => $date->month,
                        'tahun' => $date->year,
                    ]);
            }
        }

        Schema::table('periodes', function (Blueprint $table) {
            // Hapus kolom baru
            $table->dropColumn(['tanggal_mulai', 'tanggal_akhir', 'is_auto']);
        });
    }
};
