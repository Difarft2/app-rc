<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSesisTable extends Migration
{
    public function up()
    {
        Schema::create('sesis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_diri_id')->constrained('data_diris')->onDelete('cascade');
            $table->time('jam_mulai');
            $table->integer('lama_sesi'); // dalam menit
            $table->integer('urutan_sesi'); // 1, 2, 3, dst
            $table->string('hari'); // Senin, Selasa, dst
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('sesis');
    }
}
