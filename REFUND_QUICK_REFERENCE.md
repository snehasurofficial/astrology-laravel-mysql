# Refund Management System - Quick Reference

## Overview
Complete refund request and processing system with multi-step approval workflow, integrated with wallet and notifications.

---

## UI Components

### User Interface
**Route**: `/refunds`  
**Component**: `App\Livewire\Refund\UserRefunds`

**Features**:
- View all refund requests
- Filter by status (pending, approved, rejected, completed, cancelled)
- View refund details and admin notes
- Cancel pending requests
- Color-coded status badges
- Processing timeline display

### Admin Interface
**Route**: `/refunds/admin`  
**Component**: `App\Livewire\Refund\AdminRefunds`  
**Access**: Admin role required

**Features**:
- Statistics dashboard:
  - Pending refunds count and amount
  - Approved refunds count
  - Completed refunds count and amount
  - Average processing days
- Search by refund number or user name
- Filter by status
- Actions:
  - Approve (with optional notes)
  - Reject (with required reason)
  - Complete (process actual refund)
  - View details modal
- Pagination (20 per page)

---

## Service Usage

### RefundService Methods

#### 1. Create Refund Request
```php
use App\Services\RefundService;
use App\Models\Order;
use App\Models\Refund;

$refundService = app(RefundService::class);

$refund = $refundService->createRefund(
    user: $user,
    refundableType: Order::class,
    refundableId: $order->id,
    refundAmount: 1500.00,
    originalAmount: 1500.00, // Optional
    refundMethod: Refund::METHOD_WALLET,
    reason: 'Product not as described',
    userNotes: 'Please process refund to wallet'
);

// Auto-generates unique refund number: RFD20260108XXXX
// Sends notification to user
```

#### 2. Approve Refund (Admin)
```php
$refundService->approveRefund(
    refund: $refund,
    approvedBy: $admin,
    adminNotes: 'Verified and approved after checking order details'
);

// Updates status to 'approved'
// Sets processed_by and processed_at
// Sends notification to user
```

#### 3. Complete Refund (Process Actual Refund)
```php
$refundService->completeRefund(
    refund: $refund,
    transactionReference: 'TXN123456789', // Optional
    adminNotes: 'Refund processed successfully to wallet'
);

// For METHOD_WALLET: Credits wallet automatically via WalletService
// Updates status to 'completed'
// Sets completed_at timestamp
// Sends notification to user
```

#### 4. Reject Refund (Admin)
```php
$refundService->rejectRefund(
    refund: $refund,
    rejectedBy: $admin,
    adminNotes: 'Refund request does not meet policy criteria'
);

// Updates status to 'rejected'
// Sends notification with rejection reason
```

#### 5. Cancel Refund (User)
```php
$refundService->cancelRefund(
    refund: $refund,
    reason: 'No longer needed'
);

// Updates status to 'cancelled'
// Only allowed for pending refunds
```

#### 6. Check Refund Eligibility
```php
$canRequest = $refundService->canRequestRefund(
    refundableType: Order::class,
    refundableId: $order->id
);

if (!$canRequest) {
    // Already has pending or approved refund
}
```

#### 7. Get Statistics
```php
$stats = $refundService->getStatistics();

// Returns:
// [
//     'total_pending' => 5,
//     'pending_amount' => 7500.00,
//     'total_approved' => 3,
//     'total_completed' => 15,
//     'completed_amount' => 22500.00,
//     'total_rejected' => 2,
//     'average_processing_days' => 2.5
// ]
```

---

## Model Methods & Attributes

### Refund Model

#### Constants
```php
// Status constants
Refund::STATUS_PENDING
Refund::STATUS_APPROVED
Refund::STATUS_REJECTED
Refund::STATUS_COMPLETED
Refund::STATUS_CANCELLED

// Method constants
Refund::METHOD_WALLET
Refund::METHOD_ORIGINAL_PAYMENT
Refund::METHOD_BANK_TRANSFER
```

#### Status Check Methods
```php
$refund->isPending();     // bool
$refund->isApproved();    // bool
$refund->isCompleted();   // bool
$refund->isRejected();    // bool
```

#### Computed Attributes
```php
$refund->status_color;      // 'warning', 'info', 'danger', 'success', 'secondary'
$refund->method_label;      // 'Wallet Credit', 'Original Payment', 'Bank Transfer'
$refund->processing_days;   // int - days between request and completion
```

#### Relationships
```php
$refund->user;              // User who requested refund
$refund->processedBy;       // Admin who processed
$refund->refundable;        // Polymorphic: Order, Booking, Course, Donation
```

#### Scopes
```php
Refund::pending()->get();
Refund::approved()->get();
Refund::completed()->get();
Refund::rejected()->get();
Refund::recent()->get();    // Last 6 months
```

---

## Integration Examples

### 1. Add Refund Request to Order Page
```php
// In Order Livewire component
use App\Services\RefundService;

public function requestRefund()
{
    $refundService = app(RefundService::class);
    
    // Check if already requested
    if (!$refundService->canRequestRefund(Order::class, $this->order->id)) {
        session()->flash('error', 'Refund already requested for this order');
        return;
    }
    
    // Create refund
    $refund = $refundService->createRefund(
        user: auth()->user(),
        refundableType: Order::class,
        refundableId: $this->order->id,
        refundAmount: $this->order->total_amount,
        refundMethod: Refund::METHOD_WALLET,
        reason: 'Order cancellation',
        userNotes: $this->refundNotes
    );
    
    session()->flash('success', 'Refund request submitted: ' . $refund->refund_number);
}
```

### 2. Add Refund Request to Booking Page
```php
use App\Services\RefundService;
use App\Models\Booking;

public function cancelBooking()
{
    $refundService = app(RefundService::class);
    
    // Cancel booking
    $this->booking->update(['status' => 'cancelled']);
    
    // Create refund request
    $refund = $refundService->createRefund(
        user: $this->booking->user,
        refundableType: Booking::class,
        refundableId: $this->booking->id,
        refundAmount: $this->booking->amount,
        refundMethod: Refund::METHOD_WALLET,
        reason: 'Booking cancelled by user',
        userNotes: 'Please refund to wallet'
    );
    
    // Optionally auto-approve for cancellations
    $refundService->approveRefund(
        refund: $refund,
        approvedBy: auth()->user(),
        adminNotes: 'Auto-approved for booking cancellation'
    );
}
```

### 3. Process Refund with Payment Gateway
```php
public function processRefundToOriginalPayment($refund)
{
    // For original payment method refunds
    if ($refund->refund_method === Refund::METHOD_ORIGINAL_PAYMENT) {
        
        // Get original payment details from refundable
        $order = $refund->refundable; // Assuming it's an order
        $paymentGateway = $order->payment_gateway;
        
        // Process refund via gateway
        // Example: PayPal
        if ($paymentGateway === 'paypal') {
            $paypalService = app(\App\Services\PayPalService::class);
            $response = $paypalService->refundPayment(
                $order->transaction_id,
                $refund->refund_amount
            );
            
            // Complete refund
            $refundService->completeRefund(
                refund: $refund,
                transactionReference: $response['refund_id'],
                adminNotes: 'Refunded via PayPal'
            );
        }
    }
}
```

---

## Database Schema

### Refunds Table
```sql
CREATE TABLE refunds (
    id BIGINT UNSIGNED PRIMARY KEY,
    refund_number VARCHAR(255) UNIQUE,
    user_id BIGINT UNSIGNED,
    refundable_type VARCHAR(255),
    refundable_id BIGINT UNSIGNED,
    refund_amount DECIMAL(10,2),
    original_amount DECIMAL(10,2),
    refund_method VARCHAR(50),
    status VARCHAR(50),
    reason TEXT,
    user_notes TEXT,
    admin_notes TEXT,
    processed_by BIGINT UNSIGNED,
    requested_at TIMESTAMP,
    processed_at TIMESTAMP,
    completed_at TIMESTAMP,
    transaction_reference VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    INDEX idx_refundable (refundable_type, refundable_id),
    INDEX idx_status (status),
    INDEX idx_user (user_id),
    INDEX idx_requested_at (requested_at)
);
```

---

## Workflow Diagram

```
User Request
     ↓
PENDING (auto-notification sent)
     ↓
Admin Reviews
     ↓
     ├─→ APPROVED (notification sent)
     │        ↓
     │   Admin Processes
     │        ↓
     │   COMPLETED (wallet credited if METHOD_WALLET, notification sent)
     │
     └─→ REJECTED (notification sent with reason)

User can CANCEL anytime during PENDING status
```

---

## Refund Methods

### 1. Wallet Credit (Recommended)
- **Constant**: `Refund::METHOD_WALLET`
- **Process**: Automatic via `WalletService::refund()`
- **Speed**: Instant
- **User Experience**: Best - immediate credit to wallet

### 2. Original Payment Method
- **Constant**: `Refund::METHOD_ORIGINAL_PAYMENT`
- **Process**: Manual via payment gateway API
- **Speed**: 3-7 business days
- **Requires**: Payment gateway integration

### 3. Bank Transfer
- **Constant**: `Refund::METHOD_BANK_TRANSFER`
- **Process**: Manual bank transfer
- **Speed**: 3-5 business days
- **Requires**: User bank details

---

## Notifications Integration

All refund status changes automatically send notifications:

1. **Refund Requested** (User creates request)
   - Title: "Refund Request Submitted"
   - Message: "Your refund request #{refund_number} has been submitted"
   
2. **Refund Approved** (Admin approves)
   - Title: "Refund Request Approved"
   - Message: "Your refund request #{refund_number} has been approved"
   
3. **Refund Completed** (Actual refund processed)
   - Title: "Refund Completed"
   - Message: "Your refund of ₹{amount} has been processed"
   
4. **Refund Rejected** (Admin rejects)
   - Title: "Refund Request Rejected"
   - Message: "Your refund request #{refund_number} has been rejected"

---

## Security Features

1. **Authorization**:
   - Users can only view/cancel their own refunds
   - Admin role required for approve/reject/complete actions
   
2. **Validation**:
   - Duplicate refund check via `canRequestRefund()`
   - Status transition validation (can't approve rejected refund)
   - Amount validation (can't refund more than original)
   
3. **Audit Trail**:
   - Tracks who processed refund (`processed_by`)
   - Timestamps for all status changes
   - Admin notes for transparency

---

## Testing Checklist

- [ ] User can create refund request
- [ ] Admin can view all refunds in admin panel
- [ ] Admin can approve refund
- [ ] Admin can reject refund with reason
- [ ] Admin can complete refund
- [ ] Wallet is credited automatically for METHOD_WALLET
- [ ] User receives notifications on all status changes
- [ ] User can cancel pending refund
- [ ] User cannot create duplicate refund for same entity
- [ ] Statistics display correctly
- [ ] Search and filters work properly
- [ ] Pagination works

---

## Troubleshooting

### Issue: Refund not appearing in admin panel
**Solution**: Check if migration ran successfully. Run `php artisan migrate` to ensure refunds table exists.

### Issue: Wallet not credited after completion
**Solution**: Verify refund method is `Refund::METHOD_WALLET` and WalletService is injected correctly in RefundService constructor.

### Issue: User not receiving notifications
**Solution**: Ensure NotificationService is working and user has `notifications()` relationship in User model.

### Issue: Cannot approve/reject refund
**Solution**: Verify logged-in user has 'admin' role via Spatie Permissions.

---

**Last Updated**: January 8, 2026  
**System Version**: Laravel 11 with Livewire 3
