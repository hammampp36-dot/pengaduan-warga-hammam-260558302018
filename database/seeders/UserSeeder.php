<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin / Atasan
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator / Atasan',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'alamat' => 'Kantor Kelurahan / Kecamatan',
                'no_whatsapp' => '081122334455',
            ]
        );

        // Akun Warga Contoh
        User::updateOrCreate(
            ['email' => 'warga@gmail.com'],
            [
                'name' => 'Budi Santoso (Warga)',
                'password' => Hash::make('password'),
                'role' => 'warga',
                'alamat' => 'Jl. Kenanga No. 15 RT 02 RW 04',
                'no_whatsapp' => '081234567890',
            ]
        );

        // 20 akun warga acak jika belum ada
        if (User::query()->where('role', 'warga')->count() < 10) {
            User::factory()->count(20)->create();
        }
    }
}
