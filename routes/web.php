<?php

use App\Livewire\AstrologerManagement\EditAstrologer;
use App\Livewire\AstrologerManagement\ListAstrologers;
use App\Livewire\BookingManagement\ListBookings;
use App\Livewire\BookingManagement\ViewBooking;
use App\Livewire\CouponManagement\CouponsCreate;
use App\Livewire\CouponManagement\CouponsList;
use App\Livewire\CourseManagement\CoursesList;
use App\Livewire\CourseManagement\CreateCourse;
use App\Livewire\CourseManagement\EditCourse;
use App\Livewire\CustomersManagement\CreateCustomer;
use App\Livewire\CustomersManagement\CustomerEdit;
use App\Livewire\CustomersManagement\Customers;
use App\Livewire\CustomersManagement\CustomerShow;
use App\Livewire\CustomersManagement\ShowCustomer;
use App\Livewire\InvoiceManagement\CreateInvoice;
use App\Livewire\InvoiceManagement\EditInvoice;
use App\Livewire\InvoiceManagement\InvoiceList;
use App\Livewire\InvoiceManagement\ViewInvoice;
use App\Livewire\MailTemplates\Form;
use App\Livewire\MailTemplates\Index;
use App\Livewire\MailTemplates\Preview;
use App\Livewire\Settings\AsignPermission;
use App\Livewire\Settings\ManagePermissions;
use App\Livewire\Settings\ManageRoles;
use App\Livewire\Settings\PlanAndPricing;
use App\Livewire\Settings\PlanList;
use App\Livewire\Settings\RolePermissionManager;
use App\Livewire\SlotManagement\CreateSlot;
use App\Livewire\SlotManagement\EditSlot;
use App\Livewire\SlotManagement\ListSlots;
use App\Livewire\TasksManagement\CreateTask;
use App\Livewire\TasksManagement\TasksDetails;
use App\Livewire\TasksManagement\TasksList;
use App\Livewire\UserManagement\UserCreate;
use App\Livewire\UserManagement\UserEdit;
use App\Livewire\UserManagement\Users;
use App\Livewire\UserManagement\UserShow;
use Illuminate\Support\Facades\Route;

Route::get('/course-categories', function () {
    return view('pages.course-categories');
})->name('course-categories');

//Route::view('/', 'login');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');


Route::middleware(['auth'])->group(function () {

    Route::get('/roles', ManageRoles::class)->name('roles');
    Route::get('/permissions', ManagePermissions::class)->name('permissions');
    Route::get('permissions/{roleId}/asign-permissions', AsignPermission::class)->name('permissions.asign');


    Route::prefix('plan-and-pricing')->group(function () {
        Route::get('/', PlanList::class)->name('plans');
        Route::get('/create', PlanAndPricing::class)->name('plans.create');
        Route::get('/edit/{id}', PlanAndPricing::class)->name('plans.edit');
    });


    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', TasksList::class)->name('list');
        Route::get('/create', CreateTask::class)->name('create');
        Route::get('/{task}', TasksDetails::class)->name('show');
    });


    Route::prefix('coupons')->name('coupons.')->group(function () {
        Route::get('/', CouponsList::class)->name('index');
        Route::get('/create', CouponsCreate::class)->name('create');
        Route::get('/edit/{id}', CouponsCreate::class)->name('edit');
    });



    Route::prefix('invoice')->group(function () {
        Route::get('/list', InvoiceList::class)->name('invoice.list');
        Route::get('/create', CreateInvoice::class)->name('invoice.create');
        Route::get('/view/{id}', ViewInvoice::class)->name('invoice.view');
        Route::get('/edit/{id}', EditInvoice::class)->name('invoice.edit'); // optional

    });


    Route::prefix('customers')
        ->group(function () {
            Route::get('/', Customers::class)->name('customers');
            Route::get('/create', CreateCustomer::class)->name('customer.create');
            Route::get('/{id}', CustomerShow::class)->name('customer.show');
            Route::get('/{id}/edit', CustomerEdit::class)->name('customer.edit');
        });


    Route::prefix('users')
        ->group(function () {
            Route::get('/', Users::class)->name('users');
            Route::get('/create', UserCreate::class)->name('user.create');
            Route::get('/{id}', UserShow::class)->name('user.show');
            Route::get('/{id}/edit', UserEdit::class)->name('user.edit');
        });


        Route::get('/paypal/success', function () {
            return redirect()->route('login')
                ->with('success', 'Payment successful. Subscription pending activation.');
        })->name('paypal.success');

        Route::get('/paypal/cancel', function () {
            return redirect()->route('register')
                ->with('error', 'Payment cancelled.');
        })->name('paypal.cancel');


    Route::get('/admin/mail-templates', Index::class)->name('mail-templates.index');
    Route::get('/admin/mail-templates/create', Form::class)->name('mail-templates.create');
    Route::get('/admin/mail-templates/{id}/edit', Form::class)->name('mail-templates.edit');
    Route::get('/admin/mail-templates/{id}/preview', Preview::class)->name('mail-templates.preview');

    // Courses (Instructor area)
    Route::prefix('instructor/courses')->middleware(['role:Instructor|Admin|Super Admin'])->group(function () {
        Route::get('/', CoursesList::class)->name('courses.index');
        Route::get('/create', CreateCourse::class)->name('courses.create');
        Route::get('/{course}/edit', EditCourse::class)->name('courses.edit');
        // Add lesson creation route
        Route::get('/{course}/lessons/create', \App\Livewire\CourseManagement\Lessons\CreateLesson::class)->name('courses.lessons.create');
    });

    // Public course listing / show (students)
    Route::get('/courses', CoursesList::class)->name('public.courses.index');
    Route::get('/courses/{course}', function (\App\Models\Course $course) {
        return view('courses.show', compact('course'));
    })->name('public.courses.show');

    // Lesson reordering endpoint (instructor)
    Route::post('/instructor/courses/{course}/lessons/reorder', [\App\Http\Controllers\Instructor\LessonOrderController::class, 'update'])
        ->name('instructor.courses.lessons.reorder')
        ->middleware(['auth', 'role:Instructor|Admin|Super Admin']);


    // Admin routes for astrologer management
    Route::get('/astrologers', ListAstrologers::class)->name('astrologers.list');
    Route::get('/astrologers/{id}/edit', EditAstrologer::class)->name('astrologers.edit');

    // Admin routes for booking and slot management
    Route::get('/bookings', ListBookings::class)->name('bookings.list');
    Route::get('/bookings/{id}', ViewBooking::class)->name('bookings.view');
    Route::get('/slots', ListSlots::class)->name('slots.list');
    Route::get('/slots/create', CreateSlot::class)->name('slots.create');
    Route::get('/slots/{id}/edit', EditSlot::class)->name('slots.edit');
});




require __DIR__ . '/auth.php';
