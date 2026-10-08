<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('data_diris', function (Blueprint $table) {
            $table->enum('jenis_guru', ['SD', 'SMP', 'SMA'])->after('jenis_kelamin')->default(null);
        });
    }

    public function down(): void
    {
        Schema::table('data_diris', function (Blueprint $table) {
            $table->dropColumn('jenis_guru');
        });
    }
};
