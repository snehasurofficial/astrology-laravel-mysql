<nav class="nxl-navigation">
    <div class="navbar-wrapper">

        {{-- LOGO --}}
        <div class="m-header">
            <a href="{{ route('dashboard') }}" class="b-brand">
                <img src="{{ asset('assets/images/logo-full.png') }}" class="logo logo-lg" style="width: 245px;" />
                <img src="{{ asset('assets/images/logo-abbr.png') }}" class="logo logo-sm" />
            </a>
        </div>

        <div class="navbar-content">
            <ul class="nxl-navbar">

                {{-- ================= MAIN ================= --}}
                <li class="nxl-item nxl-caption"><label>Main</label></li>

                <li class="nxl-item">
                    <a href="{{ route('dashboard') }}" class="nxl-link" wire:navigate>
                        <span class="nxl-micon bg-primary bg-opacity-10 rounded p-1">
                            <i class="feather-airplay text-white"></i>
                        </span>
                        <span class="nxl-mtext">Dashboard</span>
                    </a>
                </li>

                <li class="nxl-item">
                    <a href="{{ route('wallet.dashboard') }}" class="nxl-link" wire:navigate>
                        <span class="nxl-micon bg-success bg-opacity-10 rounded p-1">
                            <i class="feather-credit-card text-white"></i>
                        </span>
                        <span class="nxl-mtext">My Wallet</span>
                    </a>
                </li>

                <li class="nxl-item">
                    <a href="{{ route('refunds.index') }}" class="nxl-link" wire:navigate>
                        <span class="nxl-micon bg-info bg-opacity-10 rounded p-1">
                            <i class="feather-rotate-ccw text-white"></i>
                        </span>
                        <span class="nxl-mtext">My Refunds</span>
                    </a>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-warning bg-opacity-10 rounded p-1">
                            <i class="feather-search text-white"></i>
                        </span>
                        <span class="nxl-mtext">Search</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('search.global') }}" wire:navigate>
                                <i class="feather-search text-primary me-1"></i> Global Search
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('search.products') }}" wire:navigate>
                                <i class="feather-package text-warning me-1"></i> Search Products
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('search.courses') }}" wire:navigate>
                                <i class="feather-book text-info me-1"></i> Search Courses
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nxl-item">
                    <a href="{{ route('chat.index') }}" class="nxl-link" wire:navigate>
                        <span class="nxl-micon bg-success bg-opacity-10 rounded p-1">
                            <i class="feather-message-circle text-white"></i>
                        </span>
                        <span class="nxl-mtext">Support Chat</span>
                    </a>
                </li>

                @hasanyrole('Admin|Super Admin')
                <li class="nxl-item">
                    <a href="{{ route('chat.admin') }}" class="nxl-link" wire:navigate>
                        <span class="nxl-micon bg-danger bg-opacity-10 rounded p-1">
                            <i class="feather-headphones text-white"></i>
                        </span>
                        <span class="nxl-mtext">Admin Chat</span>
                    </a>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-indigo bg-opacity-10 rounded p-1">
                            <i class="feather-mail text-white"></i>
                        </span>
                        <span class="nxl-mtext">Email Campaigns</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('campaigns.index') }}" wire:navigate>
                                <i class="feather-list text-primary me-1"></i> All Campaigns
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('campaigns.create') }}" wire:navigate>
                                <i class="feather-plus-circle text-success me-1"></i> Create Campaign
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('campaigns.subscribers') }}" wire:navigate>
                                <i class="feather-users text-info me-1"></i> Subscribers
                            </a>
                        </li>
                    </ul>
                </li>
                @endhasanyrole

                {{-- ================= LMS ================= --}}
                <li class="nxl-item nxl-caption">
                    <label>Learning Management System</label>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-indigo bg-opacity-10 rounded p-1">
                            <i class="feather-book text-white"></i>
                        </span>
                        <span class="nxl-mtext">Courses</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>

                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('public.courses.index') }}" wire:navigate>
                                <i class="feather-search text-info me-1"></i> Browse Courses
                            </a>
                        </li>

                        @auth
                            <li class="nxl-item">
                                <a class="nxl-link" href="{{ route('profile') }}" wire:navigate>
                                    <i class="feather-user text-success me-1"></i> My Courses
                                </a>
                            </li>

                            @if(auth()->user()->hasAnyRole(['Instructor','Admin','Super Admin']))
                                <li class="nxl-item">
                                    <a class="nxl-link" href="{{ route('courses.index') }}" wire:navigate>
                                        <i class="feather-settings text-warning me-1"></i> Manage Courses
                                    </a>
                                </li>

                                <li class="nxl-item">
                                    <a class="nxl-link" href="{{ route('courses.create') }}" wire:navigate>
                                        <i class="feather-plus-circle text-primary me-1"></i> Create Course
                                    </a>
                                </li>

                                <li class="nxl-item">
                                    <a class="nxl-link" href="{{ route('course.categories') }}" wire:navigate>
                                        <i class="feather-tag text-secondary me-1"></i> Course Categories
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </li>

                {{-- ================= ENROLLMENTS ================= --}}
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-success bg-opacity-10 rounded p-1">
                            <i class="feather-users text-white"></i>
                        </span>
                        <span class="nxl-mtext">Enrollments</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('enrollments.index') }}" wire:navigate><i class="feather-list text-primary me-1"></i> All Enrollments</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('enrollments.create') }}" wire:navigate><i class="feather-plus text-success me-1"></i> Add Enrollment</a></li>
                    </ul>
                </li>

                {{-- ================= INSTRUCTORS ================= --}}
                @can('view instructors')
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-warning bg-opacity-10 rounded p-1">
                            <i class="feather-users text-white"></i>
                        </span>
                        <span class="nxl-mtext">Instructors</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('instructors.index') }}" wire:navigate>
                                <i class="feather-list text-primary me-1"></i> All Instructors
                            </a>
                        </li>
                        @can('create instructors')
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('instructors.create') }}" wire:navigate>
                                <i class="feather-plus text-success me-1"></i> Add Instructor
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcan

                {{-- ================= STUDENTS ================= --}}
                @can('view students')
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-primary bg-opacity-10 rounded p-1">
                            <i class="feather-user text-white"></i>
                        </span>
                        <span class="nxl-mtext">Students</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('students.index') }}" wire:navigate>
                                <i class="feather-list text-primary me-1"></i> All Students
                            </a>
                        </li>
                        @can('create students')
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('students.create') }}" wire:navigate>
                                <i class="feather-plus text-success me-1"></i> Add Student
                            </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcan
{{-- ================= ASTROLOGY ================= --}}
<li class="nxl-item nxl-caption">
    <label>Astrology Management</label>
</li>

<li class="nxl-item nxl-hasmenu {{ request()->routeIs('astrologers.*') ? 'active' : '' }}">
    <a href="javascript:void(0);" class="nxl-link {{ request()->routeIs('astrologers.*') ? 'active' : '' }}">
        <span class="nxl-micon bg-teal bg-opacity-10 rounded p-1">
            <i class="feather-star text-white"></i>
        </span>
        <span class="nxl-mtext">Astrology</span>
        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
    </a>

    <ul class="nxl-submenu">

        {{-- Astrologers --}}
        <li class="nxl-item {{ request()->routeIs('astrologers.list') ? 'active' : '' }}">
            <a class="nxl-link {{ request()->routeIs('astrologers.list') ? 'active' : '' }}" href="{{ route('astrologers.list') }}" wire:navigate>
                <i class="feather-users text-primary me-1"></i> All Astrologers
            </a>
        </li>

        <li class="nxl-item {{ request()->routeIs('astrologers.kyc-pending') ? 'active' : '' }}">
            <a class="nxl-link {{ request()->routeIs('astrologers.kyc-pending') ? 'active' : '' }}" href="{{ route('astrologers.kyc-pending') }}" wire:navigate>
                <i class="feather-alert-circle text-warning me-1"></i> KYC Pending
            </a>
        </li>

        <li class="nxl-item {{ request()->routeIs('astrologers.kyc-approved') ? 'active' : '' }}">
            <a class="nxl-link {{ request()->routeIs('astrologers.kyc-approved') ? 'active' : '' }}" href="{{ route('astrologers.kyc-approved') }}" wire:navigate>
                <i class="feather-check-circle text-success me-1"></i> KYC Approved
            </a>
        </li>

        <li class="nxl-item {{ request()->routeIs('astrologers.kyc-rejected') ? 'active' : '' }}">
            <a class="nxl-link {{ request()->routeIs('astrologers.kyc-rejected') ? 'active' : '' }}" href="{{ route('astrologers.kyc-rejected') }}" wire:navigate>
                <i class="feather-x-circle text-danger me-1"></i> KYC Rejected
            </a>
        </li>

        <li class="nxl-item {{ request()->routeIs('astrologers.create') ? 'active' : '' }}">
            <a class="nxl-link {{ request()->routeIs('astrologers.create') ? 'active' : '' }}" href="{{ route('astrologers.create') }}" wire:navigate>
                <i class="feather-user-plus text-success me-1"></i> Add Astrologer
            </a>
        </li>

        {{-- Divider --}}
        <li class="dropdown-divider my-1"></li>

        {{-- Bookings --}}
        <li class="nxl-item">
            <a class="nxl-link" href="{{ route('bookings.list') }}" wire:navigate>
                <i class="feather-calendar text-warning me-1"></i> All Bookings
            </a>
        </li>

        {{-- Slots --}}
        <li class="nxl-item">
            <a class="nxl-link" href="{{ route('slots.list') }}" wire:navigate>
                <i class="feather-clock text-info me-1"></i> Slots
            </a>
        </li>

        <li class="nxl-item">
            <a class="nxl-link" href="{{ route('slots.create') }}" wire:navigate>
                <i class="feather-plus-circle text-success me-1"></i> Create Slot
            </a>
        </li>

        {{-- Skills Management --}}
        <li class="dropdown-divider my-1"></li>
        <li class="nxl-item nxl-hasmenu">
            <a href="javascript:void(0);" class="nxl-link">
                <i class="feather-award text-primary me-1"></i> Skills Manage
                <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
            </a>
            <ul class="nxl-submenu">
                <li class="nxl-item">
                    <a class="nxl-link" href="{{ route('skills.index') }}" wire:navigate>
                        <i class="feather-list text-info me-1"></i> All Skills
                    </a>
                </li>
                <li class="nxl-item">
                    <a class="nxl-link" href="{{ route('skills.create') }}" wire:navigate>
                        <i class="feather-plus text-success me-1"></i> Add Skill
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</li>


                {{-- ================= ECOMMERCE ================= --}}
                <li class="nxl-item nxl-caption"><label>eCommerce</label></li>

                <li class="nxl-item">
                    <a href="{{ route('orders') }}" class="nxl-link" wire:navigate>
                        <span class="nxl-micon bg-warning bg-opacity-10 rounded p-1">
                            <i class="feather-package text-white"></i>
                        </span>
                        <span class="nxl-mtext">Orders</span>
                    </a>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-success bg-opacity-10 rounded p-1">
                            <i class="feather-shopping-cart text-white"></i>
                        </span>
                        <span class="nxl-mtext">Product Management</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        @can('View Category')
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('category') }}" wire:navigate><i class="feather-layers text-primary me-1"></i> Categories</a></li>
                        @endcan
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('brand') }}" wire:navigate><i class="feather-award text-warning me-1"></i> Brands</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('product') }}" wire:navigate><i class="feather-box text-success me-1"></i> Products</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('product-grades') }}" wire:navigate><i class="feather-star text-info me-1"></i> Product Grades</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('price-master') }}" wire:navigate><i class="feather-dollar-sign text-success me-1"></i> Product Price Master</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="#" wire:navigate><i class="feather-filter text-info me-1"></i> Filter Attributes</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('ratti.carat') }}" wire:navigate><i class="feather-filter text-info me-1"></i>Set Ratti Carat</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-danger bg-opacity-10 rounded p-1">
                            <i class="feather-alert-circle text-white"></i>
                        </span>
                        <span class="nxl-mtext">Invoices</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('invoice.list') }}" wire:navigate><i class="feather-file-text text-primary me-1"></i> All Invoices</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('invoice.create') }}"><i class="feather-plus text-success me-1"></i> Create Invoice</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-primary bg-opacity-10 rounded p-1">
                            <i class="feather-tag text-white"></i>
                        </span>
                        <span class="nxl-mtext">Coupons</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('coupons.index') }}" wire:navigate><i class="feather-list text-primary me-1"></i> All Coupons</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('coupons.create') }}" wire:navigate><i class="feather-plus text-success me-1"></i> Create Coupon</a></li>
                    </ul>
                </li>

                <li class="nxl-item">
                    <a href="{{ route('support.tickets') }}" class="nxl-link" wire:navigate>
                        <span class="nxl-micon bg-danger bg-opacity-10 rounded p-1">
                            <i class="feather-rotate-ccw text-white"></i>
                        </span>
                        <span class="nxl-mtext">Support Tickets</span>
                    </a>
                </li>

                @if(auth()->user()->hasAnyRole(['Admin','Super Admin']))
                    <li class="nxl-item">
                        <a href="{{ route('astrologer-abuse-reports.index') }}" class="nxl-link" wire:navigate>
                            <span class="nxl-micon bg-warning bg-opacity-10 rounded p-1">
                                <i class="feather-alert-triangle text-white"></i>
                            </span>
                            <span class="nxl-mtext">Abuse Reports</span>
                        </a>
                    </li>
                @endif

                {{-- ================= DONATION ================= --}}
                <li class="nxl-item nxl-caption"><label>Donation Management</label></li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-danger bg-opacity-10 rounded p-1">
                            <i class="feather-heart text-white"></i>
                        </span>
                        <span class="nxl-mtext">Donations</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('donations.index') }}" wire:navigate>All Donations</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('donations.create') }}" wire:navigate>Add Donation</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('donors.index') }}" wire:navigate>Donors</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('donation-campaigns.index') }}" wire:navigate>Campaigns</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('donation-reports') }}" wire:navigate>Reports</a></li>
                    </ul>
                </li>

                {{-- ================= CMS & ADMIN ================= --}}
                <li class="nxl-item nxl-caption"><label>CMS & Administration</label></li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-info bg-opacity-10 rounded p-1">
                            <i class="feather-edit text-white"></i>
                        </span>
                        <span class="nxl-mtext">Blog</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('blog.posts.index') }}" wire:navigate>All Posts</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('blog.posts.create') }}" wire:navigate>Create Post</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('blog.categories.index') }}" wire:navigate>Categories</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-secondary bg-opacity-10 rounded p-1">
                            <i class="feather-users text-white"></i>
                        </span>
                        <span class="nxl-mtext">Users & Accounts</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('users') }}" wire:navigate>Users</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('customers') }}" wire:navigate>Accounts</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('customer.create') }}" wire:navigate>Create Account</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-warning bg-opacity-10 rounded p-1">
                            <i class="feather-at-sign text-white"></i>
                        </span>
                        <span class="nxl-mtext">Email Templates</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('mail-templates.index') }}" wire:navigate>All Templates</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('mail-templates.create') }}" wire:navigate>Create Template</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon bg-dark bg-opacity-10 rounded p-1">
                            <i class="feather-settings text-white"></i>
                        </span>
                        <span class="nxl-mtext">Settings</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('settings.general') }}" wire:navigate>General Settings</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('settings.change-password') }}" wire:navigate>Change Password</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('plans') }}" wire:navigate>Plans & Pricing</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('settings.payment-gateways') }}" wire:navigate>Payment Gateways</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('roles') }}" wire:navigate>Roles</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('permissions') }}" wire:navigate>Permissions</a></li>
                    </ul>
                </li>

                @if(auth()->user()->hasAnyRole(['Admin','Super Admin']))
                    <li class="nxl-item">
                        <a href="{{ route('refunds.admin') }}" class="nxl-link" wire:navigate>
                            <span class="nxl-micon bg-danger bg-opacity-10 rounded p-1">
                                <i class="feather-rotate-ccw text-white"></i>
                            </span>
                            <span class="nxl-mtext">Refund Management</span>
                        </a>
                    </li>

                    <li class="nxl-item">
                        <a href="{{ route('reports.dashboard') }}" class="nxl-link" wire:navigate>
                            <span class="nxl-micon bg-success bg-opacity-10 rounded p-1">
                                <i class="feather-bar-chart-2 text-white"></i>
                            </span>
                            <span class="nxl-mtext">Reports & Analytics</span>
                        </a>
                    </li>
                @endif

            </ul>
        </div>
    </div>
</nav>
