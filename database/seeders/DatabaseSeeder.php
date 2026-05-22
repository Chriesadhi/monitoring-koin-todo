<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Akun Multi-Role
        DB::table('users')->insert([
            ['username' => 'admin', 'password' => 'admin123', 'role' => 'admin', 'nama' => 'Kepala Bengkel', 'nim' => '-', 'koin' => 0],
            ['username' => 'adhi', 'password' => 'atmi123', 'role' => 'mahasiswa', 'nama' => 'Chriestian Adhi', 'nim' => '20236009', 'koin' => 10],
            ['username' => 'firman', 'password' => 'atmi123', 'role' => 'mahasiswa', 'nama' => 'Firman', 'nim' => '20236019', 'koin' => 10],
        ]);

        // Seed Inventaris Awal Bengkel
        DB::table('tools')->insert([
            ['nama' => 'Bor Duduk Nankai', 'stok' => 2, 'rusak' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Mikrokontroler Arduino', 'stok' => 5, 'rusak' => 0, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Motor Servo', 'stok' => 4, 'rusak' => 0, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}