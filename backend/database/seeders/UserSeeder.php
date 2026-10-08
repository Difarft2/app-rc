<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['admin', 'guru'];

        foreach ($roles as $role) {
            for ($i = 0; $i < 15; $i++) {
                User::create([
                    'username'     => $role . '_' . Str::random(5),
                    'email'        => $role . '_' . Str::random(5) . '@example.com',
                    'password'     => Hash::make('password'),
                    'role'         => $role,
                    'status_user'  => $i < 10 ? 'aktif' : 'tidak_aktif',
                ]);
            }
        }
    }
}
