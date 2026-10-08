<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pengaturan;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        Pengaturan::updateOrCreate(
            ['id' => 1],
            [
                'pendaftaran_dibuka' => true,
            ]
        );
    }
}
