<?php

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

use function Pest\Laravel\assertDatabaseCount;

it('stores and retrieves enrollment meta like WordPress', function () {
    $instructor = User::create([
        'user_code' => 'I-' . now()->timestamp . '-1',
        'first_name' => 'Instructor',
        'mobile_no' => '9000000001',
        'email' => 'instructor@example.test',
        'password' => 'password',
    ]);

    $student = User::create([
        'user_code' => 'S-' . now()->timestamp . '-1',
        'first_name' => 'Student',
        'mobile_no' => '9000000002',
        'email' => 'student@example.test',
        'password' => 'password',
    ]);

    $course = new Course();
    $course->instructor_id = $instructor->id;
    $course->title = 'Test Course';
    $course->summary = 'Summary';
    $course->price = 0;
    $course->status = 'published';
    $course->slug = 'test-course';
    $course->save();

    $enrollment = Enrollment::create([
        'user_id' => $student->id,
        'course_id' => $course->id,
        'status' => 'active',
        'purchased_at' => now(),
    ]);

    $enrollment->setMeta('foo', 'bar');
    expect($enrollment->getMeta('foo'))->toBe('bar');

    $enrollment->setMeta('arr', ['a' => 1, 'b' => 2]);
    expect($enrollment->getMeta('arr'))->toBe(['a' => 1, 'b' => 2]);

    $enrollment->addMeta('multi', 'a');
    $enrollment->addMeta('multi', 'b');
    expect($enrollment->getMeta('multi', single: false))->toBe(['a', 'b']);

    assertDatabaseCount('enrollment_meta', 4);
});

it('deletes enrollment meta by key', function () {
    $instructor = User::create([
        'user_code' => 'I-' . now()->timestamp . '-2',
        'first_name' => 'Instructor',
        'mobile_no' => '9000000003',
        'email' => 'instructor2@example.test',
        'password' => 'password',
    ]);

    $student = User::create([
        'user_code' => 'S-' . now()->timestamp . '-2',
        'first_name' => 'Student',
        'mobile_no' => '9000000004',
        'email' => 'student2@example.test',
        'password' => 'password',
    ]);

    $course = new Course();
    $course->instructor_id = $instructor->id;
    $course->title = 'Test Course 2';
    $course->price = 0;
    $course->status = 'published';
    $course->slug = 'test-course-2';
    $course->save();

    $enrollment = Enrollment::create([
        'user_id' => $student->id,
        'course_id' => $course->id,
        'status' => 'active',
        'purchased_at' => now(),
    ]);

    $enrollment->setMeta('temp', 'x');
    expect($enrollment->getMeta('temp'))->toBe('x');

    $deleted = $enrollment->deleteMeta('temp');
    expect($deleted)->toBeGreaterThan(0);
    expect($enrollment->getMeta('temp'))->toBeNull();
});
