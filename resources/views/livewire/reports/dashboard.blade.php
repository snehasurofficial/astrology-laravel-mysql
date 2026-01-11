<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Reports & Analytics</h5>
            </div>
            <ul class="breadcrumb ms-3">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" wire:navigate>Home</a></li>
                <li class="breadcrumb-item">Reports</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto d-flex align-items-center gap-2">
            <button wire:click="loadReports" class="btn btn-outline-primary" wire:loading.attr="disabled" wire:target="loadReports">
                <span wire:loading wire:target="loadReports" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                <i wire:loading.remove wire:target="loadReports" class="feather-refresh-cw me-2"></i>
                Refresh
            </button>
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">

                <div class="card stretch stretch-full">
                    <div class="card-body p-4">

        <!-- Date Filter Section -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Quick Filters</label>
                        <select wire:model.live="quickFilter" class="form-select">
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="this_week">This Week</option>
                            <option value="last_week">Last Week</option>
                            <option value="this_month">This Month</option>
                            <option value="last_month">Last Month</option>
                            <option value="last_30_days">Last 30 Days</option>
                            <option value="last_90_days">Last 90 Days</option>
                            <option value="this_year">This Year</option>
                            <option value="custom">Custom Range</option>
                        </select>
                    </div>

                    @if($quickFilter === 'custom')
                        <div class="col-md-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" wire:model="startDate" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">End Date</label>
                            <input type="date" wire:model="endDate" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <button wire:click="applyCustomDateRange" class="btn btn-primary w-100">
                                <i class="feather-filter me-2"></i>Apply Filter
                            </button>
                        </div>
                    @else
                        <div class="col-md-6">
                            <div class="alert alert-info mb-0">
                                <i class="feather-calendar me-2"></i>
                                Showing data from <strong>{{ Carbon\Carbon::parse($startDate)->format('M d, Y') }}</strong> 
                                to <strong>{{ Carbon\Carbon::parse($endDate)->format('M d, Y') }}</strong>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button wire:click="loadReports" class="btn btn-outline-primary w-100" wire:loading.attr="disabled" wire:target="loadReports">
                                <span wire:loading wire:target="loadReports" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                <i wire:loading.remove wire:target="loadReports" class="feather-refresh-cw me-2"></i>Refresh
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Period Comparison Card -->
        @if(!empty($comparison))
        <div class="card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-white">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="text-white mb-2">Period Comparison</h5>
                        <div class="d-flex align-items-center">
                            <div class="me-4">
                                <small class="opacity-75">Current Period</small>
                                <h3 class="text-white mb-0">₹{{ number_format($comparison['current_period']['revenue'], 2) }}</h3>
                            </div>
                            <div>
                                <small class="opacity-75">Previous Period</small>
                                <h4 class="text-white mb-0">₹{{ number_format($comparison['previous_period']['revenue'], 2) }}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="d-inline-block bg-white bg-opacity-25 rounded-3 px-4 py-3">
                            @if($comparison['trend'] === 'up')
                                <i class="feather-trending-up text-white" style="font-size: 2rem;"></i>
                                <h3 class="text-white mb-0 mt-2">+{{ number_format($comparison['change_percentage'], 2) }}%</h3>
                            @elseif($comparison['trend'] === 'down')
                                <i class="feather-trending-down text-white" style="font-size: 2rem;"></i>
                                <h3 class="text-white mb-0 mt-2">{{ number_format($comparison['change_percentage'], 2) }}%</h3>
                            @else
                                <i class="feather-minus text-white" style="font-size: 2rem;"></i>
                                <h3 class="text-white mb-0 mt-2">0%</h3>
                            @endif
                            <small class="text-white opacity-75">vs Previous Period</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Revenue Overview Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-2">Total Revenue</p>
                                <h3 class="mb-0">₹{{ number_format($stats['revenue']['total'] ?? 0, 2) }}</h3>
                            </div>
                            <div class="avatar-text avatar-lg bg-primary-subtle text-primary">
                                <i class="feather-dollar-sign"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-2">Orders Revenue</p>
                                <h3 class="mb-0">₹{{ number_format($stats['revenue']['orders'] ?? 0, 2) }}</h3>
                                <small class="text-success">{{ $revenueBreakdown['orders_percentage'] ?? 0 }}% of total</small>
                            </div>
                            <div class="avatar-text avatar-lg bg-warning-subtle text-warning">
                                <i class="feather-shopping-cart"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-2">Bookings Revenue</p>
                                <h3 class="mb-0">₹{{ number_format($stats['revenue']['bookings'] ?? 0, 2) }}</h3>
                                <small class="text-info">{{ $revenueBreakdown['bookings_percentage'] ?? 0 }}% of total</small>
                            </div>
                            <div class="avatar-text avatar-lg bg-info-subtle text-info">
                                <i class="feather-calendar"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted mb-2">Courses Revenue</p>
                                <h3 class="mb-0">₹{{ number_format($stats['revenue']['courses'] ?? 0, 2) }}</h3>
                                <small class="text-primary">{{ $revenueBreakdown['courses_percentage'] ?? 0 }}% of total</small>
                            </div>
                            <div class="avatar-text avatar-lg bg-success-subtle text-success">
                                <i class="feather-book"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards Row -->
        <div class="row mb-4">
            <!-- Orders Stats -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">Orders</h6>
                        <h4 class="mb-3">{{ $stats['orders']['total_count'] ?? 0 }}</h4>
                        <div class="small">
                            <span class="badge bg-success-subtle text-success">{{ $stats['orders']['completed_count'] ?? 0 }} Completed</span>
                            <span class="badge bg-warning-subtle text-warning ms-1">{{ $stats['orders']['pending_count'] ?? 0 }} Pending</span>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Avg Order: ₹{{ number_format($stats['orders']['average_order_value'] ?? 0, 2) }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bookings Stats -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">Bookings</h6>
                        <h4 class="mb-3">{{ $stats['bookings']['total_count'] ?? 0 }}</h4>
                        <div class="small">
                            <span class="badge bg-success-subtle text-success">{{ $stats['bookings']['completed_count'] ?? 0 }} Completed</span>
                            <span class="badge bg-info-subtle text-info ms-1">{{ $stats['bookings']['confirmed_count'] ?? 0 }} Confirmed</span>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Avg Booking: ₹{{ number_format($stats['bookings']['average_booking_value'] ?? 0, 2) }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enrollments Stats -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">Enrollments</h6>
                        <h4 class="mb-3">{{ $stats['courses']['total_enrollments'] ?? 0 }}</h4>
                        <div class="small">
                            <span class="badge bg-success-subtle text-success">{{ $stats['courses']['active_enrollments'] ?? 0 }} Active</span>
                            <span class="badge bg-secondary-subtle text-secondary ms-1">{{ $stats['courses']['completed_enrollments'] ?? 0 }} Completed</span>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Avg Value: ₹{{ number_format($stats['courses']['average_enrollment_value'] ?? 0, 2) }}</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Donations Stats -->
            <div class="col-lg-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted mb-3">Donations</h6>
                        <h4 class="mb-3">{{ $stats['donations']['total_count'] ?? 0 }}</h4>
                        <div class="small">
                            <span class="badge bg-success-subtle text-success">{{ $stats['donations']['completed_count'] ?? 0 }} Completed</span>
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">Avg Donation: ₹{{ number_format($stats['donations']['average_donation'] ?? 0, 2) }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-4">
            <!-- Daily Revenue Trend -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Daily Revenue Trend</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueTrendChart" height="100"></canvas>
                    </div>
                </div>
            </div>

            <!-- Revenue Breakdown Pie Chart -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Revenue Breakdown</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueBreakdownChart"></canvas>
                        <div class="mt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="feather-circle text-warning"></i> Orders</span>
                                <strong>{{ $revenueBreakdown['orders_percentage'] ?? 0 }}%</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="feather-circle text-info"></i> Bookings</span>
                                <strong>{{ $revenueBreakdown['bookings_percentage'] ?? 0 }}%</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="feather-circle text-success"></i> Courses</span>
                                <strong>{{ $revenueBreakdown['courses_percentage'] ?? 0 }}%</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="feather-circle text-danger"></i> Donations</span>
                                <strong>{{ $revenueBreakdown['donations_percentage'] ?? 0 }}%</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span><i class="feather-circle text-primary"></i> Wallet</span>
                                <strong>{{ $revenueBreakdown['wallet_percentage'] ?? 0 }}%</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Performers -->
        <div class="row mb-4">
            <!-- Top Products -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Top Products</h5>
                        <button wire:click="exportReport('orders')" class="btn btn-sm btn-outline-primary">
                            <i class="feather-download"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        @forelse($topPerformers['products'] ?? [] as $product)
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                <div>
                                    <h6 class="mb-1">{{ $product->name }}</h6>
                                    <small class="text-muted">{{ $product->total_quantity }} sold</small>
                                </div>
                                <strong class="text-success">₹{{ number_format($product->total_revenue, 2) }}</strong>
                            </div>
                        @empty
                            <p class="text-muted text-center">No data available</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Top Astrologers -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Top Astrologers</h5>
                        <button wire:click="exportReport('bookings')" class="btn btn-sm btn-outline-primary">
                            <i class="feather-download"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        @forelse($topPerformers['astrologers'] ?? [] as $astrologer)
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                <div>
                                    <h6 class="mb-1">{{ $astrologer->name }}</h6>
                                    <small class="text-muted">{{ $astrologer->total_bookings }} bookings</small>
                                </div>
                                <strong class="text-info">₹{{ number_format($astrologer->total_revenue, 2) }}</strong>
                            </div>
                        @empty
                            <p class="text-muted text-center">No data available</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Top Courses -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Top Courses</h5>
                        <button wire:click="exportReport('courses')" class="btn btn-sm btn-outline-primary">
                            <i class="feather-download"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        @forelse($topPerformers['courses'] ?? [] as $course)
                            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                                <div>
                                    <h6 class="mb-1">{{ Str::limit($course->name, 30) }}</h6>
                                    <small class="text-muted">{{ $course->total_enrollments }} enrollments</small>
                                </div>
                                <strong class="text-primary">₹{{ number_format($course->total_revenue, 2) }}</strong>
                            </div>
                        @empty
                            <p class="text-muted text-center">No data available</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Stats -->
        <div class="row">
            <!-- Wallet Stats -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Wallet Statistics</h5>
                        <button wire:click="exportReport('wallet')" class="btn btn-sm btn-outline-primary">
                            <i class="feather-download"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <h6 class="text-muted">Total Credits</h6>
                                <h4 class="text-success">₹{{ number_format($stats['wallet']['total_credits'] ?? 0, 2) }}</h4>
                            </div>
                            <div class="col-4">
                                <h6 class="text-muted">Total Debits</h6>
                                <h4 class="text-danger">₹{{ number_format($stats['wallet']['total_debits'] ?? 0, 2) }}</h4>
                            </div>
                            <div class="col-4">
                                <h6 class="text-muted">Net Change</h6>
                                <h4 class="text-primary">₹{{ number_format($stats['wallet']['net_change'] ?? 0, 2) }}</h4>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span>Recharge Transactions:</span>
                            <strong>{{ $stats['wallet']['recharge_count'] ?? 0 }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mt-2">
                            <span>Recharge Amount:</span>
                            <strong class="text-success">₹{{ number_format($stats['wallet']['recharge_amount'] ?? 0, 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Refunds Stats -->
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Refund Statistics</h5>
                        <button wire:click="exportReport('refunds')" class="btn btn-sm btn-outline-primary">
                            <i class="feather-download"></i>
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-4">
                                <h6 class="text-muted">Total Refunds</h6>
                                <h4>{{ $stats['refunds']['total_count'] ?? 0 }}</h4>
                                <small class="text-muted">₹{{ number_format($stats['refunds']['total_amount'] ?? 0, 2) }}</small>
                            </div>
                            <div class="col-4">
                                <h6 class="text-muted">Pending</h6>
                                <h4 class="text-warning">{{ $stats['refunds']['pending_count'] ?? 0 }}</h4>
                                <small class="text-muted">₹{{ number_format($stats['refunds']['pending_amount'] ?? 0, 2) }}</small>
                            </div>
                            <div class="col-4">
                                <h6 class="text-muted">Completed</h6>
                                <h4 class="text-success">{{ $stats['refunds']['completed_count'] ?? 0 }}</h4>
                                <small class="text-muted">₹{{ number_format($stats['refunds']['completed_amount'] ?? 0, 2) }}</small>
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span>Rejected Refunds:</span>
                            <strong class="text-danger">{{ $stats['refunds']['rejected_count'] ?? 0 }}</strong>
                        </div>
                    </div>
                </div>
            </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('livewire:navigated', function() {
            initCharts();
        });

        function initCharts() {
            // Daily Revenue Trend Chart
            const trendData = @js($dailyTrend);
            const trendCtx = document.getElementById('revenueTrendChart');
            
            if (trendCtx && window.revenueTrendChart) {
                window.revenueTrendChart.destroy();
            }
            
            if (trendCtx) {
                window.revenueTrendChart = new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: trendData.map(d => d.label),
                        datasets: [{
                            label: 'Total Revenue',
                            data: trendData.map(d => d.total),
                            borderColor: 'rgb(102, 126, 234)',
                            backgroundColor: 'rgba(102, 126, 234, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return '₹' + value.toLocaleString();
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Revenue Breakdown Pie Chart
            const breakdownData = @js($revenueBreakdown);
            const breakdownCtx = document.getElementById('revenueBreakdownChart');
            
            if (breakdownCtx && window.revenueBreakdownChart) {
                window.revenueBreakdownChart.destroy();
            }
            
            if (breakdownCtx) {
                window.revenueBreakdownChart = new Chart(breakdownCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Orders', 'Bookings', 'Courses', 'Donations', 'Wallet'],
                        datasets: [{
                            data: [
                                breakdownData.orders_percentage || 0,
                                breakdownData.bookings_percentage || 0,
                                breakdownData.courses_percentage || 0,
                                breakdownData.donations_percentage || 0,
                                breakdownData.wallet_percentage || 0
                            ],
                            backgroundColor: [
                                'rgb(255, 193, 7)',
                                'rgb(23, 162, 184)',
                                'rgb(40, 167, 69)',
                                'rgb(220, 53, 69)',
                                'rgb(102, 126, 234)'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        }

        // Export functionality
        window.addEventListener('export-report', event => {
            const data = event.detail;
            
            // Convert data to CSV
            if (data.data.length === 0) {
                alert('No data to export');
                return;
            }
            
            const headers = Object.keys(data.data[0]);
            const csvContent = [
                headers.join(','),
                ...data.data.map(row => headers.map(h => `"${row[h]}"`).join(','))
            ].join('\n');
            
            // Download CSV
            const blob = new Blob([csvContent], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `${data.type}_report_${data.startDate}_to_${data.endDate}.csv`;
            a.click();
            window.URL.revokeObjectURL(url);
        });

        // Initialize charts on page load
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initCharts);
        } else {
            initCharts();
        }
    </script>
    @endpush
</div>
