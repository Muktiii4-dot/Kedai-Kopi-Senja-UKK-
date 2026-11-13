<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        user::created([
            'name'=> 'Manager',
            'email'=> 'managersenja@gmail.com',
            'password'=> Hash::make('manager123'),
            'role'=> 'manager'
        ]);

        user::created([
            'name'=> 'Kasir',
            'email'=> 'kasirsenja@gmail.com',
            'password'=> Hash::make('kasir123'),
            'role'=> 'kasir'
        ]);
    }
}
