<?php

use App\Models\Astrologer;
use App\Models\Language;
use App\Models\Skill;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

use function Pest\Laravel\getJson;
use function Pest\Laravel\patchJson;

test('authenticated astrologer can fetch their profile via api', function () {
    $user = User::create([
        'user_code' => 'U000',
        'first_name' => 'Fetch',
        'last_name' => 'User',
        'email' => 'fetch@example.com',
        'mobile_no' => '9000000000',
        'password' => bcrypt('password'),
    ]);

    $astrologer = Astrologer::create([
        'user_id' => $user->id,
        'name' => 'Fetch User',
        'display_name' => 'Star Reader',
        'slug' => 'star-reader',
        'duration' => 30,
        'rate' => 20,
        'experience' => 5,
        'kyc_status' => 'approved',
        'online_status' => 'online',
        'education' => [],
    ]);

    $language = Language::create(['name' => 'English', 'code' => 'en', 'is_active' => true, 'sort_order' => 1]);
    $skill = Skill::create(['name' => 'Tarot', 'slug' => 'tarot', 'status' => true]);

    $astrologer->languages()->attach($language->id);
    $astrologer->skills()->attach($skill->id);
    $astrologer->availabilities()->create([
        'day' => 'Friday',
        'from_time' => '08:00',
        'to_time' => '10:00',
    ]);
    $astrologer->addMediaFromString('photo-file')->usingFileName('profile.jpg')->toMediaCollection('photo');
    $astrologer->addMediaFromString('aadhar-file')->usingFileName('aadhar.pdf')->toMediaCollection('aadhar_document');
    $astrologer->addMediaFromString('pan-file')->usingFileName('pan.pdf')->toMediaCollection('pan_document');
    $astrologer->addMediaFromString('signature-file')->usingFileName('signature.png')->toMediaCollection('signature');
    $astrologer->addMediaFromString('education-doc')->usingFileName('degree.pdf')->toMediaCollection('education_documents');

    Sanctum::actingAs($user);

    $response = getJson('/api/v1/astrologer/profile');

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'Astrologer profile fetched successfully.')
        ->assertJsonPath('astrologer.display_name', 'Star Reader')
        ->assertJsonPath('astrologer.user.email', 'fetch@example.com')
        ->assertJsonPath('astrologer.languages.0.name', 'English')
        ->assertJsonPath('astrologer.skills.0.name', 'Tarot')
        ->assertJsonPath('astrologer.availabilities.0.day', 'Friday')
        ->assertJsonPath('astrologer.education_documents.0.file_name', 'degree.pdf');

    expect($response->json('astrologer.photo_url'))->not->toBeEmpty();
    expect($response->json('astrologer.aadhar_document_url'))->not->toBeEmpty();
    expect($response->json('astrologer.pan_document_url'))->not->toBeEmpty();
    expect($response->json('astrologer.signature_url'))->not->toBeEmpty();
    expect($response->json('astrologer.education_documents.0.url'))->not->toBeEmpty();
});

test('authenticated astrologer can update their profile via api', function () {
    $user = User::create([
        'user_code' => 'U001',
        'first_name' => 'Old',
        'last_name' => 'Name',
        'email' => 'old@example.com',
        'mobile_no' => '9876543210',
        'password' => bcrypt('password'),
    ]);

    $astrologer = Astrologer::create([
        'user_id' => $user->id,
        'name' => 'Old Name',
        'display_name' => 'Old Profile',
        'slug' => 'old-profile',
        'duration' => 15,
        'rate' => 10,
        'experience' => 1,
        'kyc_status' => 'pending',
        'online_status' => 'offline',
        'education' => [],
    ]);

    $oldLanguage = Language::create(['name' => 'Hindi', 'code' => 'hi', 'is_active' => true, 'sort_order' => 1]);
    $newLanguage = Language::create(['name' => 'English', 'code' => 'en', 'is_active' => true, 'sort_order' => 2]);
    $oldSkill = Skill::create(['name' => 'Palmistry', 'slug' => 'palmistry', 'status' => true]);
    $newSkill = Skill::create(['name' => 'Numerology', 'slug' => 'numerology', 'status' => true]);

    $astrologer->languages()->attach($oldLanguage->id);
    $astrologer->skills()->attach($oldSkill->id);
    $astrologer->availabilities()->create([
        'day' => 'Monday',
        'from_time' => '09:00',
        'to_time' => '11:00',
    ]);

    Sanctum::actingAs($user);

    $response = patchJson('/api/v1/astrologer/profile', [
        'first_name' => 'New',
        'last_name' => 'Astrologer',
        'email' => 'new@example.com',
        'mobile_no' => '9123456789',
        'display_name' => 'Cosmic Guide',
        'short_intro' => 'Helping with practical astrology.',
        'details_bio' => 'Detailed bio for API update test.',
        'experience' => 7,
        'rate' => 25,
        'duration' => 30,
        'languages' => [$newLanguage->id],
        'skills' => [$newSkill->id],
        'education' => [
            [
                'degree' => 'MBA',
                'institution' => 'Astro University',
                'year' => 2020,
            ],
        ],
        'availabilities' => [
            [
                'day' => 'Tuesday',
                'slots' => [
                    ['from' => '10:00', 'to' => '12:00'],
                    ['from' => '14:00', 'to' => '16:00'],
                ],
            ],
        ],
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'Astrologer profile updated successfully.')
        ->assertJsonPath('astrologer.display_name', 'Cosmic Guide')
        ->assertJsonPath('astrologer.user.first_name', 'New')
        ->assertJsonPath('astrologer.user.email', 'new@example.com');

    expect($user->fresh())
        ->first_name->toBe('New')
        ->last_name->toBe('Astrologer')
        ->email->toBe('new@example.com')
        ->mobile_no->toBe('9123456789');

    expect($astrologer->fresh())
        ->display_name->toBe('Cosmic Guide')
        ->name->toBe('New Astrologer')
        ->experience->toBe(7)
        ->duration->toBe(30);

    expect($astrologer->fresh()->languages()->pluck('languages.id')->all())->toBe([$newLanguage->id]);
    expect($astrologer->fresh()->skills()->pluck('skills.id')->all())->toBe([$newSkill->id]);
    expect($astrologer->fresh()->availabilities()->count())->toBe(2);
});

test('non astrologer user cannot update astrologer profile via api', function () {
    $user = User::create([
        'user_code' => 'U002',
        'first_name' => 'Regular',
        'last_name' => 'User',
        'email' => 'regular@example.com',
        'mobile_no' => '9988776655',
        'password' => bcrypt('password'),
    ]);

    Sanctum::actingAs($user);

    $response = patchJson('/api/v1/astrologer/profile', [
        'display_name' => 'Should Fail',
    ]);

    $response
        ->assertNotFound()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Astrologer profile not found for the authenticated user.');
});

test('non astrologer user cannot fetch astrologer profile via api', function () {
    $user = User::create([
        'user_code' => 'U003',
        'first_name' => 'No',
        'last_name' => 'Profile',
        'email' => 'noprofile@example.com',
        'mobile_no' => '9111111111',
        'password' => bcrypt('password'),
    ]);

    Sanctum::actingAs($user);

    $response = getJson('/api/v1/astrologer/profile');

    $response
        ->assertNotFound()
        ->assertJsonPath('success', false)
        ->assertJsonPath('message', 'Astrologer profile not found for the authenticated user.');
});
