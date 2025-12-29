<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleAssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create example admin and instructor users for local development
        $admin = \App\Models\User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);
        $admin->assignRole('Super Admin');

        $instructor = \App\Models\User::firstOrCreate([
            'email' => 'instructor@example.com',
        ], [
            'name' => 'Instructor',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
        ]);
        $instructor->assignRole('Instructor');
    }
}
