<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $emails = [
            'delsa@guru.com',
            'novi@guru.com',
            'nila@guru.com',
            'mita@guru.com',
            'revi@guru.com',
            'dian@guru.com',
            'nurul@guru.com',
            'fudhoh@guru.com',
            'ana@guru.com',
            'nana@guru.com',
            'ama@guru.com',
            'diah@guru.com',
            'wina@guru.com',
            'ica@guru.com',
            'yuni@guru.com',
            'ira@guru.com',
            'lindri@guru.com',
            'khoza@guru.com',
            'tutuz@guru.com',
            'nia@guru.com',
            'anis@guru.com',
            'nafis@guru.com',
            'mila@guru.com',
            'vina@guru.com',
        ];

        foreach ($emails as $email) {
            DB::table('users')->insert([
                'username' => explode('@', $email)[0], // ambil nama dari email
                'email' => $email,
                'password' => Hash::make('Guru12345'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}