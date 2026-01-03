<nav class="nxl-navigation">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('dashboard') }}" class="b-brand">
                <img src="assets/images/logo-full.png" alt="" class="logo logo-lg" />
                <img src="assets/images/logo-abbr.png" alt="" class="logo logo-sm" />
            </a>
        </div>

        <div class="navbar-content">
            <ul class="nxl-navbar">

                {{-- ================= DASHBOARD ================= --}}
                <li class="nxl-item nxl-caption">
                    <label>Main</label>
                </li>
                <li class="nxl-item">
                    <a href="{{ route('dashboard') }}" class="nxl-link" wire:navigate>
                        <span class="nxl-micon"><i class="feather-airplay"></i></span>
                        <span class="nxl-mtext">Dashboard</span>
                    </a>
                </li>

                {{-- ================= LMS ================= --}}
                <li class="nxl-item nxl-caption">
                    <label>Learning Management System</label>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-book"></i></span>
                        <span class="nxl-mtext">Courses</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('public.courses.index') }}" wire:navigate>
                                Browse Courses

                
                            </a>
                        </li>

                        @auth
                            <li class="nxl-item">
                                <a class="nxl-link" href="{{ route('profile') }}" wire:navigate>
                                    My Courses
                                </a>
                            </li>

                            @if(auth()->user()->hasAnyRole(['Instructor','Admin','Super Admin']))
                                <li class="nxl-item">
                                    <a class="nxl-link" href="{{ route('courses.index') }}" wire:navigate>
                                        Manage Courses
                                    </a>
                                </li>
                                <li class="nxl-item">
                                    <a class="nxl-link" href="{{ route('courses.create') }}" wire:navigate>
                                        Create Course
                                    </a>
                                </li>
                                <li class="nxl-item">
                                    <a class="nxl-link" href="{{ route('course-categories') }}" wire:navigate>
                                        Course Categories
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-users"></i></span>
                        <span class="nxl-mtext">Enrollments</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('enrollments.index') }}" wire:navigate>
                                All Enrollments
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('enrollments.create') }}" wire:navigate>
                                Add Enrollment
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- ================= E-COMMERCE ================= --}}
                <li class="nxl-item nxl-caption">
                    <label>eCommerce</label>
                </li>

                <li class="nxl-item ">
                    <a href="{{route('orders')}}" class="nxl-link" wire:navigate>
                        <span class="nxl-micon"><i class="feather-package"></i></span>
                        <span class="nxl-mtext">Orders</span><span class="nxl-arrow"></span>
                    </a>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-shopping-cart"></i></span>
                        <span class="nxl-mtext">Product Management</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('category') }}" wire:navigate>Categories</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('brand') }}" wire:navigate>Brands</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('product') }}" wire:navigate>Products</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('tasks.create') }}" wire:navigate>Filter Attributes</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-alert-circle"></i></span>
                        <span class="nxl-mtext">Invoices</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('invoice.list') }}" wire:navigate>All Invoices</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('invoice.create') }}">Create Invoice</a></li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-tag"></i></span>
                        <span class="nxl-mtext">Coupons</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('coupons.index') }}" wire:navigate>All Coupons</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('coupons.create') }}" wire:navigate>Create Coupon</a></li>
                    </ul>
                </li>

                {{-- ================= ASTROLOGER CONSULTANCY ================= --}}
                @if(auth()->user()->hasAnyRole(['Admin','Super Admin']))
                    <li class="nxl-item nxl-caption">
                        <label>Astrologer Consultancy</label>
                    </li>

                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-users"></i></span>
                            <span class="nxl-mtext">Astrologers</span>
                            <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('astrologers.list') }}" wire:navigate>List Astrologers</a></li>
                        </ul>
                    </li>

                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-calendar"></i></span>
                            <span class="nxl-mtext">Bookings</span>
                            <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('bookings.list') }}" wire:navigate>List Bookings</a></li>
                        </ul>
                    </li>

                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-clock"></i></span>
                            <span class="nxl-mtext">Slots</span>
                            <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('slots.list') }}" wire:navigate>List Slots</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('slots.create') }}" wire:navigate>Create Slot</a></li>
                        </ul>
                    </li>
                @endif
{{-- ================= DONATION MANAGEMENT ================= --}}
<li class="nxl-item nxl-caption">
    <label>Donation Management</label>
</li>

<li class="nxl-item nxl-hasmenu">
    <a href="javascript:void(0);" class="nxl-link">
        <span class="nxl-micon"><i class="feather-heart"></i></span>
        <span class="nxl-mtext">Donations</span>
        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
    </a>
    <ul class="nxl-submenu">
        <li class="nxl-item">
            <a class="nxl-link" href="{{ route('donations.index') }}" wire:navigate>
                All Donations
            </a>
        </li>

        <li class="nxl-item">
            <a class="nxl-link" href="{{ route('donations.create') }}" wire:navigate>
                Add Donation
            </a>
        </li>

        <li class="nxl-item">
            <a class="nxl-link" href="{{ route('donors.index') }}" wire:navigate>
                Donors
            </a>
        </li>

        <li class="nxl-item">
            <a class="nxl-link" href="{{ route('donation-campaigns.index') }}" wire:navigate>
                Campaigns
            </a>
        </li>

        <li class="nxl-item">
            <a class="nxl-link" href="{{ route('donation-reports') }}" wire:navigate>
                Reports
            </a>
        </li>
    </ul>
</li>

                {{-- ================= CMS / ADMIN ================= --}}
                <li class="nxl-item nxl-caption">
                    <label>CMS & Administration</label>
                </li>
<li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-edit"></i></span>
                        <span class="nxl-mtext">Blog</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('blog.posts.index') }}" wire:navigate>All Posts</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('blog.posts.create') }}" wire:navigate>Create Post</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('blog.categories.index') }}" wire:navigate>Categories</a></li>
                    </ul>
                </li>
                <li class="nxl-item nxl-hasmenu">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-users"></i></span>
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
                        <span class="nxl-micon"><i class="feather-at-sign"></i></span>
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
                        <span class="nxl-micon"><i class="feather-settings"></i></span>
                        <span class="nxl-mtext">Settings</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('plans') }}" wire:navigate>Plans & Pricing</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('roles') }}" wire:navigate>Roles</a></li>
                        <li class="nxl-item"><a class="nxl-link" href="{{ route('permissions') }}" wire:navigate>Permissions</a></li>
                    </ul>
                </li>

            </ul>
        </div>
    </div>
</nav>
