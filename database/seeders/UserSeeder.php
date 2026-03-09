<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'nama' => 'Admin SIPETO',
            'username' => 'admin',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'nama' => 'Kasir 1',
            'username' => 'kasir1',
            'password' => bcrypt('kasir123'),
            'role' => 'kasir',
        ]);

        \App\Models\User::create([
            'nama' => 'Pemilik Toko',
            'username' => 'pemilik',
            'password' => bcrypt('pemilik123'),
            'role' => 'pemilik',
        ]);
    }
}
