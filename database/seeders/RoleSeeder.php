<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define the default roles
        $roles = [
            'Super Admin',
            'Admin',
            'Astrologer',
            'Instructor',
            'Student',
            'Customer',
            'User',
        ];

        // Create the roles
        foreach ($roles as $roleName) {
            $role = Role::firstOrCreate(['name' => $roleName]);

            // Grant full permissions to Super Admin and Admin
            if (in_array($roleName, ['Super Admin', 'Admin'])) {
                $role->givePermissionTo(Permission::all());
            }
        }
    }
}
