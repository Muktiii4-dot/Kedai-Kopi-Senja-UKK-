<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::created([
            'name'=> 'Manager',
            'email'=> 'managerkedai@senja.com',
            'password'=> Hash::make('manager123'),
            'role'=> 'manager'
        ]);

        User::created([
            'name'=> 'Kasir',
            'email'=> 'kasirkedai@senja.com',
            'password'=> Hash::make('kasir123'),
            'role'=> 'kasir'
        ]);
    }
}
