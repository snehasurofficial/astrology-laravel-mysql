<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    public function up(): void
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
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create instructor role
        $instructorRole = Role::firstOrCreate(['name' => 'instructor']);
        $instructorRole->givePermissionTo([
            'manage own courses',
            'create courses',
            'manage lessons',
            'manage topics',
            'view students',
            'grade students',
        ]);

        // Create admin role if not exists and give all permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Create student role if not exists
        $studentRole = Role::firstOrCreate(['name' => 'student']);
        // Students can view courses and their enrollments
    }

    public function down(): void
    {
        // Remove permissions
        $permissions = [
            'view instructors',
            'create instructors',
            'edit instructors',
            'delete instructors',
            'manage own courses',
            'view all courses',
            'create courses',
            'edit courses',
            'delete courses',
            'publish courses',
            'manage lessons',
            'manage topics',
            'view enrollments',
            'manage enrollments',
            'view students',
            'grade students',
        ];

        foreach ($permissions as $permission) {
            Permission::where('name', $permission)->delete();
        }
    }
};
