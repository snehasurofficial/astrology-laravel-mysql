<?php

use App\Livewire\SupportTicket\SupportTickets;
use App\Livewire\SupportTicket\SupportTicketView;
use App\Models\AddressBook;
use App\Models\Order;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Role::findOrCreate('admin', 'web');
});

it('filters support tickets in the admin list', function () {
    $admin = makeSupportTestUser([
        'user_code' => 'ADMINST001',
        'user_name' => 'support-admin-1',
        'email' => 'support-admin-1@example.com',
    ]);
    $admin->assignRole('admin');

    $customer = makeSupportTestUser([
        'user_code' => 'CUSST001',
        'user_name' => 'support-customer-1',
        'email' => 'support-customer-1@example.com',
        'first_name' => 'Asha',
        'last_name' => 'Roy',
    ]);

    $order = makeSupportTestOrder($customer, 'ORD-ST-001');

    SupportTicket::create([
        'user_id' => $customer->id,
        'model_type' => Order::class,
        'model_id' => $order->id,
        'category' => 'payment_issue',
        'subject' => 'Payment pending',
        'description' => 'Customer reported that the payment page stalled.',
        'reason' => 'Payment stuck',
        'status' => 'open',
    ]);

    SupportTicket::create([
        'user_id' => $customer->id,
        'model_type' => Order::class,
        'model_id' => $order->id,
        'category' => 'delivery_issue',
        'subject' => 'Delivery follow-up',
        'description' => 'Package status has not changed.',
        'reason' => 'Shipment delayed',
        'status' => 'closed',
    ]);

    $this->actingAs($admin);

    Livewire::test(SupportTickets::class)
        ->set('search', 'Payment pending')
        ->assertSee('Payment pending')
        ->assertDontSee('Delivery follow-up')
        ->set('search', '')
        ->set('filterStatus', 'closed')
        ->assertSee('Delivery follow-up')
        ->assertDontSee('Payment pending')
        ->set('filterStatus', 'all')
        ->set('filterCategory', 'payment_issue')
        ->assertSee('Payment pending')
        ->assertDontSee('Delivery follow-up');
});

it('updates support ticket status assignment and admin remark', function () {
    $admin = makeSupportTestUser([
        'user_code' => 'ADMINST002',
        'user_name' => 'support-admin-2',
        'email' => 'support-admin-2@example.com',
    ]);
    $admin->assignRole('admin');

    $assignee = makeSupportTestUser([
        'user_code' => 'ADMINST003',
        'user_name' => 'support-admin-3',
        'email' => 'support-admin-3@example.com',
        'first_name' => 'Mira',
        'last_name' => 'Sen',
    ]);
    $assignee->assignRole('admin');

    $customer = makeSupportTestUser([
        'user_code' => 'CUSST002',
        'user_name' => 'support-customer-2',
        'email' => 'support-customer-2@example.com',
    ]);

    $order = makeSupportTestOrder($customer, 'ORD-ST-002');

    $ticket = SupportTicket::create([
        'user_id' => $customer->id,
        'model_type' => Order::class,
        'model_id' => $order->id,
        'category' => 'refund',
        'subject' => 'Refund request',
        'description' => 'Customer requested a refund after duplicate charge.',
        'reason' => 'Duplicate charge',
        'status' => 'open',
        'custom_properties' => [],
    ]);

    $this->actingAs($admin);

    Livewire::test(SupportTicketView::class, ['ticket' => $ticket])
        ->set('newStatus', 'under_review')
        ->set('assigned_to', (string) $assignee->id)
        ->set('remark', 'Investigating the payment gateway logs.')
        ->call('updateStatus');

    $ticket->refresh();

    expect($ticket->status)->toBe('under_review');
    expect((int) $ticket->assigned_to)->toBe($assignee->id);
    expect($ticket->approved_at)->toBeNull();
    expect($ticket->closed_at)->toBeNull();
    expect($ticket->custom_properties['admin_updates'])->toHaveCount(1);
    expect($ticket->custom_properties['admin_updates'][0]['remark'])->toBe('Investigating the payment gateway logs.');
    expect((int) $ticket->custom_properties['admin_updates'][0]['updated_by'])->toBe($admin->id);
});

function makeSupportTestUser(array $overrides = []): User
{
    static $sequence = 500;

    $sequence++;

    return User::create(array_merge([
        'user_code' => 'STUSER' . $sequence,
        'first_name' => 'Support',
        'last_name' => 'User',
        'user_name' => 'supportuser' . $sequence,
        'status' => 'Y',
        'mobile_no' => '888888' . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT),
        'email' => 'supportuser' . $sequence . '@example.com',
        'password' => Hash::make('password'),
    ], $overrides));
}

function makeSupportTestOrder(User $user, string $orderNumber): Order
{
    $address = AddressBook::create([
        'user_id' => $user->id,
        'billing_first_name' => $user->first_name,
        'billing_last_name' => $user->last_name,
        'billing_email' => $user->email,
        'billing_phone_number' => $user->mobile_no,
        'billing_address' => '123 Test Street',
        'billing_country' => 'India',
        'billing_state' => 'West Bengal',
        'billing_city' => 'Kolkata',
        'billing_zip_code' => '700001',
        'shipping_first_name' => $user->first_name,
        'shipping_last_name' => $user->last_name,
        'shipping_email' => $user->email,
        'shipping_phone_number' => $user->mobile_no,
        'shipping_address' => '123 Test Street',
        'shipping_country' => 'India',
        'shipping_state' => 'West Bengal',
        'shipping_city' => 'Kolkata',
        'shipping_zip_code' => '700001',
        'is_default' => 1,
    ]);

    return Order::create([
        'user_id' => $user->id,
        'order_number' => $orderNumber,
        'address_book_id' => $address->id,
        'coupon_discount' => 0,
        'price_subtotal' => 1000,
        'price_gst' => 180,
        'price_shipping' => 0,
        'discounted_price' => 0,
        'total_amount' => 1180,
        'payment_method' => 'online',
        'payment_status' => 'pending',
        'order_status' => 'pending',
    ]);
}
