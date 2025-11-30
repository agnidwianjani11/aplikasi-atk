<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;   // ← INI YANG BENAR
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin123@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active', // atau 'active' sesuai database kamu
        ]);
    }
}
