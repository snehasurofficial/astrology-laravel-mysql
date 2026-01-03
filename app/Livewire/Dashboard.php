<?php

namespace App\Livewire;

use App\Models\Astrologer;
use App\Models\BlogPost;
use App\Models\Booking;
use App\Models\Course;
use App\Models\Customer;
use App\Models\Donation;
use App\Models\DonationCampaign;
use App\Models\Donor;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    // E-commerce Stats
    public $totalRevenue;
    public $monthlyRevenue;
    public $totalOrders;
    public $pendingOrders;
    public $completedOrders;
    public $totalProducts;
    public $activeProducts;
    public $lowStockProducts;
    public $averageOrderValue;
    public $todayOrders;
    public $recentOrders;

    // Customer Stats
    public $totalCustomers;
    public $newCustomersThisMonth;
    public $customerGrowth;

    // Astrology Consultation Stats
    public $totalBookings;
    public $pendingBookings;
    public $completedBookings;
    public $todayBookings;
    public $totalAstrologers;
    public $activeAstrologers;
    public $topAstrologers;
    public $recentBookings;
    public $bookingsRevenue;

    // LMS Stats
    public $totalCourses;
    public $activeCourses;
    public $totalEnrollments;
    public $recentCourses;
    public $coursesRevenue;

    // Donation Stats
    public $totalDonations;
    public $donationsThisMonth;
    public $totalDonors;
    public $activeCampaigns;
    public $recentDonations;
    public $donationGoalProgress;

    // Blog Stats
    public $totalBlogPosts;
    public $publishedPosts;
    public $draftPosts;
    public $recentPosts;

    // Invoice Stats
    public $totalInvoices;
    public $paidInvoices;
    public $pendingInvoices;
    public $overdueInvoices;

    // Growth & Trends
    public $revenueGrowth;
    public $bookingsGrowth;
    public $orderGrowth;
    public $todayRevenue;
    public $revenueByMonth;

    public function mount()
    {
        $this->loadDashboardStats();
    }

    public function refreshStats()
    {
        $this->loadDashboardStats();
        $this->dispatch('stats-refreshed');
    }

    public function loadDashboardStats()
    {
        // ========== E-COMMERCE STATISTICS ==========
        $this->totalRevenue = Invoice::sum('net_payable') + Order::sum('total_amount');
        $this->monthlyRevenue = Invoice::whereYear('invoice_date', Carbon::now()->year)
            ->whereMonth('invoice_date', Carbon::now()->month)
            ->sum('net_payable');
        
        $lastMonthRevenue = Invoice::whereYear('invoice_date', Carbon::now()->subMonth()->year)
            ->whereMonth('invoice_date', Carbon::now()->subMonth()->month)
            ->sum('net_payable');
        $this->revenueGrowth = $lastMonthRevenue > 0 
            ? (($this->monthlyRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 
            : 0;
        $this->todayRevenue = Order::whereDate('created_at', Carbon::today())->sum('total_amount');

        // Order Statistics
        $this->totalOrders = Order::count();
        $this->pendingOrders = Order::where('order_status', 'pending')->count();
        $this->completedOrders = Order::whereIn('order_status', ['delivered', 'completed'])->count();
        $this->todayOrders = Order::whereDate('created_at', Carbon::today())->count();
        $this->averageOrderValue = $this->totalOrders > 0 
            ? Order::sum('total_amount') / $this->totalOrders 
            : 0;
        $this->recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Product Statistics
        $this->totalProducts = Product::count();
        $this->activeProducts = Product::where('is_visible', 1)->count();
        $this->lowStockProducts = Product::where('stock', '<=', 10)->count();

        // ========== CUSTOMER STATISTICS ==========
        $this->totalCustomers = Customer::count();
        $this->newCustomersThisMonth = Customer::whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->count();
        $lastMonthCustomers = Customer::whereYear('created_at', Carbon::now()->subMonth()->year)
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->count();
        $this->customerGrowth = $lastMonthCustomers > 0 
            ? (($this->newCustomersThisMonth - $lastMonthCustomers) / $lastMonthCustomers) * 100 
            : 0;

        // ========== ASTROLOGY CONSULTATION STATISTICS ==========
        $this->totalBookings = Booking::count();
        $this->pendingBookings = Booking::where('status', 'pending')->count();
        $this->completedBookings = Booking::where('status', 'completed')->count();
        $this->todayBookings = Booking::whereDate('created_at', Carbon::today())->count();
        $thisMonthBookings = Booking::whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->count();
        $lastMonthBookings = Booking::whereYear('created_at', Carbon::now()->subMonth()->year)
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->count();
        $this->bookingsGrowth = $lastMonthBookings > 0 
            ? (($thisMonthBookings - $lastMonthBookings) / $lastMonthBookings) * 100 
            : 0;
        
        $this->totalAstrologers = Astrologer::count();
        $this->activeAstrologers = Astrologer::where('online_status', 'online')->count();
        $this->topAstrologers = Astrologer::withCount('bookings')
            ->orderBy('bookings_count', 'desc')
            ->limit(5)
            ->get();
        $this->recentBookings = Booking::with(['user', 'astrologer'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        $this->bookingsRevenue = Booking::whereNotNull('rate')->sum('rate');

        // ========== LMS STATISTICS ==========
        $this->totalCourses = Course::count();
        $this->activeCourses = Course::where('status', 'active')->count();
        $this->totalEnrollments = DB::table('enrollments')->count();
        $this->recentCourses = Course::with('category')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        $this->coursesRevenue = Course::where('status', 'active')->sum('price');

        // ========== DONATION STATISTICS ==========
        $this->totalDonations = Donation::sum('amount');
        $this->donationsThisMonth = Donation::whereYear('donated_at', Carbon::now()->year)
            ->whereMonth('donated_at', Carbon::now()->month)
            ->sum('amount');
        $this->totalDonors = Donor::count();
        $this->activeCampaigns = DonationCampaign::where('status', 'active')->count();
        $this->recentDonations = Donation::with(['donor', 'campaign'])
            ->orderBy('donated_at', 'desc')
            ->limit(5)
            ->get();
        
        $totalCampaignGoals = DonationCampaign::where('status', 'active')->sum('goal_amount');
        $totalRaised = DonationCampaign::where('status', 'active')->sum('amount_raised');
        $this->donationGoalProgress = $totalCampaignGoals > 0 
            ? ($totalRaised / $totalCampaignGoals) * 100 
            : 0;

        // ========== BLOG STATISTICS ==========
        $this->totalBlogPosts = BlogPost::count();
        $this->publishedPosts = BlogPost::where('status', 'published')->count();
        $this->draftPosts = BlogPost::where('status', 'draft')->count();
        $this->recentPosts = BlogPost::with('author')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // ========== INVOICE STATISTICS ==========
        $this->totalInvoices = Invoice::count();
        $this->paidInvoices = Invoice::where('net_payable', '>', 0)->count();
        $this->pendingInvoices = Invoice::where('net_payable', '>', 0)
            ->where('due_date', '>=', Carbon::now())
            ->count();
        $this->overdueInvoices = Invoice::where('net_payable', '>', 0)
            ->where('due_date', '<', Carbon::now())
            ->count();

        // ========== REVENUE TREND ==========
        $this->revenueByMonth = Invoice::select(
            DB::raw('DATE_FORMAT(invoice_date, "%Y-%m") as month'),
            DB::raw('SUM(net_payable) as total')
        )
            ->where('invoice_date', '>=', Carbon::now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
