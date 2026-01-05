<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class InstructorRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions for instructor module
        $permissions = [
            // Instructor Management
            'view instructors',
            'create instructors',
            'edit instructors',
            'delete instructors',
            
            // Course Management (for instructors)
            'manage own courses',
            'view all courses',
            'create courses',
            'edit courses',
            'delete courses',
            'publish courses',
            
            // Lesson Management
            'manage lessons',
            'manage topics',
            
            // Enrollment Management
            'view enrollments',
            'manage enrollments',
            
            // Student Management
            'view students',
            'grade students',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create or get instructor role
        $instructorRole = Role::firstOrCreate(['name' => 'instructor', 'guard_name' => 'web']);
        
        // Assign permissions to instructor role
        $instructorRole->syncPermissions([
            'manage own courses',
            'create courses',
            'manage lessons',
            'manage topics',
            'view students',
            'grade students',
        ]);

        // Create or update admin role with all instructor permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->givePermissionTo(Permission::all());

        // Optionally create a sample instructor user
        $instructorUser = User::firstOrCreate(
            ['email' => 'instructor@example.com'],
            [
                'user_code' => 'INST001',
                'first_name' => 'John',
                'last_name' => 'Instructor',
                'user_name' => 'john.instructor',
                'mobile_no' => '1234567890',
                'password' => Hash::make('password123'),
                'status' => 'Y',
                'designation' => 'Senior Instructor',
                'department' => 'Education',
                'date_of_joining' => now(),
            ]
        );

        // Assign instructor role to the sample user
        if (!$instructorUser->hasRole('instructor')) {
            $instructorUser->assignRole('instructor');
        }

        $this->command->info('Instructor roles and permissions seeded successfully!');
        $this->command->info('Sample instructor created: instructor@example.com / password123');
    }
}
