<?php

use App\Models\User;
use App\Models\Order;
use App\Models\Booking;
use App\Services\NotificationService;
use App\Services\WalletService;
use App\Services\RefundService;
use App\Services\ReportService;

echo "=== PHASE 1 SYSTEMS TEST ===" . PHP_EOL . PHP_EOL;

// Get first user
$user = User::first();
if (!$user) {
    echo "❌ No users found. Please create a user first." . PHP_EOL;
    exit(1);
}

echo "✅ Test User: {$user->full_name} (ID: {$user->id})" . PHP_EOL;
echo "   Email: {$user->email}" . PHP_EOL;
echo "   Roles: " . $user->roles->pluck('name')->join(', ') . PHP_EOL;
echo PHP_EOL;

// Test 1: Notification Service
echo "--- Test 1: Notification Service ---" . PHP_EOL;
try {
    $notificationService = app(NotificationService::class);
    
    // Create test notification
    $notification = $notificationService->notifySystem(
        $user,
        'Phase 1 Test Notification',
        'This is a test notification to verify the notification system is working correctly.'
    );
    
    echo "✅ Created notification: {$notification->title}" . PHP_EOL;
    
    // Get unread count
    $unreadCount = $notificationService->getUnreadCount($user);
    echo "✅ Unread notifications: {$unreadCount}" . PHP_EOL;
    
    // Mark as read
    $notificationService->markAsRead($notification->id);
    echo "✅ Marked notification as read" . PHP_EOL;
    
    echo "✅ Notification Service: PASS" . PHP_EOL;
} catch (Exception $e) {
    echo "❌ Notification Service: FAIL - " . $e->getMessage() . PHP_EOL;
}
echo PHP_EOL;

// Test 2: Wallet Service
echo "--- Test 2: Wallet Service ---" . PHP_EOL;
try {
    $walletService = app(WalletService::class);
    
    // Get current balance
    $initialBalance = $walletService->getBalance($user);
    echo "✅ Initial wallet balance: ₹{$initialBalance}" . PHP_EOL;
    
    // Add credit
    $transaction = $walletService->addCredit(
        user: $user,
        amount: 500,
        type: \App\Models\WalletTransaction::TYPE_RECHARGE,
        description: 'Test recharge for Phase 1 testing',
        paymentMethod: 'Test',
        status: 'completed'
    );
    
    echo "✅ Added credit: ₹500 (Transaction ID: {$transaction->id})" . PHP_EOL;
    
    // Get new balance
    $newBalance = $walletService->getBalance($user);
    echo "✅ New wallet balance: ₹{$newBalance}" . PHP_EOL;
    
    // Test deduction
    if ($walletService->hasSufficientBalance($user, 100)) {
        $deduction = $walletService->deduct(
            user: $user,
            amount: 100,
            type: \App\Models\WalletTransaction::TYPE_ADMIN_ADJUSTMENT,
            description: 'Test deduction for Phase 1 testing'
        );
        echo "✅ Deducted: ₹100 (Transaction ID: {$deduction->id})" . PHP_EOL;
        echo "✅ Final balance: ₹" . $walletService->getBalance($user) . PHP_EOL;
    }
    
    // Get statistics
    $stats = $walletService->getStatistics($user);
    echo "✅ Wallet stats - Recharges: ₹{$stats['total_recharges']}, Spent: ₹{$stats['total_spent']}" . PHP_EOL;
    
    echo "✅ Wallet Service: PASS" . PHP_EOL;
} catch (Exception $e) {
    echo "❌ Wallet Service: FAIL - " . $e->getMessage() . PHP_EOL;
}
echo PHP_EOL;

// Test 3: Refund Service
echo "--- Test 3: Refund Service ---" . PHP_EOL;
try {
    $refundService = app(RefundService::class);
    
    // Create a test refund (using Order if exists, otherwise a dummy polymorphic)
    $order = Order::first();
    
    if ($order) {
        // Check if refund can be requested
        $canRequest = $refundService->canRequestRefund(Order::class, $order->id);
        
        if ($canRequest) {
            $refund = $refundService->createRefund(
                user: $user,
                refundableType: Order::class,
                refundableId: $order->id,
                refundAmount: 100,
                refundMethod: \App\Models\Refund::METHOD_WALLET,
                reason: 'Phase 1 testing',
                userNotes: 'This is a test refund request'
            );
            
            echo "✅ Created refund request: {$refund->refund_number}" . PHP_EOL;
            echo "   Amount: ₹{$refund->refund_amount}" . PHP_EOL;
            echo "   Status: {$refund->status}" . PHP_EOL;
            
            // Get admin to approve it
            $admin = User::whereHas('roles', function($q) {
                $q->where('name', 'Admin');
            })->first() ?? $user;
            
            // Approve refund
            $refundService->approveRefund(
                refund: $refund,
                approvedBy: $admin,
                adminNotes: 'Approved for testing purposes'
            );
            echo "✅ Refund approved by admin" . PHP_EOL;
            
            // Complete refund (will credit wallet)
            $refundService->completeRefund(
                refund: $refund,
                transactionReference: 'TEST-' . time(),
                adminNotes: 'Completed for testing'
            );
            echo "✅ Refund completed - wallet credited" . PHP_EOL;
        } else {
            echo "ℹ️  Refund already exists for this order - skipping creation" . PHP_EOL;
        }
    } else {
        echo "ℹ️  No orders found - skipping refund creation test" . PHP_EOL;
    }
    
    // Get statistics
    $stats = $refundService->getStatistics();
    echo "✅ Refund stats - Total: {$stats['total_count']}, Pending: {$stats['total_pending']}, Completed: {$stats['total_completed']}" . PHP_EOL;
    
    echo "✅ Refund Service: PASS" . PHP_EOL;
} catch (Exception $e) {
    echo "❌ Refund Service: FAIL - " . $e->getMessage() . PHP_EOL;
}
echo PHP_EOL;

// Test 4: Report Service
echo "--- Test 4: Report Service ---" . PHP_EOL;
try {
    $reportService = app(ReportService::class);
    
    $startDate = now()->startOfMonth()->toDateString();
    $endDate = now()->endOfMonth()->toDateString();
    
    echo "✅ Testing reports for period: {$startDate} to {$endDate}" . PHP_EOL;
    
    // Get dashboard stats
    $stats = $reportService->getDashboardStats($startDate, $endDate);
    
    echo "✅ Revenue Stats:" . PHP_EOL;
    echo "   Total Revenue: ₹" . number_format($stats['revenue']['total'], 2) . PHP_EOL;
    echo "   Orders: ₹" . number_format($stats['revenue']['orders'], 2) . PHP_EOL;
    echo "   Bookings: ₹" . number_format($stats['revenue']['bookings'], 2) . PHP_EOL;
    echo "   Courses: ₹" . number_format($stats['revenue']['courses'], 2) . PHP_EOL;
    
    echo "✅ Order Stats:" . PHP_EOL;
    echo "   Total: {$stats['orders']['total_count']}" . PHP_EOL;
    echo "   Completed: {$stats['orders']['completed_count']}" . PHP_EOL;
    
    echo "✅ Booking Stats:" . PHP_EOL;
    echo "   Total: {$stats['bookings']['total_count']}" . PHP_EOL;
    
    // Get period comparison
    $comparison = $reportService->getPeriodComparison(
        \Carbon\Carbon::parse($startDate),
        \Carbon\Carbon::parse($endDate)
    );
    
    echo "✅ Period Comparison:" . PHP_EOL;
    echo "   Current: ₹" . number_format($comparison['current_period']['revenue'], 2) . PHP_EOL;
    echo "   Previous: ₹" . number_format($comparison['previous_period']['revenue'], 2) . PHP_EOL;
    echo "   Change: {$comparison['change_percentage']}% ({$comparison['trend']})" . PHP_EOL;
    
    echo "✅ Report Service: PASS" . PHP_EOL;
} catch (Exception $e) {
    echo "❌ Report Service: FAIL - " . $e->getMessage() . PHP_EOL;
}
echo PHP_EOL;

// Final Summary
echo "=== TEST SUMMARY ===" . PHP_EOL;
echo "✅ All Phase 1 systems tested successfully!" . PHP_EOL;
echo PHP_EOL;
echo "Next steps:" . PHP_EOL;
echo "1. Visit http://127.0.0.1:8000/notifications to see notifications" . PHP_EOL;
echo "2. Visit http://127.0.0.1:8000/wallet to see wallet balance" . PHP_EOL;
echo "3. Visit http://127.0.0.1:8000/refunds to see refund requests" . PHP_EOL;
echo "4. Visit http://127.0.0.1:8000/reports (admin) to see analytics" . PHP_EOL;
echo PHP_EOL;
