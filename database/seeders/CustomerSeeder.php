<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Andi Pratama',
            'no_hp' => '081234567891',
            'password' => Hash::make('andi123'),
            'role' => 'Pelanggan',
            'wajib_ganti_password' => false,
        ]);

        User::create([
            'name' => 'Budiman',
            'no_hp' => '081234567892',
            'password' => Hash::make('budi123'),
            'role' => 'Pelanggan',
            'wajib_ganti_password' => false,
        ]);

        User::create([
            'name' => 'Citra Laura',
            'no_hp' => '081234567893',
            'password' => Hash::make('citra123'),
            'role' => 'Pelanggan',
            'wajib_ganti_password' => false,
        ]);

        User::create([
            'name' => 'Ali Mukti',
            'no_hp' => '081234567894',
            'password' => Hash::make('ali123'),
            'role' => 'Pelanggan',
            'wajib_ganti_password' => false,
        ]);

        User::create([
            'name' => 'Aqilah Daffa',
            'no_hp' => '081234567895',
            'password' => Hash::make('qila123'),
            'role' => 'Pelanggan',
            'wajib_ganti_password' => false,
        ]);
    }
}