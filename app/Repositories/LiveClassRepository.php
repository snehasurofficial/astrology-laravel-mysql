<?php

namespace App\Repositories;

use App\Models\Enrollment;
use App\Models\LiveClass;
use App\Models\LiveClassEnrollment;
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
            ->where('user_id', $user->id)
            ->pluck('course_id');

        $standaloneIds = LiveClassEnrollment::query()
            ->where('user_id', $user->id)
            ->where('status', LiveClassEnrollment::STATUS_ACTIVE)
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

    public function userCanJoin(User $user, LiveClass $liveClass): bool
    {
        if ($user->hasRole(['Admin', 'admin', 'Super Admin']) || $liveClass->instructor_id === $user->id) {
            return true;
        }

        if ($liveClass->course_id) {
            return Enrollment::query()
                ->active()
                ->where('user_id', $user->id)
                ->where('course_id', $liveClass->course_id)
                ->exists();
        }

        return LiveClassEnrollment::query()
            ->where('live_class_id', $liveClass->id)
            ->where('user_id', $user->id)
            ->where('status', LiveClassEnrollment::STATUS_ACTIVE)
            ->exists();
    }

    public function enrollStudent(User $user, LiveClass $liveClass): LiveClassEnrollment
    {
        return LiveClassEnrollment::query()->updateOrCreate(
            [
                'live_class_id' => $liveClass->id,
                'user_id' => $user->id,
            ],
            [
                'status' => LiveClassEnrollment::STATUS_ACTIVE,
                'enrolled_at' => now(),
            ]
        );
    }
}