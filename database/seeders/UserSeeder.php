<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create SuperAdmin user
        User::updateOrCreate(
            ['email' => 'superadmin@eyelash.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
            ]
        );

        // Create Owner user
        User::updateOrCreate(
            ['email' => 'owner@eyelash.com'],
            [
                'name' => 'Business Owner',
                'password' => Hash::make('password'),
                'role' => 'owner',
            ]
        );

        // Create Admin user
        User::updateOrCreate(
            ['email' => 'admin@eyelash.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Create additional admin users
        User::updateOrCreate(
            ['email' => 'admin2@eyelash.com'],
            [
                'name' => 'Admin Two',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
    }
}
