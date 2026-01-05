# Instructor Module - Quick Start Guide

## 🚀 Setup (Already Completed)

The instructor module has been fully installed and configured. Here's what was done:

1. ✅ Migration run - Roles and permissions created
2. ✅ Seeder executed - Sample instructor account created
3. ✅ Routes added - All instructor endpoints active
4. ✅ Components created - Livewire components ready
5. ✅ Views created - All UI pages built

## 🔑 Access the Module

### Admin Access
1. Login with your admin account
2. Navigate to: **http://your-domain.com/instructors**
3. You should see the instructor management page

### Sample Instructor Account
```
Email: instructor@example.com
Password: password123
```

## 📝 Quick Actions

### Create New Instructor
1. Go to `/instructors`
2. Click "Add Instructor" button
3. Fill 4-step form:
   - Profile info (auto-generates username)
   - Contact details
   - Work information
   - Set password
4. Click "Create Instructor"

### View Instructor Profile
1. Click on any instructor in the list
2. See statistics: courses, students, published courses
3. View all courses taught by the instructor

### Edit Instructor
1. From list or profile page, click "Edit"
2. Update information in 3-step form
3. Optionally change password
4. Click "Update Instructor"

### Delete Instructor
1. Click delete icon on instructor in list
2. Confirm deletion
3. **Note**: Cannot delete if instructor has active courses

## 🎓 Assigning Courses to Instructors

When creating/editing a course:
1. The `instructor_id` field should be set
2. Select instructor from dropdown (for admins)
3. For logged-in instructors, auto-assign their ID

**Next Step**: Update your Course create/edit forms to include instructor assignment.

## 🔐 Permission Testing

Test that permissions work correctly:

### As Admin:
- ✅ Can view all instructors
- ✅ Can create instructors
- ✅ Can edit any instructor
- ✅ Can delete instructors
- ✅ Can view all courses

### As Instructor:
- ✅ Can create courses
- ✅ Can edit own courses
- ✅ Can manage lessons/topics
- ✅ Can view enrolled students
- ❌ Cannot view instructor management
- ❌ Cannot edit other instructors' courses

### As Student (or Guest):
- ❌ Cannot access /instructors
- ✅ Can view public course list
- ✅ Can enroll in courses

## 📊 Check Statistics

View instructor statistics:
1. Go to instructor profile page
2. See:
   - Total courses created
   - Published courses
   - Total students enrolled
   - Course list with status

## 🛠️ Customization Points

### Add to Navigation Menu
Add instructor link to your main menu:

```blade
@can('view instructors')
    <li>
        <a href="{{ route('instructors.index') }}" wire:navigate>
            <i class="feather-users"></i>
            <span>Instructors</span>
        </a>
    </li>
@endcan
```

### Update Course Forms
In your CreateCourse/EditCourse components, add:

```php
// For admins - show instructor dropdown
public $instructor_id;

// In mount() for logged-in instructors
public function mount()
{
    if (auth()->user()->hasRole('instructor')) {
        $this->instructor_id = auth()->id();
    }
}

// In save()
$course = Course::create([
    'instructor_id' => $this->instructor_id,
    // ... other fields
]);
```

### Add Instructor Dashboard Widget
In your main dashboard, add instructor stats:

```blade
@role('instructor')
<div class="card">
    <div class="card-body">
        <h5>My Instructor Stats</h5>
        <div class="row">
            <div class="col-md-4">
                <h3>{{ auth()->user()->taughtCourses()->count() }}</h3>
                <small>Total Courses</small>
            </div>
            <div class="col-md-4">
                <h3>{{ auth()->user()->taughtCourses()->where('status', 'published')->count() }}</h3>
                <small>Published</small>
            </div>
            <div class="col-md-4">
                <h3>{{ auth()->user()->taughtCourses()->withCount('enrollments')->get()->sum('enrollments_count') }}</h3>
                <small>Students</small>
            </div>
        </div>
    </div>
</div>
@endrole
```

## 🧪 Testing Checklist

- [ ] Admin can access /instructors
- [ ] Admin can create new instructor
- [ ] Admin can edit instructor
- [ ] Admin can view instructor profile
- [ ] Cannot delete instructor with courses
- [ ] Instructor can login with sample account
- [ ] Instructor has limited permissions
- [ ] Search functionality works
- [ ] Filter by status works
- [ ] Pagination works
- [ ] Username auto-generates from name
- [ ] All form validations work

## 🚨 Troubleshooting

### "Permission denied" error
```bash
# Reset permission cache
php artisan permission:cache-reset

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

### Instructor not showing in course dropdown
```php
// Check if user has instructor role
$user = User::find($id);
dd($user->hasRole('instructor')); // Should be true
```

### Cannot access instructor pages
```bash
# Verify routes are registered
php artisan route:list | grep instructor

# Should show:
# GET instructors .................. instructors.index
# GET instructors/create ........... instructors.create
# GET instructors/{instructor} ..... instructors.show
# GET instructors/{instructor}/edit  instructors.edit
```

### Missing permissions
```bash
# Re-run seeder
php artisan db:seed --class=InstructorRoleSeeder
```

## 📞 Support

For issues:
1. Check `storage/logs/laravel.log`
2. Verify database tables: `users`, `roles`, `permissions`, `model_has_roles`
3. Review documentation: `docs/INSTRUCTOR_MODULE.md`

## ✅ Verification Commands

Run these to verify everything is working:

```bash
# Check migrations ran
php artisan migrate:status

# Check if sample user exists
php artisan tinker
>>> User::where('email', 'instructor@example.com')->first()

# Check roles and permissions
>>> Role::all()
>>> Permission::all()

# Check if instructor role has permissions
>>> Role::findByName('instructor')->permissions
```

## 🎉 You're All Set!

The instructor module is fully functional and ready to use. Start by:
1. Visiting `/instructors` as an admin
2. Creating a few test instructors
3. Assigning them to courses
4. Testing the instructor dashboard

---

**Need Help?** Check `docs/INSTRUCTOR_MODULE.md` for detailed documentation.
