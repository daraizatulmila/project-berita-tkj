<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Gunakan updateOrCreate agar tidak error duplikat
        User::updateOrCreate(
            ['email' => 'daraizatul@gmail.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('dara280108'),
                'role' => 'admin',
            ]
        );
    }
}
