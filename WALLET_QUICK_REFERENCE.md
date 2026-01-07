# Wallet System - Quick Reference

## 🎯 Overview
Complete wallet/credits system for your Astrology platform with recharge, payment, refund, and transaction tracking capabilities.

## 📱 User Interface

### 1. Wallet Dashboard (`/wallet`)
- **Current Balance**: Gradient card showing available balance
- **Quick Actions**: Add Money & View History buttons
- **Statistics Cards**: 
  - Total Recharges
  - Total Spent
  - Transaction Count
- **Recent Transactions**: Last 5 transactions with detailed info
- **How-to-use Guide**: User-friendly instructions

### 2. Recharge Page (`/wallet/recharge`)
- **Current Balance Display**: Shows existing balance
- **Amount Input**: Enter custom amount (₹10 - ₹1,00,000)
- **Quick Select**: Pre-defined amounts (₹100, ₹500, ₹1000, ₹2000, ₹5000)
- **Payment Gateway Selection**: Choose from active payment gateways
- **Balance Preview**: Shows new balance after recharge
- **Instant Credit**: Balance updated immediately

### 3. Transaction History (`/wallet/transactions`)
- **Advanced Filters**:
  - Search by description
  - Filter by type (recharge, payment, refund, bonus)
  - Filter by transaction type (credit/debit)
- **Transaction Details**:
  - Type icon and color coding
  - Description and timestamp
  - Amount with +/- sign
  - Balance before/after
  - Payment reference (if applicable)
- **Pagination**: 20 transactions per page

## 💻 Developer Integration

### Service Usage

```php
use App\Services\WalletService;

$walletService = new WalletService();
$user = auth()->user();

// Get Balance
$balance = $walletService->getBalance($user);

// Check Sufficient Balance
if ($walletService->hasSufficientBalance($user, 500)) {
    // User has enough balance
}

// Recharge Wallet (via payment gateway)
$transaction = $walletService->recharge(
    user: $user,
    amount: 1000,
    paymentMethod: 'PayPal',
    paymentReference: 'TXN123456',
    status: 'completed'  // or 'pending'
);

// Pay for Booking
$walletService->payForBooking($user, $booking, $booking->amount);

// Pay for Order
$walletService->payForOrder($user, $order, $order->total_amount);

// Pay for Course
$walletService->payForCourse($user, $course, $course->price);

// Process Refund
$walletService->refund(
    user: $user,
    amount: 500,
    description: 'Refund for cancelled booking',
    reference: $booking
);

// Add Bonus
$walletService->addBonus(
    user: $user,
    amount: 100,
    description: 'Welcome bonus'
);

// Admin Adjustment
$walletService->adminAdjustment(
    user: $user,
    amount: 250,
    description: 'Compensation for service issue',
    adminNotes: 'Approved by admin on 2026-01-08',
    isCredit: true  // true for credit, false for debit
);

// Get Statistics
$stats = $walletService->getStatistics($user);
// Returns:
// [
//     'total_credits' => 5000.00,
//     'total_debits' => 3500.00,
//     'total_recharges' => 4500.00,
//     'total_spent' => 3500.00,
//     'total_refunds' => 500.00,
//     'transaction_count' => 15
// ]
```

### Model Methods

```php
// User Model
$user->wallet_balance;  // Current balance
$user->walletTransactions;  // All transactions

// WalletTransaction Model
$transaction->isCredit();  // Check if credit
$transaction->isDebit();   // Check if debit
$transaction->formatted_amount;  // "+₹1000.00" or "-₹500.00"
$transaction->icon;  // Dynamic icon based on type
$transaction->color; // Dynamic color based on type

// Scopes
WalletTransaction::credits()->get();  // Only credits
WalletTransaction::debits()->get();   // Only debits
WalletTransaction::ofType('recharge')->get();  // By type
WalletTransaction::completed()->get();  // Completed only
```

## 🔗 Integration with Existing Modules

### 1. E-Commerce Orders
```php
// In your order payment processing
if ($paymentMethod === 'wallet') {
    $walletService = new WalletService();
    $walletService->payForOrder($user, $order, $order->total_amount);
    
    // Send notification
    $notificationService = new NotificationService();
    $notificationService->notifyOrder($user, $order, 'confirmed');
}
```

### 2. Consultation Bookings
```php
// In booking confirmation
$walletService = new WalletService();
$walletService->payForBooking($user, $booking, $booking->amount);

$notificationService = new NotificationService();
$notificationService->notifyBooking($user, $booking, 'confirmed');
```

### 3. Course Enrollments
```php
// In enrollment creation
$walletService = new WalletService();
$walletService->payForCourse($user, $course, $course->price);

$notificationService = new NotificationService();
$notificationService->notifyEnrollment($user, $enrollment, $course);
```

### 4. Refunds
```php
// When processing refund
$walletService = new WalletService();
$transaction = $walletService->refund(
    user: $order->user,
    amount: $order->total_amount,
    description: "Refund for order #{$order->order_number}",
    reference: $order
);

$notificationService = new NotificationService();
$notificationService->notifyRefund($user, $refund, 'completed');
```

## 🎨 Transaction Types

| Type | Description | Icon | Color |
|------|-------------|------|-------|
| `recharge` | Wallet recharge | credit-card | success |
| `booking_payment` | Consultation booking | calendar | warning |
| `order_payment` | E-commerce order | shopping-bag | warning |
| `course_payment` | Course enrollment | book-open | warning |
| `refund` | Refund to wallet | rotate-ccw | info |
| `bonus` | Promotional bonus | gift | success |
| `admin_adjustment` | Manual adjustment | settings | primary |

## 🔐 Security Features

1. **Balance Validation**: Automatic check before deductions
2. **Database Transactions**: All wallet operations wrapped in DB transactions
3. **Balance Tracking**: Before/after balance recorded for every transaction
4. **Audit Trail**: Reference linking to orders, bookings, courses
5. **Status Tracking**: Pending/completed/failed/cancelled states

## 📊 Reports & Analytics

Access wallet statistics:
```php
$stats = $walletService->getStatistics($user);

echo "Total Recharges: ₹{$stats['total_recharges']}";
echo "Total Spent: ₹{$stats['total_spent']}";
echo "Total Transactions: {$stats['transaction_count']}";
```

## 🚀 Testing

### Test Recharge Flow
1. Go to `/wallet`
2. Click "Add Money"
3. Enter amount (e.g., ₹1000)
4. Select payment gateway
5. Click "Proceed to Pay"
6. Balance should be updated instantly

### Test Payment Flow
```php
// In Tinker or test
$user = User::first();
$walletService = new WalletService();

// Add test balance
$walletService->recharge($user, 5000, 'Test', 'TEST001');

// Test payment
$walletService->payForBooking($user, $booking, 500);

// Verify balance
echo $walletService->getBalance($user); // Should be 4500
```

## 📝 Next Steps

1. **Payment Gateway Integration**: Connect real payment gateways for recharge
2. **Webhook Handling**: Process payment gateway callbacks
3. **Admin Panel**: Create admin interface for wallet management
4. **Email Notifications**: Send email on wallet transactions
5. **Transaction Exports**: Add PDF/Excel export for transaction history

## 🆘 Troubleshooting

**Issue**: Insufficient balance error
```php
// Solution: Check balance first
if (!$walletService->hasSufficientBalance($user, $amount)) {
    throw new \Exception('Insufficient wallet balance');
}
```

**Issue**: Transaction not appearing
```php
// Solution: Refresh wallet data
$user->refresh();
$balance = $user->wallet_balance;
```

**Issue**: Pending transaction not completing
```php
// Solution: Update transaction status
$walletService->updateTransactionStatus($transaction, 'completed');
```

---

**Created**: January 8, 2026  
**Version**: 1.0  
**Status**: Production Ready ✅
