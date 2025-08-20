<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create admin user directly in migration
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create sample organisateur
        User::create([
            'name' => 'Sample Organisateur',
            'email' => 'organisateur@example.com',
            'password' => Hash::make('password'),
            'role' => 'organisateur',
        ]);

        // Create sample utilisateur
        User::create([
            'name' => 'Sample User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'utilisateur',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the created users
        User::whereIn('email', [
            'admin@example.com',
            'organisateur@example.com',
            'user@example.com'
        ])->delete();
    }
};
