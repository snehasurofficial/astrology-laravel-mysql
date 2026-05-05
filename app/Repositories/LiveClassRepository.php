<?php

namespace App\Repositories;

use App\Models\Enrollment;
use App\Models\LiveClass;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class LiveClassRepository
{
    public function paginateForInstructor(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return LiveClass::query()
            ->with(['course', 'instructor'])
            ->ownedBy($user)
            ->orderBy('start_time')
            ->paginate($perPage);
    }

    public function paginateAll(int $perPage = 15): LengthAwarePaginator
    {
        return LiveClass::query()
            ->with(['course', 'instructor'])
            ->orderBy('start_time')
            ->paginate($perPage);
    }

    public function upcomingForStudent(User $user): Collection
    {
        $courseIds = Enrollment::query()
            ->active()
            ->forCourse()
            ->where('user_id', $user->id)
            ->pluck('course_id');

        $standaloneIds = Enrollment::query()
            ->active()
            ->forLiveClass()
            ->where('user_id', $user->id)
            ->pluck('live_class_id');

        return LiveClass::query()
            ->with(['course', 'instructor'])
            ->upcoming()
            ->where(function ($query) use ($courseIds, $standaloneIds) {
                $query->whereIn('course_id', $courseIds)
                    ->orWhereIn('id', $standaloneIds);
            })
            ->orderBy('start_time')
            ->get();
    }

    public function recordedForStudent(User $user): Collection
    {
        $courseIds = Enrollment::query()
            ->active()
            ->forCourse()
            ->where('user_id', $user->id)
            ->pluck('course_id');

        $standaloneIds = Enrollment::query()
            ->active()
            ->forLiveClass()
            ->where('user_id', $user->id)
            ->pluck('live_class_id');

        return LiveClass::query()
            ->with(['course', 'instructor'])
            ->where('status', LiveClass::STATUS_COMPLETED)
            ->where('is_recorded', true)
            ->whereNotNull('recording_url')
            ->where(function ($query) use ($courseIds, $standaloneIds) {
                $query->whereIn('course_id', $courseIds)
                    ->orWhereIn('id', $standaloneIds);
            })
            ->latest('end_time')
            ->get();
    }

    public function userCanJoin(User $user, LiveClass $liveClass): bool
    {
        if ($user->hasRole(['Admin', 'admin', 'Super Admin']) || $liveClass->instructor_id === $user->id) {
            return true;
        }

        if ($liveClass->course_id) {
            return Enrollment::query()
                ->active()
                ->forCourse()
                ->where('user_id', $user->id)
                ->where('course_id', $liveClass->course_id)
                ->exists();
        }

        return Enrollment::query()
            ->active()
            ->forLiveClass()
            ->where('live_class_id', $liveClass->id)
            ->where('user_id', $user->id)
            ->exists();
    }

    public function enrollStudent(User $user, LiveClass $liveClass): Enrollment
    {
        return Enrollment::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'course_id' => null,
                'live_class_id' => $liveClass->id,
            ],
            [
                'status' => Enrollment::STATUS_ACTIVE,
                'purchased_at' => now(),
            ]
        );
    }
}