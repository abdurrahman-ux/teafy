<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'),
                // Sesuaikan dengan kolom di tabel users Anda, misalnya:
                // 'role' => 'admin',
                // 'is_admin' => true,
            ]
        );
    }
}