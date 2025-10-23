<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🔹 First Admin User
        User::create([
            'name' => 'Noor',
            'email' => 'noor@tg.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 🔹 Second Admin User
        User::create([
            'name' => 'Hammad',
            'email' => 'alaptop2022@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);
    }
}
