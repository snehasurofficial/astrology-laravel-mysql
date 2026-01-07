# Phase 1 Testing Checklist

**Server Status**: ✅ Running on http://127.0.0.1:8000

---

## Pre-Test Setup

Before testing, make sure you:
1. ✅ Have a user account (login to the application)
2. ✅ Have admin role (for Reports & Refund Admin)
3. ✅ Database migrations are run

---

## Test 1: Notifications System

### Notification Bell (Header)
- [ ] Navigate to http://127.0.0.1:8000/dashboard
- [ ] Check if notification bell icon appears in header
- [ ] Click bell to see dropdown
- [ ] Verify unread count badge displays

### Notifications Page
- [ ] Click "View All" in notification dropdown or navigate to http://127.0.0.1:8000/notifications
- [ ] Verify page loads without errors
- [ ] Test filters (by type, by status)
- [ ] Test "Mark All as Read" button
- [ ] Test "Clear All" button
- [ ] Test individual notification "Mark as Read"
- [ ] Test individual notification "Delete"

### Expected Result
✅ All notification features work  
✅ No console errors  
✅ Page loads correctly

---

## Test 2: Wallet System

### Wallet Dashboard
- [ ] Navigate to http://127.0.0.1:8000/wallet
- [ ] Verify balance card displays (should show ₹0.00 for new users)
- [ ] Check statistics cards (Recharges, Spent, Transactions)
- [ ] Verify recent transactions list
- [ ] Check "How to Use Your Wallet" guide section

### Wallet Recharge
- [ ] Click "Recharge Now" or navigate to http://127.0.0.1:8000/wallet/recharge
- [ ] Test amount input field
- [ ] Test quick amount buttons (₹100, ₹500, etc.)
- [ ] Verify balance preview updates
- [ ] Select a payment gateway
- [ ] Click "Proceed to Payment" (should work without errors)

### Transaction History
- [ ] Navigate to http://127.0.0.1:8000/wallet/transactions
- [ ] Verify transaction list displays
- [ ] Test search functionality
- [ ] Test filter by type
- [ ] Test filter by transaction type
- [ ] Verify pagination works

### Expected Result
✅ Wallet pages load correctly  
✅ Balance displays properly  
✅ Forms validate correctly  
✅ Navigation works

---

## Test 3: Refund Management System

### User Refunds (My Refunds)
- [ ] Navigate to http://127.0.0.1:8000/refunds
- [ ] Verify page loads without errors
- [ ] Check if empty state shows (no refunds yet)
- [ ] Test status filter dropdown
- [ ] Verify pagination

### Admin Refunds (Admin Panel)
**Note**: Requires admin role
- [ ] Navigate to http://127.0.0.1:8000/refunds/admin
- [ ] Verify statistics cards display:
  - Pending Refunds
  - Approved Refunds
  - Completed Refunds
  - Avg Processing Days
- [ ] Test search by refund number/user
- [ ] Test status filter
- [ ] Verify table displays correctly
- [ ] Check action buttons (Approve, Reject, Complete, View)

### Expected Result
✅ Both user and admin pages load  
✅ Statistics display correctly  
✅ Filters work  
✅ No errors in console

---

## Test 4: Reports & Analytics Dashboard

**Note**: Requires admin role

### Reports Dashboard
- [ ] Navigate to http://127.0.0.1:8000/reports
- [ ] Verify page loads without errors
- [ ] Check if quick filters dropdown works:
  - Today
  - Yesterday
  - This Week
  - Last Week
  - This Month
  - Last Month
  - Last 30 Days
  - Last 90 Days
  - This Year
  - Custom Range
- [ ] Test custom date range picker
- [ ] Click "Apply Filter" button

### Charts & Visualizations
- [ ] Verify "Daily Revenue Trend" chart displays
- [ ] Verify "Revenue Breakdown" doughnut chart displays
- [ ] Check if charts are interactive (hover tooltips)

### Statistics Cards
- [ ] Verify all revenue cards display:
  - Total Revenue
  - Orders Revenue
  - Bookings Revenue
  - Courses Revenue
- [ ] Check module statistics cards:
  - Orders
  - Bookings
  - Enrollments
  - Donations
- [ ] Check wallet statistics card
- [ ] Check refunds statistics card

### Top Performers
- [ ] Verify "Top Products" card displays
- [ ] Verify "Top Astrologers" card displays
- [ ] Verify "Top Courses" card displays

### Export Functionality
- [ ] Click export button on "Top Products" card
- [ ] Click export button on "Top Astrologers" card
- [ ] Click export button on "Top Courses" card
- [ ] Click export buttons on Wallet/Refunds cards
- [ ] Verify CSV files download

### Expected Result
✅ Dashboard loads without errors  
✅ All charts render correctly  
✅ Statistics display properly  
✅ Filters work  
✅ Exports download successfully

---

## Test 5: Navigation & Integration

### Sidebar Navigation
- [ ] Verify "My Wallet" link appears in main sidebar
- [ ] Verify "My Refunds" link appears in main sidebar
- [ ] Verify "Refund Management" link appears in admin section (admin only)
- [ ] Verify "Reports & Analytics" link appears in admin section (admin only)
- [ ] Click each link to verify routing works

### Header Navigation
- [ ] Verify notification bell icon displays in header
- [ ] Verify unread count badge shows
- [ ] Click bell to open dropdown
- [ ] Verify dropdown displays correctly

### Expected Result
✅ All navigation links work  
✅ Pages load correctly  
✅ No routing errors

---

## Test 6: Service Layer (Optional - For Developers)

### Test via Tinker
Open Laravel Tinker: `php artisan tinker`

```php
// Test NotificationService
$user = \App\Models\User::first();
$service = app(\App\Services\NotificationService::class);
$service->notifySystem($user, 'Test notification', 'This is a test');

// Test WalletService
$walletService = app(\App\Services\WalletService::class);
$walletService->addCredit($user, 100, 'recharge', 'Test credit');
$balance = $walletService->getBalance($user);
echo "Balance: $balance";

// Test RefundService
$refundService = app(\App\Services\RefundService::class);
$stats = $refundService->getStatistics();
print_r($stats);

// Test ReportService
$reportService = app(\App\Services\ReportService::class);
$stats = $reportService->getDashboardStats(
    now()->startOfMonth()->toDateString(),
    now()->endOfMonth()->toDateString()
);
print_r($stats);
```

### Expected Result
✅ All services work without errors  
✅ Methods return expected data  
✅ Database transactions complete successfully

---

## Known Issues (Safe to Ignore)

1. **PHP Warnings**: `imagick` and `openssl` warnings are configuration issues, not affecting functionality
2. **IDE Errors**: VS Code may show errors for `auth()->user()` in Livewire components - these are false positives
3. **Empty Data**: If testing on fresh database, statistics will be zero - this is expected

---

## Test Results Summary

### Pass/Fail Criteria

**PASS** ✅ if:
- All pages load without errors
- Navigation works correctly
- Forms validate properly
- Charts display (even with zero data)
- No fatal PHP errors

**FAIL** ❌ if:
- 404 errors on routes
- Fatal PHP errors
- Database errors
- Missing components/views

---

## Next Steps After Testing

### If All Tests Pass ✅
1. Start integrating with existing modules
2. Add wallet payment options to checkout
3. Add refund buttons to orders/bookings
4. Trigger notifications on status changes

### If Any Tests Fail ❌
1. Check PHP error logs
2. Check browser console for JavaScript errors
3. Verify migrations ran successfully: `php artisan migrate:status`
4. Clear caches: `php artisan optimize:clear`
5. Check Livewire version: `php artisan about`

---

**Testing Date**: January 8, 2026  
**Tester**: _____________  
**Overall Status**: [ ] PASS  [ ] FAIL  

---

## Quick Commands Reference

```bash
# Start server
php artisan serve

# Clear all caches
php artisan optimize:clear

# Check migration status
php artisan migrate:status

# Run migrations
php artisan migrate

# Open tinker
php artisan tinker

# View logs
php artisan pail
```
