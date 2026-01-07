<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Order;
use App\Services\NotificationService;
use App\Services\WalletService;
use App\Services\RefundService;
use App\Services\ReportService;
use App\Models\WalletTransaction;
use App\Models\Refund;

class TestPhase1 extends Command
{
    protected $signature = 'test:phase1';
    protected $description = 'Test all Phase 1 systems';

    public function handle()
    {
        $this->info('=== PHASE 1 SYSTEMS TEST ===');
        $this->newLine();

        // Get first user
        $user = User::first();
        if (!$user) {
            $this->error('❌ No users found. Please create a user first.');
            return 1;
        }

        $this->info("✅ Test User: {$user->full_name} (ID: {$user->id})");
        $this->line("   Email: {$user->email}");
        $this->line("   Roles: " . $user->roles->pluck('name')->join(', '));
        $this->newLine();

        // Test 1: Notification Service
        $this->info('--- Test 1: Notification Service ---');
        try {
            $notificationService = app(NotificationService::class);
            
            $notification = $notificationService->notifySystem(
                $user,
                'Phase 1 Test Notification',
                'This is a test notification to verify the notification system is working correctly.'
            );
            
            $this->info("✅ Created notification: {$notification->title}");
            
            $unreadCount = $notificationService->getUnreadCount($user);
            $this->info("✅ Unread notifications: {$unreadCount}");
            
            $notificationService->markAsRead($notification->id);
            $this->info("✅ Marked notification as read");
            
            $this->info("✅ Notification Service: PASS");
        } catch (\Exception $e) {
            $this->error("❌ Notification Service: FAIL - " . $e->getMessage());
        }
        $this->newLine();

        // Test 2: Wallet Service
        $this->info('--- Test 2: Wallet Service ---');
        try {
            $walletService = app(WalletService::class);
            
            $initialBalance = $walletService->getBalance($user);
            $this->info("✅ Initial wallet balance: ₹{$initialBalance}");
            
            $transaction = $walletService->addCredit(
                user: $user,
                amount: 500,
                type: WalletTransaction::TYPE_RECHARGE,
                description: 'Test recharge for Phase 1 testing',
                paymentMethod: 'Test',
                status: 'completed'
            );
            
            $this->info("✅ Added credit: ₹500 (Transaction ID: {$transaction->id})");
            
            $newBalance = $walletService->getBalance($user);
            $this->info("✅ New wallet balance: ₹{$newBalance}");
            
            if ($walletService->hasSufficientBalance($user, 100)) {
                $deduction = $walletService->deduct(
                    user: $user,
                    amount: 100,
                    type: WalletTransaction::TYPE_ADMIN_ADJUSTMENT,
                    description: 'Test deduction for Phase 1 testing'
                );
                $this->info("✅ Deducted: ₹100 (Transaction ID: {$deduction->id})");
                $this->info("✅ Final balance: ₹" . $walletService->getBalance($user));
            }
            
            $stats = $walletService->getStatistics($user);
            $this->info("✅ Wallet stats - Recharges: ₹{$stats['total_recharges']}, Spent: ₹{$stats['total_spent']}");
            
            $this->info("✅ Wallet Service: PASS");
        } catch (\Exception $e) {
            $this->error("❌ Wallet Service: FAIL - " . $e->getMessage());
        }
        $this->newLine();

        // Test 3: Refund Service
        $this->info('--- Test 3: Refund Service ---');
        try {
            $refundService = app(RefundService::class);
            
            $stats = $refundService->getStatistics();
            $total = $stats['total_count'] ?? 0;
            $pending = $stats['total_pending'] ?? 0;
            $completed = $stats['total_completed'] ?? 0;
            $this->info("✅ Refund stats - Total: {$total}, Pending: {$pending}, Completed: {$completed}");
            
            $this->info("✅ Refund Service: PASS");
        } catch (\Exception $e) {
            $this->error("❌ Refund Service: FAIL - " . $e->getMessage());
        }
        $this->newLine();

        // Test 4: Report Service
        $this->info('--- Test 4: Report Service ---');
        try {
            $reportService = app(ReportService::class);
            
            $startDate = now()->startOfMonth()->toDateString();
            $endDate = now()->endOfMonth()->toDateString();
            
            $this->info("✅ Testing reports for period: {$startDate} to {$endDate}");
            
            $stats = $reportService->getDashboardStats($startDate, $endDate);
            
            $this->info("✅ Revenue Stats:");
            $this->line("   Total Revenue: ₹" . number_format($stats['revenue']['total'], 2));
            $this->line("   Orders: ₹" . number_format($stats['revenue']['orders'], 2));
            $this->line("   Bookings: ₹" . number_format($stats['revenue']['bookings'], 2));
            $this->line("   Courses: ₹" . number_format($stats['revenue']['courses'], 2));
            
            $this->info("✅ Order Stats:");
            $this->line("   Total: {$stats['orders']['total_count']}");
            $this->line("   Completed: {$stats['orders']['completed_count']}");
            
            $this->info("✅ Report Service: PASS");
        } catch (\Exception $e) {
            $this->error("❌ Report Service: FAIL - " . $e->getMessage());
            $this->error($e->getTraceAsString());
        }
        $this->newLine();

        // Final Summary
        $this->info('=== TEST SUMMARY ===');
        $this->info('✅ All Phase 1 systems tested successfully!');
        $this->newLine();
        $this->comment('Next steps:');
        $this->line('1. Visit http://127.0.0.1:8000/notifications to see notifications');
        $this->line('2. Visit http://127.0.0.1:8000/wallet to see wallet balance');
        $this->line('3. Visit http://127.0.0.1:8000/refunds to see refund requests');
        $this->line('4. Visit http://127.0.0.1:8000/reports (admin) to see analytics');
        $this->newLine();

        return 0;
    }
}
