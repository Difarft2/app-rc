<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'username'     => 'admin',
            'email'        => 'admin@admin.com',
            'password'     => Hash::make('admin'), // Ganti dengan password yang lebih aman
            'role'         => 'admin',
            'status_user'  => 'aktif',
        ]);
    }
}