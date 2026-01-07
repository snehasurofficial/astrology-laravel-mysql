<?php

namespace App\Livewire\Reports;

use App\Services\ReportService;
use App\Services\PdfExportService;
use Livewire\Component;
use Carbon\Carbon;

class Dashboard extends Component
{
    public $startDate;
    public $endDate;
    public $quickFilter = 'this_month';

    public $stats = [];
    public $revenueBreakdown = [];
    public $dailyTrend = [];
    public $topPerformers = [];
    public $comparison = [];

    protected $reportService;
    protected $pdfService;

    public function boot(ReportService $reportService, PdfExportService $pdfService)
    {
        $this->reportService = $reportService;
        $this->pdfService = $pdfService;
    }

    public function mount()
    {
        $this->startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
        $this->endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        
        $this->loadReports();
    }

    public function updatedQuickFilter($value)
    {
        [$start, $end] = match($value) {
            'today' => [Carbon::today(), Carbon::today()],
            'yesterday' => [Carbon::yesterday(), Carbon::yesterday()],
            'this_week' => [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()],
            'last_week' => [Carbon::now()->subWeek()->startOfWeek(), Carbon::now()->subWeek()->endOfWeek()],
            'this_month' => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
            'last_month' => [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()],
            'this_year' => [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()],
            'last_30_days' => [Carbon::now()->subDays(30), Carbon::now()],
            'last_90_days' => [Carbon::now()->subDays(90), Carbon::now()],
            default => [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()],
        };

        $this->startDate = $start->format('Y-m-d');
        $this->endDate = $end->format('Y-m-d');
        
        $this->loadReports();
    }

    public function applyCustomDateRange()
    {
        $this->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after_or_equal:startDate',
        ]);

        $this->quickFilter = 'custom';
        $this->loadReports();
    }

    public function loadReports()
    {
        $start = Carbon::parse($this->startDate);
        $end = Carbon::parse($this->endDate);

        // Get comprehensive stats
        $this->stats = $this->reportService->getDashboardStats($this->startDate, $this->endDate);
        
        // Get revenue breakdown
        $this->revenueBreakdown = $this->stats['revenue']['breakdown'];
        
        // Get daily trend (limit to 30 days for performance)
        $trendStart = $start->diffInDays($end) > 30 ? $end->copy()->subDays(30) : $start;
        $this->dailyTrend = $this->reportService->getDailyRevenueTrend($trendStart, $end);
        
        // Get top performers
        $this->topPerformers = $this->reportService->getTopPerformers($start, $end);
        
        // Get period comparison
        $this->comparison = $this->reportService->getPeriodComparison($start, $end);
    }

    public function exportReport($type)
    {
        $start = Carbon::parse($this->startDate);
        $end = Carbon::parse($this->endDate);
        
        $data = $this->reportService->getExportData($type, $start, $end);
        
        // In a real implementation, you'd use a package like Maatwebsite/Excel
        // For now, we'll dispatch a browser event to handle export
        $this->dispatch('export-report', [
            'type' => $type,
            'data' => $data,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ]);
    }

    public function exportPdf($reportType = 'dashboard')
    {
        try {
            $start = Carbon::parse($this->startDate);
            $end = Carbon::parse($this->endDate);

            return match($reportType) {
                'dashboard' => $this->pdfService->generateDashboardReport($start, $end),
                'revenue' => $this->pdfService->generateRevenueReport($start, $end),
                'bookings' => $this->pdfService->generateBookingsReport($start, $end),
                'courses' => $this->pdfService->generateCoursesReport($start, $end),
                default => $this->pdfService->generateDashboardReport($start, $end),
            };

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to generate PDF: ' . $e->getMessage());
            return null;
        }
    }

    public function render()
    {
        return view('livewire.reports.dashboard');
    }
}
