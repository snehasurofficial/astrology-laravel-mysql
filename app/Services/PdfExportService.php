<?php

namespace App\Services;

use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfExportService
{
    protected ReportService $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    /**
     * Generate PDF report for dashboard statistics
     */
    public function generateDashboardReport(Carbon $start, Carbon $end): \Illuminate\Http\Response
    {
        $stats = $this->reportService->getDashboardStats($start, $end);
        $revenueStats = $this->reportService->getRevenueStats($start, $end);
        $bookingStats = $this->reportService->getBookingStats($start, $end);
        $courseStats = $this->reportService->getCourseStats($start, $end);
        $topPerformers = $this->reportService->getTopPerformers($start, $end, 10);

        $data = [
            'title' => 'Business Analytics Report',
            'period' => $start->format('M d, Y') . ' - ' . $end->format('M d, Y'),
            'generated_at' => now()->format('M d, Y H:i A'),
            'stats' => $stats,
            'revenue_stats' => $revenueStats,
            'booking_stats' => $bookingStats,
            'course_stats' => $courseStats,
            'top_performers' => $topPerformers,
        ];

        $pdf = Pdf::loadView('reports.dashboard-pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('analytics-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate PDF report for revenue analysis
     */
    public function generateRevenueReport(Carbon $start, Carbon $end): \Illuminate\Http\Response
    {
        $revenueStats = $this->reportService->getRevenueStats($start, $end);
        $dailyTrend = $this->reportService->getDailyRevenueTrend($start, $end);
        $topPerformers = $this->reportService->getTopPerformers($start, $end, 10);

        $data = [
            'title' => 'Revenue Analysis Report',
            'period' => $start->format('M d, Y') . ' - ' . $end->format('M d, Y'),
            'generated_at' => now()->format('M d, Y H:i A'),
            'revenue_stats' => $revenueStats,
            'daily_trend' => $dailyTrend,
            'top_performers' => $topPerformers,
        ];

        $pdf = Pdf::loadView('reports.revenue-pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('revenue-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate PDF report for bookings
     */
    public function generateBookingsReport(Carbon $start, Carbon $end): \Illuminate\Http\Response
    {
        $bookingStats = $this->reportService->getBookingStats($start, $end);
        $topAstrologers = $this->reportService->getTopPerformers($start, $end, 10)['astrologers'];

        $data = [
            'title' => 'Bookings Report',
            'period' => $start->format('M d, Y') . ' - ' . $end->format('M d, Y'),
            'generated_at' => now()->format('M d, Y H:i A'),
            'booking_stats' => $bookingStats,
            'top_astrologers' => $topAstrologers,
        ];

        $pdf = Pdf::loadView('reports.bookings-pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('bookings-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Generate PDF report for courses
     */
    public function generateCoursesReport(Carbon $start, Carbon $end): \Illuminate\Http\Response
    {
        $courseStats = $this->reportService->getCourseStats($start, $end);
        $topCourses = $this->reportService->getTopPerformers($start, $end, 10)['courses'];

        $data = [
            'title' => 'Courses Report',
            'period' => $start->format('M d, Y') . ' - ' . $end->format('M d, Y'),
            'generated_at' => now()->format('M d, Y H:i A'),
            'course_stats' => $courseStats,
            'top_courses' => $topCourses,
        ];

        $pdf = Pdf::loadView('reports.courses-pdf', $data);
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('courses-report-' . now()->format('Y-m-d') . '.pdf');
    }
}
