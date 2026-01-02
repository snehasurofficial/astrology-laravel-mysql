    <nav class="nxl-navigation">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="index.html" class="b-brand">
                    <!-- ========   change your logo hear   ============ -->
                    <img src="assets/images/logo-full.png" alt="" class="logo logo-lg" />
                    <img src="assets/images/logo-abbr.png" alt="" class="logo logo-sm" />
                </a>
            </div>
            <div class="navbar-content">
                <ul class="nxl-navbar">
                    <li class="nxl-item nxl-caption">
                        <label>Navigation</label>
                    </li>
                    <li class="nxl-item ">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-airplay"></i></span>
                            <span class="nxl-mtext">Dashboards</span><span class="nxl-arrow"></span>
                        </a>

                    </li>
 @if(auth()->user()->hasAnyRole(['Admin','Super Admin']))
                                <li class="nxl-item nxl-hasmenu">
                                    <a href="javascript:void(0);" class="nxl-link">
                                        <span class="nxl-micon"><i class="feather-users"></i></span>
                                        <span class="nxl-mtext">Astrologer Management</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                    </a>
                                    <ul class="nxl-submenu">
                                        <li class="nxl-item"><a class="nxl-link" href="{{ route('astrologers.list') }}" wire:navigate>List Astrologers</a></li>
                                    </ul>
                                </li>
                                <li class="nxl-item nxl-hasmenu">
                                    <a href="javascript:void(0);" class="nxl-link">
                                        <span class="nxl-micon"><i class="feather-calendar"></i></span>
                                        <span class="nxl-mtext">Booking Management</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                    </a>
                                    <ul class="nxl-submenu">
                                        <li class="nxl-item"><a class="nxl-link" href="{{ route('bookings.list') }}" wire:navigate>List Bookings</a></li>
                                    </ul>
                                </li>
                                <li class="nxl-item nxl-hasmenu">
                                    <a href="javascript:void(0);" class="nxl-link">
                                        <span class="nxl-micon"><i class="feather-clock"></i></span>
                                        <span class="nxl-mtext">Slot Management</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                                    </a>
                                    <ul class="nxl-submenu">
                                        <li class="nxl-item"><a class="nxl-link" href="{{ route('slots.list') }}" wire:navigate>List Slots</a></li>
                                        <li class="nxl-item"><a class="nxl-link" href="{{ route('slots.create') }}" wire:navigate>Create Slot</a></li>
                                    </ul>
                                </li>
                                @endif
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-book"></i></span>
                            <span class="nxl-mtext">Courses</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('public.courses.index') }}" wire:navigate>Browse Courses</a></li>
                            @auth

                                <li class="nxl-item"><a class="nxl-link" href="{{ route('profile') }}" wire:navigate>My Courses</a></li>
                                @if(auth()->user()->hasAnyRole(['Instructor','Admin','Super Admin']))
                                    <li class="nxl-item"><a class="nxl-link" href="{{ route('courses.index') }}" wire:navigate>Instructor: Manage Courses</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="{{ route('courses.create') }}" wire:navigate>Create Course</a></li>
                                    <li class="nxl-item"><a class="nxl-link" href="{{ route('course-categories') }}" wire:navigate>Manage Categories</a></li>
                                @endif
                            @endauth
                        </ul>
                    </li>

                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-users"></i></span>
                            <span class="nxl-mtext">Accounts</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('customers')}}" wire:navigate>All Accounts</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('customer.create')}}" wire:navigate>Create New Account</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="#">Transaction History</a></li>
                        </ul>
                    </li>
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-at-sign"></i></span>
                            <span class="nxl-mtext">Email Templates</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('mail-templates.index')}}" wire:navigate>All Templates</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('mail-templates.create')}}" wire:navigate>Create New Template</a></li>
                        </ul>
                    </li>
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-users"></i></span>
                            <span class="nxl-mtext">Users</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('users')}}" wire:navigate>All Users</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('user.create')}}" wire:navigate>Create New User</a></li>
                        </ul>
                    </li>
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-users"></i></span>
                            <span class="nxl-mtext">Coupon</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('coupons.index') }}" wire:navigate>All Coupons</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('coupons.create') }}" wire:navigate>Create New Coupon</a></li>
                        </ul>
                    </li>
                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-alert-circle"></i></span>
                            <span class="nxl-mtext">Invoices</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('invoice.list')}}" wire:navigate>All Invoices</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('invoice.create')}}">Create New Invoice</a></li>
                        </ul>
                    </li>


                    <li class="nxl-item nxl-hasmenu">
                        <a href="javascript:void(0);" class="nxl-link">
                            <span class="nxl-micon"><i class="feather-settings"></i></span>
                            <span class="nxl-mtext">Settings</span><span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                        </a>
                        <ul class="nxl-submenu">
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('plans')}}" wire:navigate>Plans & Pricing</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('roles')}}" wire:navigate>Roles</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="{{ route('permissions')}}" wire:navigate>Permissions</a></li>
                            {{-- <li class="nxl-item"><a class="nxl-link" href="settings-email.html">Email</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="settings-tasks.html">Tasks</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="settings-leads.html">Leads</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="settings-support.html">Support</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="settings-finance.html">Finance</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="settings-gateways.html">Gateways</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="settings-customers.html">Customers</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="settings-localization.html">Localization</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="settings-recaptcha.html">reCAPTCHA</a></li>
                            <li class="nxl-item"><a class="nxl-link" href="settings-miscellaneous.html">Miscellaneous</a></li> --}}
                        </ul>
                    </li>

                </ul>

            </div>
        </div>
    </nav>
