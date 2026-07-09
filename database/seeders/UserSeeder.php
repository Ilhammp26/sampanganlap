<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Mitra',
            'email' => 'admin@mitra.com',
            'password' => Hash::make('12345678'),
            'phone' => '085123456789',
            'role' => 'admin',
        ]);
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@mail.com',
            'password' => Hash::make('12345678'),
            'phone' => '085123456789',
            'role' => 'user',
        ]);
    }
}
