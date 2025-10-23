<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🔹 First Admin Setting
        Setting::create([
            'name'     => 'Noor',
            'email'    => 'noor@tg.com',
            'phone'    => '03001234567',
            'password' => 'password', // Mutator will hash automatically
            'role'     => 'admin',
        ]);

        // 🔹 Second Admin Setting
        Setting::create([
            'name'     => 'Hammad',
            'email'    => 'alaptop2022@gmail.com',
            'phone'    => '03007654321',
            'password' => 'password123', // Mutator will hash automatically
            'role'     => 'admin',
        ]);
    }
}
