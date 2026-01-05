# Instructor Module - WordPress LMS Style

This documentation covers the newly added Instructor module that implements WordPress LMS-style instructor management using Laravel's users table with Spatie Permission package for role-based access control.

## Overview

The Instructor module allows administrators to:
- Create and manage instructor accounts
- Assign instructors to courses
- Track instructor performance (courses, students, etc.)
- Manage instructor permissions and access levels

## Features Implemented

### 1. **Role-Based Permission Management**
- Uses existing `users` table with Spatie Laravel Permission package
- Three main roles:
  - **Admin**: Full access to all instructor and course management features
  - **Instructor**: Can manage their own courses, lessons, and view students
  - **Student**: Can enroll in and view courses

### 2. **Instructor Permissions**
The following permissions have been created:
- `view instructors` - View instructor list
- `create instructors` - Create new instructors
- `edit instructors` - Edit instructor details
- `delete instructors` - Remove instructors
- `manage own courses` - Instructors can manage their own courses
- `create courses` - Create new courses
- `manage lessons` - Manage course lessons
- `manage topics` - Manage course topics
- `view students` - View enrolled students
- `grade students` - Grade student submissions

### 3. **Database Structure**

#### Users Table (Extended)
The existing `users` table is used with Spatie Permission traits. No additional columns were needed as all instructor-specific fields already exist.

#### Relationships Added to User Model
```php
// Check if user is an instructor
public function isInstructor(): bool

// Courses taught by instructor
public function taughtCourses()

// Enrollments (for students)
public function enrollments()

// Enrolled courses (for students)
public function enrolledCourses()
```

#### Courses Table
Already has `instructor_id` field linking to users table.

#### Course_Instructor Pivot Table
Supports multiple instructors per course (if needed in the future).

### 4. **Livewire Components**

All components are located in `app/Livewire/InstructorManagement/`:

- **Instructors.php** - List all instructors with search, filter, and pagination
- **CreateInstructor.php** - Multi-step form to create new instructors
- **EditInstructor.php** - Multi-step form to edit instructor details
- **ShowInstructor.php** - View instructor profile with statistics

### 5. **Views**

All views are located in `resources/views/livewire/instructor-management/`:

- **instructors.blade.php** - Instructor listing page
- **create-instructor.blade.php** - 4-step creation form
- **edit-instructor.blade.php** - 3-step editing form
- **show-instructor.blade.php** - Instructor profile display

### 6. **Routes**

All routes are protected with permission middleware:

```php
Route::prefix('instructors')
    ->middleware(['permission:view instructors'])
    ->group(function () {
        Route::get('/', Instructors::class)->name('instructors.index');
        Route::get('/create', CreateInstructor::class)
            ->middleware(['permission:create instructors'])
            ->name('instructors.create');
        Route::get('/{instructor}', ShowInstructor::class)
            ->name('instructors.show');
        Route::get('/{instructor}/edit', EditInstructor::class)
            ->middleware(['permission:edit instructors'])
            ->name('instructors.edit');
    });
```

## Installation & Setup

### Step 1: Run Migrations
```bash
php artisan migrate
```

This will create the instructor roles and permissions table.

### Step 2: Seed Permissions and Roles
```bash
php artisan db:seed --class=InstructorRoleSeeder
```

This creates:
- All instructor-related permissions
- Instructor, Admin, and Student roles
- A sample instructor account (instructor@example.com / password123)

### Step 3: Assign Admin Role
If you have existing admin users, assign them the admin role:
```bash
php artisan tinker
>>> $user = User::where('email', 'admin@example.com')->first();
>>> $user->assignRole('admin');
```

## Usage

### Creating an Instructor

1. Navigate to `/instructors`
2. Click "Add Instructor"
3. Fill out the 4-step form:
   - **Step 1**: Profile information (name, education, bio, skills)
   - **Step 2**: Contact details (email, phone, address)
   - **Step 3**: Work information (designation, department, status)
   - **Step 4**: Set password
4. Submit to create the instructor account

### Managing Instructors

- **View List**: `/instructors` - Shows all instructors with search and filters
- **View Profile**: `/instructors/{id}` - Shows instructor details, statistics, and courses
- **Edit**: `/instructors/{id}/edit` - Edit instructor information
- **Delete**: From the list page, click delete (validates no active courses first)

### Assigning Courses to Instructors

When creating or editing a course:
1. The instructor field is available in the course form
2. Select the instructor from the dropdown
3. The course will be linked to that instructor

### Instructor Statistics

The instructor profile page shows:
- Total courses created
- Published courses
- Total students enrolled across all courses
- List of all courses with status

## Permission Checking

### In Controllers/Components
```php
// Check if user has permission
if (auth()->user()->can('create courses')) {
    // Allow course creation
}

// Check if user has role
if (auth()->user()->hasRole('instructor')) {
    // Instructor-specific logic
}
```

### In Blade Views
```blade
@can('create instructors')
    <a href="{{ route('instructors.create') }}">Add Instructor</a>
@endcan

@role('instructor')
    <div>Instructor Dashboard</div>
@endrole
```

### In Routes
```php
Route::get('/instructors', Instructors::class)
    ->middleware(['permission:view instructors']);
```

## Instructor Features

### What Instructors Can Do:
1. **Course Management**
   - Create new courses
   - Edit their own courses
   - Add lessons and topics to courses
   - Publish/unpublish courses

2. **Student Management**
   - View enrolled students
   - Track student progress
   - Grade student work (if implemented)

3. **Content Management**
   - Upload course materials
   - Create lessons and topics
   - Manage course structure

### What Instructors Cannot Do:
- Delete other instructors
- View/edit courses they don't own (unless admin)
- Access admin-only features
- Manage system settings

## API Endpoints (Future Enhancement)

If you need API access for instructors:

```php
// In routes/api.php
Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('instructors', InstructorController::class);
    Route::get('instructors/{id}/courses', [InstructorController::class, 'courses']);
    Route::get('instructors/{id}/statistics', [InstructorController::class, 'statistics']);
});
```

## Customization

### Adding Custom Fields

To add custom fields to the instructor profile:

1. Add field to User model's `$fillable` array
2. Add migration to add column to users table
3. Update CreateInstructor and EditInstructor components
4. Update the corresponding blade views

### Adding New Permissions

```php
// In InstructorRoleSeeder.php or create new seeder
Permission::create(['name' => 'approve courses']);
$instructorRole->givePermissionTo('approve courses');
```

## Troubleshooting

### Permission Denied Errors
- Ensure user has the correct role assigned
- Check if permissions are properly seeded
- Clear cache: `php artisan cache:clear`

### Instructor Not Showing in Course Dropdown
- Verify the user has 'instructor' role
- Check relationship in Course model
- Ensure instructor status is 'Y' (active)

### Delete Fails
- Instructor must have 0 active courses
- Reassign or delete courses first
- Check cascade constraints in database

## Best Practices

1. **Always use permissions** - Check permissions before allowing actions
2. **Validate instructor assignments** - Ensure courses are properly linked
3. **Track changes** - Use activity logs for instructor modifications
4. **Regular backups** - Instructor data is critical
5. **Test permissions** - Verify each role has appropriate access

## File Structure

```
app/
├── Livewire/
│   └── InstructorManagement/
│       ├── Instructors.php
│       ├── CreateInstructor.php
│       ├── EditInstructor.php
│       └── ShowInstructor.php
├── Models/
│   ├── User.php (updated with instructor methods)
│   └── Course.php (updated with instructor relationship)
database/
├── migrations/
│   └── 2026_01_05_100000_create_instructor_roles_and_permissions.php
└── seeders/
    └── InstructorRoleSeeder.php
resources/
└── views/
    └── livewire/
        └── instructor-management/
            ├── instructors.blade.php
            ├── create-instructor.blade.php
            ├── edit-instructor.blade.php
            └── show-instructor.blade.php
routes/
└── web.php (instructor routes added)
```

## Support & Maintenance

For issues or questions:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Verify permissions: `php artisan permission:cache-reset`
3. Check database connections and migrations
4. Review Spatie Permission documentation: https://spatie.be/docs/laravel-permission

---

**Version**: 1.0  
**Last Updated**: January 5, 2026  
**Compatibility**: Laravel 12, Livewire 3, Spatie Permission 6.x
