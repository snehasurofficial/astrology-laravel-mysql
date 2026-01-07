# Reports & Analytics Dashboard - Quick Reference

## Overview
Comprehensive reporting and analytics dashboard providing insights into all business modules with date filtering, charts, exports, and period comparisons.

---

## Access

**Route**: `/reports`  
**Component**: `App\Livewire\Reports\Dashboard`  
**Access**: Admin role required  
**Navigation**: Admin section → "Reports & Analytics"

---

## Features

### 1. Date Range Filtering

**Quick Filters**:
- Today
- Yesterday
- This Week
- Last Week
- This Month
- Last Month
- Last 30 Days
- Last 90 Days
- This Year
- Custom Range (with date picker)

### 2. Period Comparison
Automatically compares current period with previous period of equal length:
- Current period revenue
- Previous period revenue
- Change amount
- Change percentage
- Trend indicator (up/down/stable)

### 3. Revenue Overview Cards
- **Total Revenue**: Sum of all revenue sources
- **Orders Revenue**: E-commerce orders with percentage of total
- **Bookings Revenue**: Astrology consultations with percentage
- **Courses Revenue**: LMS enrollments with percentage
- **Donations Revenue**: Donation contributions
- **Wallet Recharges**: Wallet top-ups

### 4. Module Statistics

**Orders**:
- Total count
- Total amount
- Average order value
- Completed count
- Pending count
- Cancelled count

**Bookings**:
- Total count
- Total amount
- Average booking value
- Completed count
- Confirmed count
- Pending count
- Cancelled count

**Enrollments**:
- Total enrollments
- Total revenue
- Average enrollment value
- Active enrollments
- Completed enrollments

**Donations**:
- Total count
- Total amount
- Average donation
- Completed count

**Wallet**:
- Total credits
- Total debits
- Net change
- Recharge count
- Recharge amount

**Refunds**:
- Total count and amount
- Pending count and amount
- Completed count and amount
- Rejected count

### 5. Charts & Visualizations

**Daily Revenue Trend Chart** (Line Chart):
- Shows daily revenue over selected period
- Limit of 30 days for performance
- Responsive and interactive

**Revenue Breakdown Chart** (Doughnut Chart):
- Percentage breakdown by source:
  - Orders (Yellow)
  - Bookings (Cyan)
  - Courses (Green)
  - Donations (Red)
  - Wallet (Purple)

### 6. Top Performers

**Top Products**:
- Product name
- Quantity sold
- Total revenue
- Sorted by revenue

**Top Astrologers**:
- Astrologer name
- Total bookings
- Total revenue
- Sorted by revenue

**Top Courses**:
- Course title
- Total enrollments
- Total revenue
- Sorted by revenue

### 7. Export Functionality
Export data to CSV for:
- Orders
- Bookings
- Courses/Enrollments
- Donations
- Wallet Transactions
- Refunds

---

## Service Layer

### ReportService Methods

#### getDashboardStats()
```php
use App\Services\ReportService;

$reportService = app(ReportService::class);

$stats = $reportService->getDashboardStats(
    startDate: '2026-01-01',
    endDate: '2026-01-31'
);

// Returns comprehensive stats for all modules
```

#### getRevenueStats()
```php
$start = Carbon::now()->startOfMonth();
$end = Carbon::now()->endOfMonth();

$revenue = $reportService->getRevenueStats($start, $end);

// Returns:
// [
//     'total' => 150000,
//     'orders' => 50000,
//     'bookings' => 40000,
//     'courses' => 35000,
//     'donations' => 15000,
//     'wallet_recharges' => 10000,
//     'breakdown' => [
//         'orders_percentage' => 33.33,
//         'bookings_percentage' => 26.67,
//         ...
//     ]
// ]
```

#### getOrderStats()
```php
$orderStats = $reportService->getOrderStats($start, $end);

// Returns:
// [
//     'total_count' => 120,
//     'total_amount' => 50000,
//     'average_order_value' => 416.67,
//     'completed_count' => 100,
//     'pending_count' => 15,
//     'cancelled_count' => 5
// ]
```

#### getBookingStats()
```php
$bookingStats = $reportService->getBookingStats($start, $end);

// Returns booking statistics with counts and amounts
```

#### getCourseStats()
```php
$courseStats = $reportService->getCourseStats($start, $end);

// Returns enrollment statistics
```

#### getDonationStats()
```php
$donationStats = $reportService->getDonationStats($start, $end);

// Returns donation statistics
```

#### getWalletStats()
```php
$walletStats = $reportService->getWalletStats($start, $end);

// Returns:
// [
//     'total_credits' => 50000,
//     'total_debits' => 30000,
//     'net_change' => 20000,
//     'recharge_count' => 150,
//     'recharge_amount' => 45000
// ]
```

#### getRefundStats()
```php
$refundStats = $reportService->getRefundStats($start, $end);

// Returns refund statistics with counts and amounts
```

#### getDailyRevenueTrend()
```php
$dailyTrend = $reportService->getDailyRevenueTrend($start, $end);

// Returns array of daily data:
// [
//     [
//         'date' => '2026-01-01',
//         'label' => 'Jan 01',
//         'total' => 5000,
//         'orders' => 2000,
//         'bookings' => 1500,
//         'courses' => 1000,
//         'donations' => 500
//     ],
//     ...
// ]
```

#### getTopPerformers()
```php
$topPerformers = $reportService->getTopPerformers($start, $end, $limit = 10);

// Returns:
// [
//     'products' => [
//         ['name' => 'Product A', 'total_quantity' => 50, 'total_revenue' => 10000],
//         ...
//     ],
//     'astrologers' => [
//         ['name' => 'Astrologer A', 'total_bookings' => 30, 'total_revenue' => 9000],
//         ...
//     ],
//     'courses' => [
//         ['name' => 'Course A', 'total_enrollments' => 20, 'total_revenue' => 8000],
//         ...
//     ]
// ]
```

#### getPeriodComparison()
```php
$comparison = $reportService->getPeriodComparison($start, $end);

// Returns:
// [
//     'current_period' => [
//         'start' => '2026-01-01',
//         'end' => '2026-01-31',
//         'revenue' => 150000
//     ],
//     'previous_period' => [
//         'start' => '2025-12-01',
//         'end' => '2025-12-31',
//         'revenue' => 120000
//     ],
//     'change_amount' => 30000,
//     'change_percentage' => 25.00,
//     'trend' => 'up'
// ]
```

#### getExportData()
```php
$exportData = $reportService->getExportData('orders', $start, $end);

// Returns array of data ready for CSV export
// Supported types: 'orders', 'bookings', 'courses', 'donations', 'wallet', 'refunds'
```

---

## Integration Examples

### 1. Add Custom Report Module

```php
// In ReportService.php

public function getCustomModuleStats(Carbon $start, Carbon $end): array
{
    $data = CustomModule::whereBetween('created_at', [$start, $end]);
    
    return [
        'total_count' => $data->count(),
        'total_amount' => $data->sum('amount') ?? 0,
        'average_value' => $data->avg('amount') ?? 0,
    ];
}

// Add to getDashboardStats() method
return [
    'revenue' => $this->getRevenueStats($start, $end),
    'orders' => $this->getOrderStats($start, $end),
    'custom_module' => $this->getCustomModuleStats($start, $end), // Add this
    // ... other stats
];
```

### 2. Display Custom Stats in Dashboard

```blade
<!-- In resources/views/livewire/reports/dashboard.blade.php -->

<div class="col-lg-3 col-md-6">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
            <h6 class="text-muted mb-3">Custom Module</h6>
            <h4 class="mb-3">{{ $stats['custom_module']['total_count'] ?? 0 }}</h4>
            <div class="mt-2">
                <small class="text-muted">
                    Avg Value: ₹{{ number_format($stats['custom_module']['average_value'] ?? 0, 2) }}
                </small>
            </div>
        </div>
    </div>
</div>
```

### 3. Scheduled Report Email

```php
// In app/Console/Commands/SendDailyReport.php

use App\Services\ReportService;
use Illuminate\Console\Command;

class SendDailyReport extends Command
{
    protected $signature = 'report:daily';
    protected $description = 'Send daily report email to admins';

    public function handle(ReportService $reportService)
    {
        $yesterday = Carbon::yesterday();
        
        $stats = $reportService->getDashboardStats(
            $yesterday->toDateString(),
            $yesterday->toDateString()
        );
        
        // Send email with stats
        Mail::to('admin@example.com')->send(new DailyReportMail($stats));
        
        $this->info('Daily report sent successfully');
    }
}

// Register in app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    $schedule->command('report:daily')->dailyAt('09:00');
}
```

### 4. API Endpoint for Reports

```php
// In routes/api.php

use App\Services\ReportService;

Route::middleware('auth:api')->group(function () {
    Route::get('/reports/stats', function (Request $request, ReportService $reportService) {
        $start = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $end = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());
        
        return response()->json([
            'success' => true,
            'data' => $reportService->getDashboardStats($start, $end)
        ]);
    });
});
```

---

## Chart.js Integration

The dashboard uses Chart.js for visualizations. Charts are initialized on page load and destroyed/recreated when data updates.

**Charts Used**:
1. **Line Chart** - Daily revenue trend
2. **Doughnut Chart** - Revenue breakdown

**Customization**:
```javascript
// Modify chart colors
const customColors = {
    primary: 'rgb(102, 126, 234)',
    success: 'rgb(40, 167, 69)',
    warning: 'rgb(255, 193, 7)',
    // ...
};

// Update chart options
options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            display: false
        },
        tooltip: {
            callbacks: {
                label: function(context) {
                    return '₹' + context.parsed.y.toLocaleString();
                }
            }
        }
    }
}
```

---

## Export Format

CSV exports include the following columns:

**Orders**:
- Order ID, Customer, Amount, Status, Payment Method, Date

**Bookings**:
- Booking ID, Customer, Astrologer, Amount, Status, Date

**Courses**:
- Enrollment ID, Student, Course, Amount, Status, Date

**Donations**:
- Donation ID, Donor, Amount, Status, Date

**Wallet**:
- Transaction ID, User, Type, Transaction, Amount, Balance After, Status, Date

**Refunds**:
- Refund Number, User, Amount, Method, Status, Processed By, Requested, Completed

---

## Performance Considerations

1. **Date Range Limits**: 
   - Daily trend limited to 30 days for performance
   - Large date ranges may impact query performance

2. **Caching**:
   - Consider caching report data for frequently accessed periods
   - Cache key example: `reports:stats:{start}:{end}`

3. **Query Optimization**:
   - All queries use proper indexes
   - Aggregations use database-level SUM/AVG/COUNT
   - Eager loading used for relationships in export data

4. **Async Processing**:
   - For very large exports, consider queuing the export job
   - Use Laravel Queues for email reports

---

## Security

1. **Authorization**: Reports route protected with `role:admin` middleware
2. **Data Access**: Only authenticated admins can view reports
3. **Export Validation**: Date ranges validated before processing
4. **SQL Injection**: Protected via Eloquent ORM and parameter binding

---

## Troubleshooting

### Issue: Charts not displaying
**Solution**: Ensure Chart.js CDN is loaded. Check browser console for errors.

### Issue: Export not working
**Solution**: Verify browser allows file downloads. Check console for JavaScript errors.

### Issue: Slow report loading
**Solution**: Reduce date range. Consider adding database indexes. Enable query caching.

### Issue: Wrong data displayed
**Solution**: Check model relationships. Verify status filters match your data. Clear Livewire cache: `php artisan livewire:clear-cache`

---

## Future Enhancements

1. **PDF Exports**: Add PDF generation using DomPDF or similar
2. **Excel Exports**: Implement Maatwebsite/Excel for advanced Excel features
3. **Email Reports**: Scheduled email reports to admins
4. **Custom Date Presets**: Save frequently used date ranges
5. **More Charts**: Add bar charts, area charts, comparison charts
6. **Real-time Updates**: WebSocket integration for live data
7. **Report Templates**: Pre-configured report templates
8. **Drilldown Reports**: Click chart segments to see detailed data

---

**Last Updated**: January 8, 2026  
**System Version**: Laravel 11 with Livewire 3 + Chart.js
