<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Booking;
use App\Models\Enrollment;
use App\Models\Donation;
use App\Models\Invoice;
use App\Models\WalletTransaction;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportService
{
    /**
     * Get comprehensive dashboard statistics
     */
    public function getDashboardStats(string $startDate = null, string $endDate = null): array
    {
        $start = $startDate ? Carbon::parse($startDate) : Carbon::now()->startOfMonth();
        $end = $endDate ? Carbon::parse($endDate) : Carbon::now()->endOfMonth();

        return [
            'revenue' => $this->getRevenueStats($start, $end),
            'orders' => $this->getOrderStats($start, $end),
            'bookings' => $this->getBookingStats($start, $end),
            'courses' => $this->getCourseStats($start, $end),
            'donations' => $this->getDonationStats($start, $end),
            'wallet' => $this->getWalletStats($start, $end),
            'refunds' => $this->getRefundStats($start, $end),
            'users' => $this->getUserStats($start, $end),
        ];
    }

    /**
     * Get revenue statistics
     */
    public function getRevenueStats(Carbon $start, Carbon $end): array
    {
        $ordersRevenue = Order::whereBetween('created_at', [$start, $end])
            ->where('payment_status', 'completed')
            ->sum('total_amount') ?? 0;

        $bookingsRevenue = Booking::whereBetween('created_at', [$start, $end])
            ->where('status', 'completed')
            ->sum('rate') ?? 0;

        $coursesRevenue = Enrollment::whereBetween('enrollments.created_at', [$start, $end])
            ->where('enrollments.status', 'active')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->sum('courses.price') ?? 0;

        $donationsRevenue = Donation::whereBetween('created_at', [$start, $end])
            ->where('status', 'completed')
            ->sum('amount') ?? 0;

        $walletRecharges = WalletTransaction::whereBetween('created_at', [$start, $end])
            ->where('type', WalletTransaction::TYPE_RECHARGE)
            ->where('status', 'completed')
            ->sum('amount') ?? 0;

        $totalRevenue = $ordersRevenue + $bookingsRevenue + $coursesRevenue + $donationsRevenue + $walletRecharges;

        return [
            'total' => $totalRevenue,
            'orders' => $ordersRevenue,
            'bookings' => $bookingsRevenue,
            'courses' => $coursesRevenue,
            'donations' => $donationsRevenue,
            'wallet_recharges' => $walletRecharges,
            'breakdown' => [
                'orders_percentage' => $totalRevenue > 0 ? round(($ordersRevenue / $totalRevenue) * 100, 2) : 0,
                'bookings_percentage' => $totalRevenue > 0 ? round(($bookingsRevenue / $totalRevenue) * 100, 2) : 0,
                'courses_percentage' => $totalRevenue > 0 ? round(($coursesRevenue / $totalRevenue) * 100, 2) : 0,
                'donations_percentage' => $totalRevenue > 0 ? round(($donationsRevenue / $totalRevenue) * 100, 2) : 0,
                'wallet_percentage' => $totalRevenue > 0 ? round(($walletRecharges / $totalRevenue) * 100, 2) : 0,
            ]
        ];
    }

    /**
     * Get order statistics
     */
    public function getOrderStats(Carbon $start, Carbon $end): array
    {
        $orders = Order::whereBetween('created_at', [$start, $end]);

        return [
            'total_count' => $orders->count(),
            'total_amount' => $orders->sum('total_amount') ?? 0,
            'average_order_value' => $orders->avg('total_amount') ?? 0,
            'completed_count' => (clone $orders)->where('payment_status', 'completed')->count(),
            'pending_count' => (clone $orders)->where('payment_status', 'pending')->count(),
            'cancelled_count' => (clone $orders)->where('order_status', 'cancelled')->count(),
        ];
    }

    /**
     * Get booking statistics
     */
    public function getBookingStats(Carbon $start, Carbon $end): array
    {
        $bookings = Booking::whereBetween('created_at', [$start, $end]);

        return [
            'total_count' => $bookings->count(),
            'total_amount' => $bookings->sum('rate') ?? 0,
            'average_booking_value' => $bookings->avg('rate') ?? 0,
            'completed_count' => (clone $bookings)->where('status', 'completed')->count(),
            'confirmed_count' => (clone $bookings)->where('status', 'confirmed')->count(),
            'pending_count' => (clone $bookings)->where('status', 'pending')->count(),
            'cancelled_count' => (clone $bookings)->where('status', 'cancelled')->count(),
        ];
    }

    /**
     * Get course/enrollment statistics
     */
    public function getCourseStats(Carbon $start, Carbon $end): array
    {
        $enrollments = Enrollment::whereBetween('enrollments.created_at', [$start, $end]);

        return [
            'total_enrollments' => $enrollments->count(),
            'total_revenue' => (clone $enrollments)
                ->join('courses', 'enrollments.course_id', '=', 'courses.id')
                ->sum('courses.price') ?? 0,
            'average_enrollment_value' => (clone $enrollments)
                ->join('courses', 'enrollments.course_id', '=', 'courses.id')
                ->avg('courses.price') ?? 0,
            'active_enrollments' => (clone $enrollments)->where('enrollments.status', 'active')->count(),
            'completed_enrollments' => (clone $enrollments)->where('enrollments.status', 'completed')->count(),
        ];
    }

    /**
     * Get donation statistics
     */
    public function getDonationStats(Carbon $start, Carbon $end): array
    {
        $donations = Donation::whereBetween('created_at', [$start, $end]);

        return [
            'total_count' => $donations->count(),
            'total_amount' => $donations->sum('amount') ?? 0,
            'average_donation' => $donations->avg('amount') ?? 0,
            'completed_count' => (clone $donations)->where('status', 'completed')->count(),
        ];
    }

    /**
     * Get wallet statistics
     */
    public function getWalletStats(Carbon $start, Carbon $end): array
    {
        $transactions = WalletTransaction::whereBetween('created_at', [$start, $end])
            ->where('status', 'completed');

        $credits = (clone $transactions)->where('transaction_type', WalletTransaction::TRANSACTION_CREDIT);
        $debits = (clone $transactions)->where('transaction_type', WalletTransaction::TRANSACTION_DEBIT);

        return [
            'total_credits' => $credits->sum('amount') ?? 0,
            'total_debits' => $debits->sum('amount') ?? 0,
            'net_change' => ($credits->sum('amount') ?? 0) - ($debits->sum('amount') ?? 0),
            'recharge_count' => (clone $transactions)->where('type', WalletTransaction::TYPE_RECHARGE)->count(),
            'recharge_amount' => (clone $transactions)->where('type', WalletTransaction::TYPE_RECHARGE)->sum('amount') ?? 0,
        ];
    }

    /**
     * Get refund statistics
     */
    public function getRefundStats(Carbon $start, Carbon $end): array
    {
        $refunds = Refund::whereBetween('requested_at', [$start, $end]);

        return [
            'total_count' => $refunds->count(),
            'total_amount' => $refunds->sum('refund_amount') ?? 0,
            'pending_count' => (clone $refunds)->where('status', Refund::STATUS_PENDING)->count(),
            'pending_amount' => (clone $refunds)->where('status', Refund::STATUS_PENDING)->sum('refund_amount') ?? 0,
            'completed_count' => (clone $refunds)->where('status', Refund::STATUS_COMPLETED)->count(),
            'completed_amount' => (clone $refunds)->where('status', Refund::STATUS_COMPLETED)->sum('refund_amount') ?? 0,
            'rejected_count' => (clone $refunds)->where('status', Refund::STATUS_REJECTED)->count(),
        ];
    }

    /**
     * Get user statistics
     */
    public function getUserStats(Carbon $start, Carbon $end): array
    {
        return [
            'new_users' => User::whereBetween('created_at', [$start, $end])->count(),
            'total_users' => User::count(),
        ];
    }

    /**
     * Get daily revenue trend data for charts
     */
    public function getDailyRevenueTrend(Carbon $start, Carbon $end): array
    {
        $days = [];
        $current = $start->copy();

        while ($current <= $end) {
            $dayStart = $current->copy()->startOfDay();
            $dayEnd = $current->copy()->endOfDay();

            $ordersRevenue = Order::whereBetween('created_at', [$dayStart, $dayEnd])
                ->where('payment_status', 'completed')
                ->sum('total_amount') ?? 0;

            $bookingsRevenue = Booking::whereBetween('created_at', [$dayStart, $dayEnd])
                ->where('status', 'completed')
                ->sum('rate') ?? 0;

            $coursesRevenue = Enrollment::whereBetween('enrollments.created_at', [$dayStart, $dayEnd])
                ->where('enrollments.status', 'active')
                ->join('courses', 'enrollments.course_id', '=', 'courses.id')
                ->sum('courses.price') ?? 0;

            $donationsRevenue = Donation::whereBetween('created_at', [$dayStart, $dayEnd])
                ->where('status', 'completed')
                ->sum('amount') ?? 0;

            $days[] = [
                'date' => $current->format('Y-m-d'),
                'label' => $current->format('M d'),
                'total' => $ordersRevenue + $bookingsRevenue + $coursesRevenue + $donationsRevenue,
                'orders' => $ordersRevenue,
                'bookings' => $bookingsRevenue,
                'courses' => $coursesRevenue,
                'donations' => $donationsRevenue,
            ];

            $current->addDay();
        }

        return $days;
    }

    /**
     * Get top performing products/services
     */
    public function getTopPerformers(Carbon $start, Carbon $end, int $limit = 10): array
    {
        // Top Products from Orders
        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$start, $end])
            ->where('orders.payment_status', 'completed')
            ->select(
                'order_items.product_name as name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('order_items.product_name')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();

        // Top Astrologers from Bookings
        $topAstrologers = DB::table('bookings')
            ->join('astrologers', 'bookings.astrologer_id', '=', 'astrologers.id')
            ->whereBetween('bookings.created_at', [$start, $end])
            ->where('bookings.status', 'completed')
            ->select(
                'astrologers.name',
                DB::raw('COUNT(bookings.id) as total_bookings'),
                DB::raw('SUM(bookings.rate) as total_revenue')
            )
            ->groupBy('astrologers.id', 'astrologers.name')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();

        // Top Courses from Enrollments
        $topCourses = DB::table('enrollments')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->whereBetween('enrollments.created_at', [$start, $end])
            ->where('enrollments.status', 'active')
            ->select(
                'courses.title as name',
                DB::raw('COUNT(enrollments.id) as total_enrollments'),
                DB::raw('SUM(courses.price) as total_revenue')
            )
            ->groupBy('courses.id', 'courses.title')
            ->orderByDesc('total_revenue')
            ->limit($limit)
            ->get();

        return [
            'products' => $topProducts,
            'astrologers' => $topAstrologers,
            'courses' => $topCourses,
        ];
    }

    /**
     * Get comparison with previous period
     */
    public function getPeriodComparison(Carbon $start, Carbon $end): array
    {
        $diff = $start->diffInDays($end);
        $previousStart = $start->copy()->subDays($diff + 1);
        $previousEnd = $start->copy()->subDay();

        $current = $this->getRevenueStats($start, $end);
        $previous = $this->getRevenueStats($previousStart, $previousEnd);

        $totalChange = $previous['total'] > 0 
            ? (($current['total'] - $previous['total']) / $previous['total']) * 100 
            : 0;

        return [
            'current_period' => [
                'start' => $start->format('Y-m-d'),
                'end' => $end->format('Y-m-d'),
                'revenue' => $current['total'],
            ],
            'previous_period' => [
                'start' => $previousStart->format('Y-m-d'),
                'end' => $previousEnd->format('Y-m-d'),
                'revenue' => $previous['total'],
            ],
            'change_amount' => $current['total'] - $previous['total'],
            'change_percentage' => round($totalChange, 2),
            'trend' => $totalChange > 0 ? 'up' : ($totalChange < 0 ? 'down' : 'stable'),
        ];
    }

    /**
     * Export report data for Excel/PDF
     */
    public function getExportData(string $reportType, Carbon $start, Carbon $end): array
    {
        return match($reportType) {
            'orders' => $this->getOrdersExportData($start, $end),
            'bookings' => $this->getBookingsExportData($start, $end),
            'courses' => $this->getCoursesExportData($start, $end),
            'donations' => $this->getDonationsExportData($start, $end),
            'wallet' => $this->getWalletExportData($start, $end),
            'refunds' => $this->getRefundsExportData($start, $end),
            default => [],
        };
    }

    private function getOrdersExportData(Carbon $start, Carbon $end): array
    {
        return Order::whereBetween('created_at', [$start, $end])
            ->with('user')
            ->get()
            ->map(fn($order) => [
                'Order ID' => $order->order_number ?? $order->id,
                'Customer' => $order->user->full_name ?? 'N/A',
                'Amount' => $order->total_amount,
                'Order Status' => $order->order_status,
                'Payment Status' => $order->payment_status,
                'Payment Method' => $order->payment_method,
                'Date' => $order->created_at->format('Y-m-d H:i:s'),
            ])
            ->toArray();
    }

    private function getBookingsExportData(Carbon $start, Carbon $end): array
    {
        return Booking::whereBetween('created_at', [$start, $end])
            ->with(['user', 'astrologer'])
            ->get()
            ->map(fn($booking) => [
                'Booking ID' => $booking->booking_number ?? $booking->id,
                'Customer' => $booking->user->full_name ?? 'N/A',
                'Astrologer' => $booking->astrologer->name ?? 'N/A',
                'Amount' => $booking->rate,
                'Status' => $booking->status,
                'Date' => $booking->created_at->format('Y-m-d H:i:s'),
            ])
            ->toArray();
    }

    private function getCoursesExportData(Carbon $start, Carbon $end): array
    {
        return Enrollment::whereBetween('enrollments.created_at', [$start, $end])
            ->with(['user', 'course'])
            ->get()
            ->map(fn($enrollment) => [
                'Enrollment ID' => $enrollment->id,
                'Student' => $enrollment->user->full_name ?? 'N/A',
                'Course' => $enrollment->course->title ?? 'N/A',
                'Amount' => $enrollment->course->price ?? 0,
                'Status' => $enrollment->status,
                'Date' => $enrollment->created_at->format('Y-m-d H:i:s'),
            ])
            ->toArray();
    }

    private function getDonationsExportData(Carbon $start, Carbon $end): array
    {
        return Donation::whereBetween('created_at', [$start, $end])
            ->with('user')
            ->get()
            ->map(fn($donation) => [
                'Donation ID' => $donation->id,
                'Donor' => $donation->user->full_name ?? 'Anonymous',
                'Amount' => $donation->amount,
                'Status' => $donation->status,
                'Date' => $donation->created_at->format('Y-m-d H:i:s'),
            ])
            ->toArray();
    }

    private function getWalletExportData(Carbon $start, Carbon $end): array
    {
        return WalletTransaction::whereBetween('created_at', [$start, $end])
            ->with('user')
            ->get()
            ->map(fn($transaction) => [
                'Transaction ID' => $transaction->id,
                'User' => $transaction->user->full_name ?? 'N/A',
                'Type' => $transaction->type,
                'Transaction' => $transaction->transaction_type,
                'Amount' => $transaction->formatted_amount,
                'Balance After' => $transaction->balance_after,
                'Status' => $transaction->status,
                'Date' => $transaction->created_at->format('Y-m-d H:i:s'),
            ])
            ->toArray();
    }

    private function getRefundsExportData(Carbon $start, Carbon $end): array
    {
        return Refund::whereBetween('requested_at', [$start, $end])
            ->with(['user', 'processedBy'])
            ->get()
            ->map(fn($refund) => [
                'Refund Number' => $refund->refund_number,
                'User' => $refund->user->full_name ?? 'N/A',
                'Amount' => $refund->refund_amount,
                'Method' => $refund->method_label,
                'Status' => $refund->status,
                'Processed By' => $refund->processedBy->full_name ?? 'N/A',
                'Requested' => $refund->requested_at->format('Y-m-d H:i:s'),
                'Completed' => $refund->completed_at?->format('Y-m-d H:i:s') ?? 'N/A',
            ])
            ->toArray();
    }
}
