<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'Create Customer', 'module' => 'Customer'],
            ['name' => 'Edit Customer', 'module' => 'Customer'],
            ['name' => 'View Customer', 'module' => 'Customer'],
            ['name' => 'Delete Customer', 'module' => 'Customer'],
            ['name' => 'View Customer Details', 'module' => 'Customer'],

            ['name' => 'Create User', 'module' => 'User'],
            ['name' => 'Edit User', 'module' => 'User'],
            ['name' => 'View User', 'module' => 'User'],
            ['name' => 'Delete User', 'module' => 'User'],

            ['name' => 'Create Task', 'module' => 'Task'],
            ['name' => 'Edit Task', 'module' => 'Task'],
            ['name' => 'View Task', 'module' => 'Task'],
            ['name' => 'Delete Task', 'module' => 'Task'],
            ['name' => 'Assign Task', 'module' => 'Task'],
            ['name' => 'View Unregistered Task', 'module' => 'Task'],

            ['name' => 'Create Role', 'module' => 'Roles'],
            ['name' => 'Edit Role', 'module' => 'Roles'],
            ['name' => 'View Role', 'module' => 'Roles'],
            ['name' => 'Delete Role', 'module' => 'Roles'],

            ['name' => 'Create Permission', 'module' => 'Permissions'],
            ['name' => 'Edit Permission', 'module' => 'Permissions'],
            ['name' => 'View Permission', 'module' => 'Permissions'],
            ['name' => 'Delete Permission', 'module' => 'Permissions'],
            ['name' => 'Assign Permission', 'module' => 'Permissions'],

            ['name' => 'Create Plan', 'module' => 'Plan & Pricing'],
            ['name' => 'Edit Plan', 'module' => 'Plan & Pricing'],
            ['name' => 'View Plan', 'module' => 'Plan & Pricing'],
            ['name' => 'Delete Plan', 'module' => 'Plan & Pricing'],

            ['name' => 'Create Coupon', 'module' => 'Coupons'],
            ['name' => 'Edit Coupon', 'module' => 'Coupons'],
            ['name' => 'View Coupon', 'module' => 'Coupons'],
            ['name' => 'Delete Coupon', 'module' => 'Coupons'],

            ['name' => 'Create Invoice', 'module' => 'Invoices'],
            ['name' => 'Edit Invoice', 'module' => 'Invoices'],
            ['name' => 'View Invoice', 'module' => 'Invoices'],
            ['name' => 'Delete Invoice', 'module' => 'Invoices'],

            ['name' => 'Create Template', 'module' => 'Email Templates'],
            ['name' => 'Edit Template', 'module' => 'Email Templates'],
            ['name' => 'View Template', 'module' => 'Email Templates'],
            ['name' => 'Delete Template', 'module' => 'Email Templates'],

            ['name' => 'View Dashboard', 'module' => 'Dashboard'],

            // Learning Management System - Students
            ['name' => 'view students', 'module' => 'Learning Management System'],
            ['name' => 'create students', 'module' => 'Learning Management System'],
            ['name' => 'edit students', 'module' => 'Learning Management System'],
            ['name' => 'delete students', 'module' => 'Learning Management System'],
            ['name' => 'grade students', 'module' => 'Learning Management System'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                [
                    'name' => $permission['name'],
                    'guard_name' => 'web',
                ],
                [
                    'module' => $permission['module'],
                ]
            );
        }
    }
}
