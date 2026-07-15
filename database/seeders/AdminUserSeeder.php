<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Membuat akun admin di database jika belum ada
        User::updateOrCreate(
            ['email' => 'admin@mentorin.com'],
            [
                'name' => 'Administrator MentorIn',
                'password' => Hash::make('admin123'), // Password terenkripsi
                'role' => 'admin', // Menentukan role sebagai admin
            ]
        );
    }
}
