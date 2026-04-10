<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // Jangan lupa ini!

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat 1 Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'), // Passwordnya 'password'
            'role' => 'admin',
            'nis' => null,
            'class' => null,
        ]);
        
        // Opsional: Buat 1 Akun Siswa buat tes
        User::create([
            'name' => 'Siswa Contoh',
            'email' => 'siswa@siswa.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'nis' => '12345',
            'class' => 'XII RPL 1',
        ]);
    }
}