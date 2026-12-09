<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Gunakan firstOrCreate untuk menghindari duplikasi data
        User::firstOrCreate([
            'email' => 'admin@teafy.com',
        ], [
            'name' => 'Admin Teafy',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
    }
}