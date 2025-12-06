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
        // Buat admin user
        User::firstOrCreate(
            ['email' => 'admin@hotel.com'],
            [
                'name' => 'Admin Hotel',
                'email' => 'admin@hotel.com',
                'password' => Hash::make('password123'),
                'is_admin' => 1,
                'email_verified_at' => now(),
            ]
        );

        // Buat user regular
        User::firstOrCreate(
            ['email' => 'user@hotel.com'],
            [
                'name' => 'User Regular',
                'email' => 'user@hotel.com',
                'password' => Hash::make('password123'),
                'is_admin' => 0,
                'email_verified_at' => now(),
            ]
        );
    }
}
