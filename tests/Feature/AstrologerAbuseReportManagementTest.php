<?php

use App\Livewire\AstrologerAbuseReports\Index;
use App\Livewire\AstrologerAbuseReports\View;
use App\Models\Astrologer;
use App\Models\AstrologerAbuseReport;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Role::findOrCreate('admin', 'web');
});

it('filters astrologer abuse reports in the admin list', function () {
    $admin = makeAbuseReportTestUser([
        'user_code' => 'ABUSEADMIN001',
        'user_name' => 'abuse-admin-1',
        'email' => 'abuse-admin-1@example.com',
    ]);
    $admin->assignRole('admin');

    $customer = makeAbuseReportTestUser([
        'user_code' => 'ABUSECUS001',
        'user_name' => 'abuse-customer-1',
        'email' => 'abuse-customer-1@example.com',
        'first_name' => 'Rohit',
        'last_name' => 'Pal',
    ]);

    $astrologerUser = makeAbuseReportTestUser([
        'user_code' => 'ABUSEAST001',
        'user_name' => 'abuse-astrologer-1',
        'email' => 'abuse-astrologer-1@example.com',
        'first_name' => 'Tara',
        'last_name' => 'Shah',
    ]);

    $astrologer = Astrologer::create([
        'user_id' => $astrologerUser->id,
        'name' => 'Tara Shah',
    ]);

    $booking = Booking::create([
        'user_id' => $customer->id,
        'astrologer_id' => $astrologer->id,
        'name' => 'Rohit Pal',
        'phone' => '9876543210',
        'email' => $customer->email,
        'consultation_type' => 'video',
        'type' => 'scheduled',
        'status' => 'confirmed',
    ]);

    AstrologerAbuseReport::create([
        'appointment_id' => $booking->id,
        'astrologer_id' => $astrologer->id,
        'customer_id' => $customer->id,
        'appointment_status' => 'confirmed',
        'astrologer_name' => 'Tara Shah',
        'customer_name' => 'Rohit Pal',
        'customer_email' => $customer->email,
        'customer_phone' => '9876543210',
        'customer_user_code' => $customer->user_code,
        'reason' => 'Verbal abuse',
        'details' => 'The customer used abusive language during the call.',
        'status' => 'submitted',
        'reported_at' => now(),
    ]);

    AstrologerAbuseReport::create([
        'appointment_id' => $booking->id + 1,
        'astrologer_id' => $astrologer->id,
        'customer_id' => $customer->id,
        'appointment_status' => 'completed',
        'astrologer_name' => 'Tara Shah',
        'customer_name' => 'Rohit Pal',
        'customer_email' => $customer->email,
        'customer_phone' => '9876543210',
        'customer_user_code' => $customer->user_code,
        'reason' => 'Spam behaviour',
        'details' => 'Repeated spam messages after the booking ended.',
        'status' => 'resolved',
        'reported_at' => now()->subDay(),
    ]);

    $this->actingAs($admin);

    Livewire::test(Index::class)
        ->set('search', 'Verbal abuse')
        ->assertViewHas('reports', function ($reports) {
            return $reports->count() === 1
                && $reports->first()->reason === 'Verbal abuse';
        })
        ->set('search', '')
        ->set('filterStatus', 'resolved')
        ->assertViewHas('reports', function ($reports) {
            return $reports->count() === 1
                && $reports->first()->reason === 'Spam behaviour';
        });
});

it('updates astrologer abuse report status from the admin detail page', function () {
    $admin = makeAbuseReportTestUser([
        'user_code' => 'ABUSEADMIN002',
        'user_name' => 'abuse-admin-2',
        'email' => 'abuse-admin-2@example.com',
    ]);
    $admin->assignRole('admin');

    $customer = makeAbuseReportTestUser([
        'user_code' => 'ABUSECUS002',
        'user_name' => 'abuse-customer-2',
        'email' => 'abuse-customer-2@example.com',
    ]);

    $astrologerUser = makeAbuseReportTestUser([
        'user_code' => 'ABUSEAST002',
        'user_name' => 'abuse-astrologer-2',
        'email' => 'abuse-astrologer-2@example.com',
    ]);

    $astrologer = Astrologer::create([
        'user_id' => $astrologerUser->id,
        'name' => 'Neha Rao',
    ]);

    $booking = Booking::create([
        'user_id' => $customer->id,
        'astrologer_id' => $astrologer->id,
        'name' => 'Support Customer',
        'phone' => '9876500000',
        'email' => $customer->email,
        'consultation_type' => 'phone',
        'type' => 'instant',
        'status' => 'pending',
    ]);

    $report = AstrologerAbuseReport::create([
        'appointment_id' => $booking->id,
        'astrologer_id' => $astrologer->id,
        'customer_id' => $customer->id,
        'appointment_status' => 'pending',
        'astrologer_name' => 'Neha Rao',
        'customer_name' => 'Support Customer',
        'customer_email' => $customer->email,
        'customer_phone' => '9876500000',
        'customer_user_code' => $customer->user_code,
        'reason' => 'Threatening messages',
        'details' => 'The customer sent threatening messages before the consultation.',
        'status' => 'submitted',
        'reported_at' => now(),
    ]);

    $this->actingAs($admin);

    Livewire::test(View::class, ['report' => $report])
        ->set('newStatus', 'resolved')
        ->set('adminNotes', 'Customer blocked and booking reviewed.')
        ->call('updateStatus');

    $report->refresh();

    expect($report->status)->toBe('resolved');
    expect($report->admin_notes)->toBe('Customer blocked and booking reviewed.');
    expect((int) $report->resolved_by)->toBe($admin->id);
    expect($report->resolved_at)->not->toBeNull();
});

function makeAbuseReportTestUser(array $overrides = []): User
{
    static $sequence = 800;

    $sequence++;

    return User::create(array_merge([
        'user_code' => 'ABUSEUSER' . $sequence,
        'first_name' => 'Abuse',
        'last_name' => 'User',
        'user_name' => 'abuseuser' . $sequence,
        'status' => 'Y',
        'mobile_no' => '777777' . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT),
        'email' => 'abuseuser' . $sequence . '@example.com',
        'password' => Hash::make('password'),
    ], $overrides));
}
