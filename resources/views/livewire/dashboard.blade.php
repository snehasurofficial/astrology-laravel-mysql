<div class="nxl-content">

    <!-- ================= PAGE HEADER ================= -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Business Dashboard</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item">Dashboard</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex gap-2 align-items-center">
                    <button wire:click="refreshStats" class="btn btn-icon btn-light-brand">
                        <i class="feather-refresh-cw"></i>
                    </button>
                    <button class="btn btn-primary">
                        <i class="feather-download me-2"></i>
                        <span>Export Report</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- ================= PAGE HEADER END ================= -->
  <div class="main-content">
    <!-- ================= TODAY'S OVERVIEW ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card stretch stretch-full">
                <div class="card-body">
                    <div class="hstack justify-content-between mb-4">
                        <div>
                            <h5 class="fw-bold mb-1">Today's Snapshot</h5>
                            <span class="fs-12 text-muted">{{ \Carbon\Carbon::now()->format('l, F d, Y') }}</span>
                        </div>
                        <div class="avatar-text avatar-lg bg-soft-primary text-primary">
                            <i class="feather-calendar"></i>
                        </div>
                    </div>
                    <div class="row g-4">
                        <div class="col-xl-4 col-md-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-text avatar-lg bg-soft-success text-success">
                                    <i class="feather-dollar-sign"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0 fw-medium">Today's Revenue</p>
                                    <h4 class="fw-bold mb-0">₹{{ number_format($todayRevenue, 2) }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-text avatar-lg bg-soft-warning text-warning">
                                    <i class="feather-shopping-bag"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0 fw-medium">Today's Orders</p>
                                    <h4 class="fw-bold mb-0">{{ $todayOrders }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-4 col-md-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-text avatar-lg bg-soft-info text-info">
                                    <i class="feather-calendar"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0 fw-medium">Today's Bookings</p>
                                    <h4 class="fw-bold mb-0">{{ $todayBookings }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================= TODAY'S OVERVIEW END ================= -->

    <!-- ================= E-COMMERCE MODULE ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-sm bg-primary text-white me-3">
                            <i class="feather-shopping-cart"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">E-Commerce Overview</h5>
                            <span class="fs-12 text-muted">Online store performance metrics</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="avatar-text avatar-md bg-soft-success text-success">
                                    <i class="feather-trending-up"></i>
                                </div>
                                <span class="badge {{ $revenueGrowth >= 0 ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">
                                    <i class="feather-{{ $revenueGrowth >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                                    {{ number_format(abs($revenueGrowth), 1) }}%
                                </span>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Total Revenue</p>
                                <h3 class="fw-bolder mb-2">₹{{ number_format($totalRevenue, 2) }}</h3>
                                <span class="fs-11 text-muted">This month: <span class="text-dark fw-semibold">₹{{ number_format($monthlyRevenue, 2) }}</span></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-primary text-primary mb-3">
                                <i class="feather-shopping-bag"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Total Orders</p>
                                <h3 class="fw-bolder mb-2">{{ $totalOrders }}</h3>
                                <div class="hstack gap-2">
                                    <span class="badge bg-soft-warning text-warning">{{ $pendingOrders }} Pending</span>
                                    <span class="badge bg-soft-success text-success">{{ $completedOrders }} Done</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-info text-info mb-3">
                                <i class="feather-package"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Products</p>
                                <h3 class="fw-bolder mb-2">{{ $totalProducts }}</h3>
                                <div class="hstack gap-2">
                                    <span class="badge bg-soft-success text-success">{{ $activeProducts }} Active</span>
                                    @if($lowStockProducts > 0)
                                        <span class="badge bg-soft-danger text-danger">{{ $lowStockProducts }} Low</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-warning text-warning mb-3">
                                <i class="feather-bar-chart-2"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Avg Order Value</p>
                                <h3 class="fw-bolder mb-3">₹{{ number_format($averageOrderValue, 2) }}</h3>
                                <a href="{{ route('orders') }}" class="btn btn-sm btn-light-brand w-100">
                                    <i class="feather-arrow-right me-2"></i>View Orders
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================= E-COMMERCE MODULE END ================= -->

    <!-- ================= ASTROLOGY CONSULTATION MODULE ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-sm bg-warning text-white me-3">
                            <i class="feather-star"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Astrology Consultation</h5>
                            <span class="fs-12 text-muted">Booking & consultation analytics</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div class="avatar-text avatar-md bg-soft-warning text-warning">
                                    <i class="feather-calendar"></i>
                                </div>
                                <span class="badge {{ $bookingsGrowth >= 0 ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">
                                    <i class="feather-{{ $bookingsGrowth >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                                    {{ number_format(abs($bookingsGrowth), 1) }}%
                                </span>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Total Bookings</p>
                                <h3 class="fw-bolder mb-2">{{ $totalBookings }}</h3>
                                <div class="hstack gap-2">
                                    <span class="badge bg-soft-warning text-warning">{{ $pendingBookings }} Pending</span>
                                    <span class="badge bg-soft-success text-success">{{ $completedBookings }} Done</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-primary text-primary mb-3">
                                <i class="feather-users"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Astrologers</p>
                                <h3 class="fw-bolder mb-2">{{ $totalAstrologers }}</h3>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge badge-phoenix badge-phoenix-success">
                                        <i class="feather-radio" style="font-size: 10px;"></i> {{ $activeAstrologers }} Online
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-success text-success mb-3">
                                <i class="feather-dollar-sign"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Booking Revenue</p>
                                <h3 class="fw-bolder mb-3">₹{{ number_format($bookingsRevenue, 2) }}</h3>
                                <a href="{{ route('bookings.list') }}" class="btn btn-sm btn-light-brand w-100">
                                    <i class="feather-arrow-right me-2"></i>View Bookings
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-info text-info mb-3">
                                <i class="feather-award"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Top Astrologers</p>
                                @if($topAstrologers->count() > 0)
                                    <div class="mt-3">
                                        @foreach($topAstrologers->take(2) as $astrologer)
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <span class="fs-13 fw-medium text-dark">{{ Str::limit($astrologer->name, 15) }}</span>
                                                <span class="badge bg-soft-info text-info">{{ $astrologer->bookings_count }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="fs-12 text-muted mt-3 mb-0">No data available</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================= ASTROLOGY CONSULTATION MODULE END ================= -->

    <!-- ================= LMS MODULE ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-sm bg-info text-white me-3">
                            <i class="feather-book-open"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Learning Management System</h5>
                            <span class="fs-12 text-muted">Courses & enrollment tracking</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-info text-info mb-3">
                                <i class="feather-book"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Total Courses</p>
                                <h3 class="fw-bolder mb-2">{{ $totalCourses }}</h3>
                                <span class="badge bg-soft-success text-success">{{ $activeCourses }} Active</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-primary text-primary mb-3">
                                <i class="feather-users"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Total Enrollments</p>
                                <h3 class="fw-bolder mb-2">{{ $totalEnrollments }}</h3>
                                <span class="fs-11 text-muted">Active students</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-success text-success mb-3">
                                <i class="feather-trending-up"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Course Revenue</p>
                                <h3 class="fw-bolder mb-2">₹{{ number_format($coursesRevenue, 2) }}</h3>
                                <span class="fs-11 text-muted">Potential income</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-warning text-warning mb-3">
                                <i class="feather-layers"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Recent Courses</p>
                                @if($recentCourses->count() > 0)
                                    <div class="mt-3">
                                        @foreach($recentCourses->take(2) as $course)
                                            <div class="mb-2">
                                                <span class="fs-13 fw-medium text-dark d-block">• {{ Str::limit($course->title, 25) }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="fs-12 text-muted mt-3 mb-0">No courses available</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================= LMS MODULE END ================= -->

    <!-- ================= DONATION MODULE ================= -->
    <div class="row">
        <div class="col-12">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-sm bg-success text-white me-3">
                            <i class="feather-heart"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0">Donations & Fundraising</h5>
                            <span class="fs-12 text-muted">Campaign performance & donor insights</span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-success text-success mb-3">
                                <i class="feather-dollar-sign"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Total Donations</p>
                                <h3 class="fw-bolder mb-2">₹{{ number_format($totalDonations, 2) }}</h3>
                                <span class="fs-11 text-muted">This month: <span class="text-dark fw-semibold">₹{{ number_format($donationsThisMonth, 2) }}</span></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-primary text-primary mb-3">
                                <i class="feather-target"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Active Campaigns</p>
                                <h3 class="fw-bolder mb-2">{{ $activeCampaigns }}</h3>
                                <div class="d-flex align-items-center gap-1">
                                    <i class="feather-users fs-12 text-muted"></i>
                                    <span class="fs-11 text-muted">{{ $totalDonors }} Total Donors</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-info text-info mb-3">
                                <i class="feather-trending-up"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Goal Progress</p>
                                <h3 class="fw-bolder mb-2">{{ number_format($donationGoalProgress, 1) }}%</h3>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ min($donationGoalProgress, 100) }}%" aria-valuenow="{{ $donationGoalProgress }}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card border border-dashed h-100">
                        <div class="card-body">
                            <div class="avatar-text avatar-md bg-soft-warning text-warning mb-3">
                                <i class="feather-gift"></i>
                            </div>
                            <div>
                                <p class="text-muted mb-1 fw-medium">Recent Donations</p>
                                @if($recentDonations->count() > 0)
                                    <div class="mt-3">
                                        @foreach($recentDonations->take(2) as $donation)
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <span class="fs-13 fw-medium text-dark">₹{{ number_format($donation->amount, 0) }}</span>
                                                <span class="fs-11 text-muted">{{ Str::limit($donation->donor->name ?? 'Anonymous', 12) }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="fs-12 text-muted mt-3 mb-0">No donations yet</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================= DONATION MODULE END ================= -->

    <!-- ================= CUSTOMER & INVOICES & BLOG ================= -->
    <div class="row">
        <div class="col-xl-4 col-md-6">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-sm bg-soft-primary text-primary me-2">
                            <i class="feather-users"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Customer Analytics</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="d-flex align-items-center justify-content-center mb-2">
                            <h2 class="fw-bolder mb-0 me-2">{{ $totalCustomers }}</h2>
                            <span class="badge {{ $customerGrowth >= 0 ? 'bg-soft-success text-success' : 'bg-soft-danger text-danger' }}">
                                <i class="feather-{{ $customerGrowth >= 0 ? 'trending-up' : 'trending-down' }} me-1"></i>{{ number_format(abs($customerGrowth), 1) }}%
                            </span>
                        </div>
                        <p class="text-muted fs-12 mb-0">Total Customers</p>
                    </div>
                    <div class="alert alert-soft-primary mb-0">
                        <div class="d-flex align-items-center">
                            <div class="avatar-text avatar-sm bg-soft-primary text-primary me-3">
                                <i class="feather-user-plus"></i>
                            </div>
                            <div>
                                <p class="fw-bold mb-0">{{ $newCustomersThisMonth }}</p>
                                <p class="fs-11 text-muted mb-0">New customers this month</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-sm bg-soft-warning text-warning me-2">
                            <i class="feather-file-text"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Invoice Summary</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center p-3 border border-dashed rounded">
                                <h4 class="fw-bold text-primary mb-1">{{ $totalInvoices }}</h4>
                                <p class="fs-11 text-muted mb-0">Total</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 border border-dashed rounded bg-soft-success">
                                <h4 class="fw-bold text-success mb-1">{{ $paidInvoices }}</h4>
                                <p class="fs-11 text-muted mb-0">Paid</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 border border-dashed rounded bg-soft-warning">
                                <h4 class="fw-bold text-warning mb-1">{{ $pendingInvoices }}</h4>
                                <p class="fs-11 text-muted mb-0">Pending</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center p-3 border border-dashed rounded bg-soft-danger">
                                <h4 class="fw-bold text-danger mb-1">{{ $overdueInvoices }}</h4>
                                <p class="fs-11 text-muted mb-0">Overdue</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-12">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-sm bg-soft-info text-info me-2">
                            <i class="feather-edit"></i>
                        </div>
                        <h6 class="fw-bold mb-0">Blog Statistics</h6>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-4">
                            <div class="text-center p-3 border border-dashed rounded">
                                <h4 class="fw-bold mb-1">{{ $totalBlogPosts }}</h4>
                                <p class="fs-11 text-muted mb-0">Total</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center p-3 border border-dashed rounded bg-soft-success">
                                <h4 class="fw-bold text-success mb-1">{{ $publishedPosts }}</h4>
                                <p class="fs-11 text-muted mb-0">Published</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="text-center p-3 border border-dashed rounded bg-soft-warning">
                                <h4 class="fw-bold text-warning mb-1">{{ $draftPosts }}</h4>
                                <p class="fs-11 text-muted mb-0">Drafts</p>
                            </div>
                        </div>
                    </div>
                    <div class="alert alert-soft-info mt-3 mb-0">
                        <p class="fs-12 mb-0"><i class="feather-info me-2"></i>Content management overview</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================= CUSTOMER & INVOICES & BLOG END ================= -->


    <!-- ================= RECENT ACTIVITY ================= -->
    <div class="row">
        <div class="col-xl-6">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="avatar-text avatar-sm bg-soft-primary text-primary me-2">
                                <i class="feather-shopping-cart"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Recent Orders</h6>
                        </div>
                        <a href="{{ route('orders') }}" class="btn btn-sm btn-light-brand">
                            <i class="feather-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($recentOrders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <tbody>
                                    @foreach($recentOrders as $order)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-text avatar-sm bg-soft-primary text-primary">
                                                        <i class="feather-file-text"></i>
                                                    </div>
                                                    <div>
                                                        <p class="fw-semibold mb-0">{{ $order->order_number ?? '#'.$order->id }}</p>
                                                        <span class="fs-12 text-muted">{{ $order->user->name ?? 'N/A' }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <p class="fw-bold mb-1">₹{{ number_format($order->total_amount, 2) }}</p>
                                                <span class="badge badge-phoenix badge-phoenix-{{ $order->order_status === 'delivered' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($order->order_status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-5 text-center">
                            <div class="avatar-text avatar-lg bg-soft-primary text-primary mx-auto mb-3">
                                <i class="feather-shopping-cart"></i>
                            </div>
                            <p class="text-muted mb-0">No recent orders found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="avatar-text avatar-sm bg-soft-warning text-warning me-2">
                                <i class="feather-calendar"></i>
                            </div>
                            <h6 class="fw-bold mb-0">Recent Bookings</h6>
                        </div>
                        <a href="{{ route('bookings.list') }}" class="btn btn-sm btn-light-brand">
                            <i class="feather-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($recentBookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <tbody>
                                    @foreach($recentBookings as $booking)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <div class="avatar-text avatar-sm bg-soft-warning text-warning">
                                                        <i class="feather-user"></i>
                                                    </div>
                                                    <div>
                                                        <p class="fw-semibold mb-0">{{ $booking->name ?? $booking->user->name ?? 'N/A' }}</p>
                                                        <span class="fs-12 text-muted">{{ $booking->astrologer->name ?? 'N/A' }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <p class="text-muted fs-12 mb-1">{{ \Carbon\Carbon::parse($booking->scheduled_at)->format('M d, Y') }}</p>
                                                <span class="badge badge-phoenix badge-phoenix-{{ $booking->status === 'completed' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-5 text-center">
                            <div class="avatar-text avatar-lg bg-soft-warning text-warning mx-auto mb-3">
                                <i class="feather-calendar"></i>
                            </div>
                            <p class="text-muted mb-0">No recent bookings found</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- ================= RECENT ACTIVITY END ================= -->
</div>
</div>
