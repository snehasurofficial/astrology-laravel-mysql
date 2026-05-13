<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LiveClass;
use App\Models\User;
use App\Repositories\LiveClassRepository;
use App\Services\LiveClassService;
use App\Services\VideoSdkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;
use function Pest\Laravel\getJson;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use InvalidArgumentException;

uses(RefreshDatabase::class);

beforeEach(function () {
    app(PermissionRegistrar::class)->forgetCachedPermissions();
});

it('stores standalone live class enrollment in the enrollments table', function () {
    $student = createUserForLiveClassTest();
    $instructor = createUserForLiveClassTest();

    $liveClass = LiveClass::query()->create([
        'title' => 'Standalone session',
        'description' => 'Standalone class',
        'course_id' => null,
        'instructor_id' => $instructor->id,
        'meeting_id' => 'meeting-standalone',
        'start_time' => now()->addHour(),
        'end_time' => now()->addHours(2),
        'status' => LiveClass::STATUS_SCHEDULED,
        'is_recorded' => false,
    ]);

    $service = app(LiveClassService::class);
    $service->enroll($student, $liveClass);

    expect(Enrollment::query()->count())->toBe(1);

    $enrollment = Enrollment::query()->first();

    expect($enrollment->user_id)->toBe($student->id)
        ->and($enrollment->course_id)->toBeNull()
        ->and($enrollment->live_class_id)->toBe($liveClass->id)
        ->and($enrollment->status)->toBe(Enrollment::STATUS_ACTIVE)
        ->and($enrollment->purchased_at)->not->toBeNull();
});

it('allows joining a standalone live class from the unified enrollments table', function () {
    $student = createUserForLiveClassTest();
    $instructor = createUserForLiveClassTest();

    app()->instance(VideoSdkService::class, new class extends VideoSdkService {
        public function __construct()
        {
        }

        public function createMeeting(): string
        {
            return 'meeting-test';
        }

        public function generateToken(string $meetingId, int|string $userId, string $role = 'participant'): string
        {
            return 'token-test';
        }

        public function endMeeting(string $meetingId): void
        {
        }
    });

    $liveClass = LiveClass::query()->create([
        'title' => 'Joinable session',
        'description' => 'Standalone class',
        'course_id' => null,
        'instructor_id' => $instructor->id,
        'meeting_id' => 'meeting-joinable',
        'start_time' => now()->subMinutes(10),
        'end_time' => now()->addMinutes(50),
        'status' => LiveClass::STATUS_LIVE,
        'is_recorded' => false,
    ]);

    Enrollment::query()->create([
        'user_id' => $student->id,
        'course_id' => null,
        'live_class_id' => $liveClass->id,
        'status' => Enrollment::STATUS_ACTIVE,
        'purchased_at' => now(),
    ]);

    $service = app(LiveClassService::class);
    $payload = $service->joinPayload($liveClass, $student);

    expect($payload['meeting_id'])->toBe('meeting-joinable')
        ->and($payload['token'])->toBe('token-test')
        ->and($payload['role'])->toBe('participant');

    expect(app(LiveClassRepository::class)->userCanJoin($student, $liveClass))->toBeTrue();
});

it('returns participant join credentials from the participants join api', function () {
    $student = createUserForLiveClassTest();
    $instructor = createUserForLiveClassTest();

    Role::findOrCreate('Student', 'web');
    $student->assignRole('Student');

    app()->instance(VideoSdkService::class, new class extends VideoSdkService {
        public function __construct()
        {
        }

        public function createMeeting(): string
        {
            return 'meeting-test';
        }

        public function generateToken(string $meetingId, int|string $userId, string $role = 'participant'): string
        {
            return 'token-test';
        }

        public function endMeeting(string $meetingId): void
        {
        }
    });

    $liveClass = LiveClass::query()->create([
        'title' => 'Participant join session',
        'description' => 'Standalone class',
        'course_id' => null,
        'instructor_id' => $instructor->id,
        'meeting_id' => 'meeting-participant-join',
        'start_time' => now()->subMinutes(10),
        'end_time' => now()->addMinutes(50),
        'status' => LiveClass::STATUS_LIVE,
        'is_recorded' => false,
    ]);

    Enrollment::query()->create([
        'user_id' => $student->id,
        'course_id' => null,
        'live_class_id' => $liveClass->id,
        'status' => Enrollment::STATUS_ACTIVE,
        'purchased_at' => now(),
    ]);

    Sanctum::actingAs($student);

    $response = getJson("/api/v1/live-classes/{$liveClass->id}/participants/join");

    $response
        ->assertOk()
        ->assertJson([
            'success' => true,
            'message' => 'Join credentials generated successfully.',
            'data' => [
                'meeting_id' => 'meeting-participant-join',
                'token' => 'token-test',
                'role' => 'participant',
            ],
        ]);
});

it('allows enrolled students to access recorded playback from the unified enrollments table', function () {
    $student = createUserForLiveClassTest();
    $instructor = createUserForLiveClassTest();

    $liveClass = LiveClass::query()->create([
        'title' => 'Recorded session',
        'description' => 'Standalone recorded class',
        'course_id' => null,
        'instructor_id' => $instructor->id,
        'meeting_id' => 'meeting-recorded',
        'start_time' => now()->subHours(2),
        'end_time' => now()->subHour(),
        'status' => LiveClass::STATUS_COMPLETED,
        'is_recorded' => true,
        'recording_url' => 'https://videos.example.test/recordings/session-1',
    ]);

    Enrollment::query()->create([
        'user_id' => $student->id,
        'course_id' => null,
        'live_class_id' => $liveClass->id,
        'status' => Enrollment::STATUS_ACTIVE,
        'purchased_at' => now(),
    ]);

    $payload = app(LiveClassService::class)->recordingPayload($liveClass, $student);

    expect($payload['recording_url'])->toBe('https://videos.example.test/recordings/session-1');
    expect(app(LiveClassService::class)->recordedForStudent($student))->toHaveCount(1);
});

it('rejects recorded playback when the student is not enrolled', function () {
    $student = createUserForLiveClassTest();
    $instructor = createUserForLiveClassTest();

    $liveClass = LiveClass::query()->create([
        'title' => 'Protected recording',
        'description' => 'Standalone recorded class',
        'course_id' => null,
        'instructor_id' => $instructor->id,
        'meeting_id' => 'meeting-protected-recorded',
        'start_time' => now()->subHours(2),
        'end_time' => now()->subHour(),
        'status' => LiveClass::STATUS_COMPLETED,
        'is_recorded' => true,
        'recording_url' => 'https://videos.example.test/recordings/session-2',
    ]);

    expect(fn () => app(LiveClassService::class)->recordingPayload($liveClass, $student))
        ->toThrow(InvalidArgumentException::class, 'You are not enrolled for this live class.');
});

it('syncs the recording url from videosdk when a recorded live class is completed', function () {
    $instructor = createUserForLiveClassTest();

    app()->instance(VideoSdkService::class, new class extends VideoSdkService {
        public function __construct()
        {
        }

        public function createMeeting(): string
        {
            return 'meeting-auto-sync';
        }

        public function generateToken(string $meetingId, int|string $userId, string $role = 'participant'): string
        {
            return 'token-test';
        }

        public function endMeeting(string $meetingId): void
        {
        }

        public function recordingUrlForMeeting(string $meetingId): ?string
        {
            return 'https://videos.example.test/recordings/auto-sync';
        }
    });

    $liveClass = LiveClass::query()->create([
        'title' => 'Auto sync recording',
        'description' => 'Recorded class',
        'course_id' => null,
        'instructor_id' => $instructor->id,
        'meeting_id' => 'meeting-auto-sync',
        'start_time' => now()->subHours(2),
        'end_time' => now()->subHour(),
        'status' => LiveClass::STATUS_LIVE,
        'is_recorded' => true,
    ]);

    $completed = app(LiveClassService::class)->complete($liveClass, $instructor);

    expect($completed->status)->toBe(LiveClass::STATUS_COMPLETED)
        ->and($completed->recording_url)->toBe('https://videos.example.test/recordings/auto-sync');
});

it('can sync a recording url later for a completed recorded live class', function () {
    $instructor = createUserForLiveClassTest();

    app()->instance(VideoSdkService::class, new class extends VideoSdkService {
        public function __construct()
        {
        }

        public function createMeeting(): string
        {
            return 'meeting-manual-sync';
        }

        public function generateToken(string $meetingId, int|string $userId, string $role = 'participant'): string
        {
            return 'token-test';
        }

        public function endMeeting(string $meetingId): void
        {
        }

        public function recordingUrlForMeeting(string $meetingId): ?string
        {
            return 'https://videos.example.test/recordings/manual-sync';
        }
    });

    $liveClass = LiveClass::query()->create([
        'title' => 'Manual sync recording',
        'description' => 'Recorded class',
        'course_id' => null,
        'instructor_id' => $instructor->id,
        'meeting_id' => 'meeting-manual-sync',
        'start_time' => now()->subHours(2),
        'end_time' => now()->subHour(),
        'status' => LiveClass::STATUS_COMPLETED,
        'is_recorded' => true,
    ]);

    $synced = app(LiveClassService::class)->syncRecordingLink($liveClass, $instructor);

    expect($synced->recording_url)->toBe('https://videos.example.test/recordings/manual-sync');
});

function createUserForLiveClassTest(): User
{
    return User::query()->create([
        'user_code' => (string) Str::uuid(),
        'first_name' => 'Test',
        'last_name' => 'User',
        'user_name' => 'user_' . Str::lower(Str::random(10)),
        'status' => 'Y',
        'mobile_no' => '9999999999',
        'email' => Str::lower(Str::random(10)) . '@example.com',
        'password' => bcrypt('password'),
    ]);
}
