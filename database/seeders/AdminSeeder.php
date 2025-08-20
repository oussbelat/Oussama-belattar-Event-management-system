<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user if it doesn't exist
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        // Create sample organisateur
        User::firstOrCreate(
            ['email' => 'organisateur@example.com'],
            [
                'name' => 'Sample Organisateur',
                'email' => 'organisateur@example.com',
                'password' => Hash::make('password'),
                'role' => 'organisateur',
            ]
        );

        // Create sample utilisateur
        User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Sample User',
                'email' => 'user@example.com',
                'password' => Hash::make('password'),
                'role' => 'utilisateur',
            ]
        );
    }
}
