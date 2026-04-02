<?php

use App\Livewire\AstrologerManagement\AstrologerProfilePage;
use App\Models\Astrologer;
use App\Models\Notification;
use App\Models\User;
use App\Services\TemplateMailService;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use function Pest\Laravel\actingAs;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
    Role::findOrCreate('admin', 'web');
});

afterEach(function () {
    \Mockery::close();
});

it('sends an approval email when an admin approves an astrologer profile', function () {
    $admin = makeTestUser([
        'user_code' => 'ADMIN001',
        'user_name' => 'admin001',
        'email' => 'admin001@example.com',
    ]);
    $admin->assignRole('admin');

    $astrologerUser = makeTestUser([
        'user_code' => 'ASTRO001',
        'user_name' => 'astro001',
        'email' => 'astro001@example.com',
        'first_name' => 'Riya',
        'last_name' => 'Sharma',
    ]);

    $astrologer = Astrologer::create([
        'user_id' => $astrologerUser->id,
        'name' => 'Riya Sharma',
        'display_name' => 'Astro Riya',
        'slug' => 'astro-riya',
        'kyc_status' => 'pending',
    ]);

    $mailService = \Mockery::mock(TemplateMailService::class);
    $mailService->shouldReceive('send')->once()->withArgs(function (
        string $templateName,
        string $toEmail,
        ?string $toName,
        array $data
    ) {
        return $templateName === 'astrologer-kyc-approved'
            && $toEmail === 'astro001@example.com'
            && $toName === 'Riya Sharma'
            && $data['recipient_name'] === 'Riya Sharma'
            && $data['astrologer_name'] === 'Astro Riya';
    })->andReturnTrue();

    app()->instance(TemplateMailService::class, $mailService);

    actingAs($admin);

    Livewire::test(AstrologerProfilePage::class, ['identifier' => $astrologer->id])
        ->set('moderationAction', 'approve')
        ->call('submitModeration');

    expect($astrologer->fresh()->kyc_status)->toBe('approved');

    $notification = Notification::query()->where('notifiable_id', $astrologerUser->id)->latest()->first();

    expect($notification)->not->toBeNull();
    expect($notification->title)->toBe('KYC Approved');
    expect($notification->data['status'])->toBe('approved');
});

it('sends a rejection email with issue details when an admin requests profile changes', function () {
    $admin = makeTestUser([
        'user_code' => 'ADMIN002',
        'user_name' => 'admin002',
        'email' => 'admin002@example.com',
    ]);
    $admin->assignRole('admin');

    $astrologerUser = makeTestUser([
        'user_code' => 'ASTRO002',
        'user_name' => 'astro002',
        'email' => 'astro002@example.com',
        'first_name' => 'Kabir',
        'last_name' => 'Das',
    ]);

    $astrologer = Astrologer::create([
        'user_id' => $astrologerUser->id,
        'name' => 'Kabir Das',
        'display_name' => 'Astro Kabir',
        'slug' => 'astro-kabir',
        'kyc_status' => 'pending',
    ]);

    $mailService = \Mockery::mock(TemplateMailService::class);
    $mailService->shouldReceive('send')->once()->withArgs(function (
        string $templateName,
        string $toEmail,
        ?string $toName,
        array $data
    ) {
        return $templateName === 'astrologer-kyc-rejected'
            && $toEmail === 'astro002@example.com'
            && $toName === 'Kabir Das'
            && $data['issue_fields'] === 'Profile Photo, PAN Document'
            && $data['moderation_note'] === 'Please upload a clearer PAN document.';
    })->andReturnTrue();

    app()->instance(TemplateMailService::class, $mailService);

    actingAs($admin);

    Livewire::test(AstrologerProfilePage::class, ['identifier' => $astrologer->id])
        ->set('moderationAction', 'reject')
        ->set('selectedIssueFields', ['profile_photo', 'pan_document'])
        ->set('moderationNote', 'Please upload a clearer PAN document.')
        ->call('submitModeration');

    expect($astrologer->fresh()->kyc_status)->toBe('rejected');

    $notification = Notification::query()->where('notifiable_id', $astrologerUser->id)->latest()->first();

    expect($notification)->not->toBeNull();
    expect($notification->title)->toBe('Profile Update Required');
    expect($notification->data['issue_fields'])->toBe(['Profile Photo', 'PAN Document']);
    expect($notification->data['note'])->toBe('Please upload a clearer PAN document.');
});

function makeTestUser(array $overrides = []): User
{
    static $sequence = 100;

    $sequence++;

    return User::create(array_merge([
        'user_code' => 'USER' . $sequence,
        'first_name' => 'Test',
        'last_name' => 'User',
        'user_name' => 'user' . $sequence,
        'status' => 'Y',
        'mobile_no' => '999999' . str_pad((string) $sequence, 4, '0', STR_PAD_LEFT),
        'email' => 'user' . $sequence . '@example.com',
        'password' => Hash::make('password'),
    ], $overrides));
}
