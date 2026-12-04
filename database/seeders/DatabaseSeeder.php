<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (FR-01.03). Ganti kata sandi sebelum dipakai sungguhan.
        User::updateOrCreate(
            ['email' => 'admin@keqo.id'],
            ['name' => 'Wida Maulida', 'password' => Hash::make('admin123'), 'role' => 'Administrator', 'status' => 'Active']
        );

        // Data contoh yang sudah ada tetap dipertahankan
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => Hash::make('password'), 'role' => 'User', 'status' => 'Active']
        );
    }
}
