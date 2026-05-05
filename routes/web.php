<?php

use App\Livewire\Dashboard;
use App\Livewire\AstrologerManagement\CreateAstrologer;
use App\Livewire\AstrologerManagement\EditAstrologer;
use App\Livewire\AstrologerManagement\KycApprovedAstrologers;
use App\Livewire\AstrologerManagement\KycPendingAstrologers;
use App\Livewire\AstrologerManagement\KycRejectedAstrologers;
use App\Livewire\AstrologerManagement\ListAstrologers;
use App\Livewire\AstrologerManagement\ShowAstrologer;
use App\Livewire\BookingManagement\ListBookings;
use App\Livewire\BookingManagement\ViewBooking;
use App\Livewire\CouponManagement\CouponsCreate;
use App\Livewire\CouponManagement\CouponsList;
use App\Livewire\CourseManagement\CoursesList;
use App\Livewire\CourseManagement\CreateCourse;
use App\Livewire\CourseManagement\EditCourse;
use App\Http\Controllers\LiveClassRoomController;
use App\Livewire\LiveClassManagement\InstructorLiveClasses;
use App\Livewire\LiveClassManagement\StudentLiveClasses;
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
use App\Livewire\ProductBrand\BrandCreate;
use App\Livewire\ProductBrand\Brands;
use App\Livewire\ProductCategory\Categories;
use App\Livewire\ProductCategory\CategoryCreate;
use App\Livewire\ProductManagement\ProductCreate;
use App\Livewire\ProductManagement\ProductEdit;
use App\Livewire\ProductManagement\Products;
use App\Livewire\ProductManagement\ProductShow;
use App\Livewire\Settings\AsignPermission;
use App\Livewire\Settings\ChangePassword;
use App\Livewire\Settings\ManagePermissions;
use App\Livewire\Settings\ManageRoles;
use App\Livewire\Settings\PlanAndPricing;
use App\Livewire\Settings\PlanList;
use App\Livewire\Settings\RolePermissionManager;
use App\Livewire\ProductGradeManagement\ProductGradeIndex;
use App\Livewire\SkillManagement\SkillList;
use App\Livewire\SkillManagement\SkillForm;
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
use App\Livewire\InstructorManagement\Instructors;
use App\Livewire\InstructorManagement\CreateInstructor;
use App\Livewire\InstructorManagement\EditInstructor;
use App\Livewire\InstructorManagement\ShowInstructor;
use App\Livewire\StudentManagement\Students;
use App\Livewire\StudentManagement\ShowStudent;
use App\Livewire\StudentManagement\CreateStudent;
use App\Livewire\StudentManagement\EditStudent;
use App\Livewire\DonationManagement\CampaignsIndex;
use App\Livewire\DonationManagement\DonationCreate;
use App\Livewire\DonationManagement\DonationsIndex;
use App\Livewire\DonationManagement\DonationReports;
use App\Livewire\DonationManagement\DonorsIndex;
use App\Livewire\BlogManagement\CategoriesIndex as BlogCategoriesIndex;
use App\Livewire\BlogManagement\PostsIndex as BlogPostsIndex;
use App\Livewire\BlogManagement\CreatePost;
use App\Livewire\BlogManagement\EditPost;
use App\Livewire\CourseCategoryManagement\ListCategories;
use App\Livewire\OrderManagement\Orders;
use App\Livewire\EnrollmentManagement\EnrollmentList;
use App\Livewire\EnrollmentManagement\CreateEnrollment;
use App\Livewire\EnrollmentManagement\EditEnrollment;
use App\Livewire\NotificationsPage;
use App\Livewire\Wallet\WalletDashboard;
use App\Livewire\Wallet\WalletRecharge;
use App\Livewire\Wallet\WalletTransactions;
use App\Livewire\Refund\UserRefunds;
use App\Livewire\Refund\AdminRefunds;
use App\Livewire\Reports\Dashboard as ReportsDashboard;
use App\Livewire\Reviews\CreateReview;
use Illuminate\Support\Facades\Route;
use App\Livewire\ProductRattiCaratManagement\RattiCarats;
use App\Livewire\ProductRattiCaratManagement\RattiCaratCreate;
use App\Livewire\ProductRattiCaratManagement\RattiCaratEdit;
use App\Livewire\OrderManagement\OrderView;
use App\Livewire\AstrologerAbuseReports\Index as AstrologerAbuseReportsIndex;
use App\Livewire\AstrologerAbuseReports\View as AstrologerAbuseReportsView;

use App\Livewire\SupportTicket\SupportTickets;
use App\Livewire\SupportTicket\SupportTicketView;
use App\Livewire\ProductCategory\CategoryEdit;
use App\Livewire\ProductBrand\BrandEdit;
// Public Astrologer Profile Page
use App\Livewire\AstrologerManagement\AstrologerProfilePage;

// Route::get('/course-categories', function () {
//     return view('pages.course-categories');
// })->name('course-categories');

//Route::view('/', 'login');
Route::get('dashboard', Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');


Route::middleware(['auth'])->group(function () {

    // Notifications
    Route::get('/notifications', NotificationsPage::class)->name('notifications.all');

    // Wallet
    Route::prefix('wallet')->name('wallet.')->group(function () {
        Route::get('/', WalletDashboard::class)->name('dashboard');
        Route::get('/recharge', WalletRecharge::class)->name('recharge');
        Route::get('/transactions', WalletTransactions::class)->name('transactions');
    });

    // Refunds
    Route::prefix('refunds')->name('refunds.')->group(function () {
        Route::get('/', UserRefunds::class)->name('index');
        Route::get('/admin', AdminRefunds::class)->name('admin')->middleware('role:admin|Super Admin');
    });

    // Reports
    Route::get('/reports', ReportsDashboard::class)->name('reports.dashboard')->middleware('role:admin|Super Admin');

    // Reviews
    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/', fn () => redirect()->route('reviews.manage'))->name('index')->middleware('role:admin|Super Admin');
        Route::get('/create/{reviewableType}/{reviewableId}', CreateReview::class)->name('create');
        Route::get('/manage', \App\Livewire\Reviews\ManageReviews::class)->name('manage')->middleware('role:admin|Super Admin');
    });

    // Chat
    Route::prefix('chat')->name('chat.')->group(function () {
        Route::get('/', \App\Livewire\Chat\UserChat::class)->name('index');
        Route::get('/admin', \App\Livewire\Chat\AdminChat::class)->name('admin')->middleware('role:admin|Super Admin');
    });

    // Search
    Route::prefix('search')->name('search.')->group(function () {
        Route::get('/', \App\Livewire\Search\GlobalSearch::class)->name('global');
        Route::get('/products', \App\Livewire\Search\AdvancedProductSearch::class)->name('products');
        Route::get('/courses', \App\Livewire\Search\AdvancedCourseSearch::class)->name('courses');
    });

    // Email Campaigns (Admin only)
    Route::middleware('role:Admin|Super Admin')->prefix('campaigns')->name('campaigns.')->group(function () {
        Route::get('/', \App\Livewire\EmailCampaigns\CampaignList::class)->name('index');
        Route::get('/create', \App\Livewire\EmailCampaigns\CreateCampaign::class)->name('create');
        Route::get('/subscribers', \App\Livewire\EmailCampaigns\SubscriberList::class)->name('subscribers');
    });

    Route::get('/roles', ManageRoles::class)->name('roles');
    Route::get('/permissions', ManagePermissions::class)->name('permissions');
    Route::get('permissions/{roleId}/asign-permissions', AsignPermission::class)->name('permissions.asign');


    // Payment Gateway Settings
    Route::get('/settings/payment-gateways', \App\Livewire\Settings\PaymentGatewaySettings::class)->name('settings.payment-gateways');

    // General Settings
    Route::get('/settings/general', \App\Livewire\Settings\GeneralSettingsPage::class)->name('settings.general');
    Route::get('/settings/change-password', ChangePassword::class)->name('settings.change-password');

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

    Route::prefix('donations')->name('donations.')->group(function () {
        Route::get('/', DonationsIndex::class)->name('index');
        Route::get('/create', DonationCreate::class)->name('create');
    });

    Route::get('/donors', DonorsIndex::class)->name('donors.index');
    Route::get('/donation-campaigns', CampaignsIndex::class)->name('donation-campaigns.index');
    Route::get('/donation-reports', DonationReports::class)->name('donation-reports');

    Route::prefix('blog')->name('blog.')->group(function () {

        Route::get('/posts', BlogPostsIndex::class)
            ->name('posts.index');

        Route::get('/posts/create', CreatePost::class)
            ->name('posts.create');

        Route::get('/posts/{post}/edit', EditPost::class)
            ->where('post', '[0-9]+')
            ->name('posts.edit');

        Route::get('/categories', BlogCategoriesIndex::class)
            ->name('categories.index');
    });

    // Skill Management
    Route::get('/skills', SkillList::class)->name('skills.index');
    Route::get('/skills/create', SkillForm::class)->name('skills.create');
    Route::get('/skills/{skillId}/edit', SkillForm::class)->name('skills.edit');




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

    // Instructor Management
    Route::prefix('instructors')
        ->middleware(['permission:view instructors'])
        ->group(function () {
            Route::get('/', Instructors::class)->name('instructors.index');
            Route::get('/create', CreateInstructor::class)
                ->middleware(['permission:create instructors'])
                ->name('instructors.create');
            Route::get('/{instructor}', ShowInstructor::class)->name('instructors.show');
            Route::get('/{instructor}/edit', EditInstructor::class)
                ->middleware(['permission:edit instructors'])
                ->name('instructors.edit');
        });

    // Student Management
    Route::prefix('students')
        ->middleware(['permission:view students'])
        ->group(function () {
            Route::get('/', Students::class)->name('students.index');
            Route::get('/create', CreateStudent::class)
                ->middleware(['permission:create students'])
                ->name('students.create');
            Route::get('/{student}', ShowStudent::class)->name('students.show');
            Route::get('/{student}/edit', EditStudent::class)
                ->middleware(['permission:edit students'])
                ->name('students.edit');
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

    Route::prefix('live-classes')->name('live-classes.')->group(function () {
        Route::get('/manage', InstructorLiveClasses::class)
            ->middleware(['role:Instructor|instructor|Admin|admin|Super Admin'])
            ->name('manage');

        Route::get('/my', StudentLiveClasses::class)
            ->middleware(['role:Student|student|Admin|admin|Super Admin|Instructor|instructor'])
            ->name('my');

        Route::get('/{liveClass}/room', [LiveClassRoomController::class, 'show'])
            ->middleware(['check.enrollment:liveClass'])
            ->name('room');

        Route::get('/{liveClass}/recording', [LiveClassRoomController::class, 'recording'])
            ->middleware(['check.enrollment:liveClass'])
            ->name('recording');

        Route::post('/{liveClass}/end', [LiveClassRoomController::class, 'end'])
            ->middleware(['role:Instructor|instructor|Admin|admin|Super Admin'])
            ->name('end');
    });

    // Enrollment Management
    Route::prefix('enrollments')->name('enrollments.')->group(function () {
        Route::get('/', EnrollmentList::class)->name('index');
        Route::get('/create', CreateEnrollment::class)->name('create');
        Route::get('/{enrollment}/edit', EditEnrollment::class)->name('edit');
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

    Route::get('/course-categories', ListCategories::class)->name('course.categories');
    // Admin routes for astrologer management
    Route::get('/astrologers', ListAstrologers::class)->name('astrologers.list');
    Route::get('/astrologers/kyc-approved', KycApprovedAstrologers::class)->name('astrologers.kyc-approved');
    Route::get('/astrologers/kyc-pending', KycPendingAstrologers::class)->name('astrologers.kyc-pending');
    Route::get('/astrologers/kyc-rejected', KycRejectedAstrologers::class)->name('astrologers.kyc-rejected');
    Route::get('/astrologers/create', CreateAstrologer::class)->name('astrologers.create');
    Route::get('/astrologers/{astrologer}', ShowAstrologer::class)->name('astrologers.show');
    Route::get('/astrologers/{astrologer}/edit', EditAstrologer::class)->name('astrologers.edit');
    Route::get('/astrologers/profile/{identifier}', AstrologerProfilePage::class)
    ->name('astrologers.profile');

    // Admin routes for booking and slot management
        // Placeholder route for astrologer appointment start
        Route::get('/astrologer/appointment/start', function () {
            return 'Astrologer appointment start placeholder.';
        })->name('astrologer.appointment.start');
    Route::get('/bookings', ListBookings::class)->name('bookings.list');
    Route::get('/bookings/create', \App\Livewire\BookingManagement\CreateBooking::class)->name('bookings.create');
    Route::get('/bookings/{id}', ViewBooking::class)->name('bookings.view');
    Route::get('/slots', ListSlots::class)->name('slots.list');
    Route::get('/slots/create', CreateSlot::class)->name('slots.create');
    Route::get('/slots/{id}/edit', EditSlot::class)->name('slots.edit');



    Route::prefix('product')->group(function () {

        Route::prefix('category')->group(function () {
            Route::get('/', Categories::class)->middleware(['permission:List Category'])->name('category');
            Route::get('/create', CategoryCreate::class)->middleware(['permission:Create Category'])->name('category.create');
            Route::get('/edit/{id}', CategoryEdit::class)->middleware(['permission:Edit Category'])->name('category.edit');
        });

        Route::prefix('brand')->group(function () {
            Route::get('/', Brands::class)->middleware(['permission:List Brand'])->name('brand');
            Route::get('/create', BrandCreate::class)->middleware(['permission:Create Brand'])->name('brand.create');
            Route::get('/edit/{id}', BrandEdit::class)->middleware(['permission:Edit Brand'])->name('brand.edit');
        });


        Route::get('/product-grades', ProductGradeIndex::class)->name('product-grades');

        // Product Price Master
        Route::get('price-master', \App\Livewire\ProductPriceMasterManagement\Index::class)->name('price-master');

        Route::get('ratti-carat', RattiCarats::class)->name('ratti.carat');
        Route::get('ratti-carat/create', RattiCaratCreate::class)->name('ratti.carat.create');
        Route::get('ratti-carat/{id}/edit', RattiCaratEdit::class)->name('ratti.carat.edit');

        Route::get('/', Products::class)->name('product');
        Route::get('/create', ProductCreate::class)->name('product.create');
        Route::get('/{id}', ProductShow::class)->name('product.show');
        Route::get('/{id}/edit', ProductEdit::class)->name('product.edit');
    });

    // Orders
    Route::get('/orders', Orders::class)->name('orders');
    Route::get('/orders/{order}', OrderView::class)->name('admin.orders.view');

    Route::prefix('astrologer-abuse-reports')->name('astrologer-abuse-reports.')->middleware('role:Admin|Super Admin')->group(function () {
        Route::get('/', AstrologerAbuseReportsIndex::class)->name('index');
        Route::get('/{report}', AstrologerAbuseReportsView::class)->name('view');
    });

    // Orders
    Route::get('/support-tickets', SupportTickets::class)->name('support.tickets');
    Route::get('/support-tickets/{ticket}', SupportTicketView::class)->name('support.tickets.view');
});



Route::get('/create-storage-link', function () {

    $target = storage_path('app/public');
    $link   = public_path('storage');

    if (file_exists($link)) {
        return 'Storage link already exists';
    }

    if (function_exists('symlink')) {
        symlink($target, $link);
        return 'Storage link created successfully';
    }

    return 'Symlink function is disabled on this server';
});
require __DIR__ . '/auth.php';
