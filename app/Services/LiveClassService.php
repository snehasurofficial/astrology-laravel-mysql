<?php

namespace App\Services;

use App\Events\LiveClassStarted;
use App\Models\Course;
use App\Models\LiveClass;
use App\Models\User;
use App\Repositories\LiveClassRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LiveClassService
{
    public function __construct(
        protected LiveClassRepository $liveClasses,
        protected VideoSdkService $videoSdk,
    ) {
    }

    public function paginateForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $user->hasRole(['Admin', 'admin', 'Super Admin'])
            ? $this->liveClasses->paginateAll($perPage)
            : $this->liveClasses->paginateForInstructor($user, $perPage);
    }

    public function upcomingForStudent(User $user): Collection
    {
        return $this->liveClasses->upcomingForStudent($user);
    }

    public function create(array $attributes, User $actor): LiveClass
    {
        return DB::transaction(function () use ($attributes, $actor) {
            $courseId = Arr::get($attributes, 'course_id');

            if ($courseId !== null) {
                $this->assertInstructorCanManageCourse($actor, (int) $courseId);
            }

            $meetingId = $this->videoSdk->createMeeting();

            return LiveClass::query()->create([
                'title' => Arr::get($attributes, 'title'),
                'description' => Arr::get($attributes, 'description'),
                'course_id' => $courseId,
                'instructor_id' => (int) Arr::get($attributes, 'instructor_id', $actor->id),
                'meeting_id' => $meetingId,
                'start_time' => Arr::get($attributes, 'start_time'),
                'end_time' => Arr::get($attributes, 'end_time'),
                'status' => LiveClass::STATUS_SCHEDULED,
                'is_recorded' => (bool) Arr::get($attributes, 'is_recorded', false),
            ]);
        });
    }

    public function update(LiveClass $liveClass, array $attributes, User $actor): LiveClass
    {
        $this->assertActorCanManage($actor, $liveClass);

        $courseId = Arr::get($attributes, 'course_id', $liveClass->course_id);
        if ($courseId !== null) {
            $this->assertInstructorCanManageCourse($actor, (int) $courseId);
        }

        $liveClass->update([
            'title' => Arr::get($attributes, 'title', $liveClass->title),
            'description' => Arr::get($attributes, 'description', $liveClass->description),
            'course_id' => $courseId,
            'start_time' => Arr::get($attributes, 'start_time', $liveClass->start_time),
            'end_time' => Arr::get($attributes, 'end_time', $liveClass->end_time),
            'is_recorded' => (bool) Arr::get($attributes, 'is_recorded', $liveClass->is_recorded),
        ]);

        return $liveClass->fresh(['course', 'instructor']);
    }

    public function delete(LiveClass $liveClass, User $actor): void
    {
        $this->assertActorCanManage($actor, $liveClass);

        $liveClass->delete();
    }

    public function start(LiveClass $liveClass, User $actor): LiveClass
    {
        $this->assertActorCanManage($actor, $liveClass);

        $liveClass->forceFill(['status' => LiveClass::STATUS_LIVE])->save();

        LiveClassStarted::dispatch($liveClass);

        return $liveClass->fresh(['course', 'instructor']);
    }

    public function complete(LiveClass $liveClass, User $actor): LiveClass
    {
        $this->assertActorCanManage($actor, $liveClass);

        $this->videoSdk->endMeeting($liveClass->meeting_id);

        $liveClass->forceFill(['status' => LiveClass::STATUS_COMPLETED])->save();

        return $liveClass->fresh(['course', 'instructor']);
    }

    public function joinPayload(LiveClass $liveClass, User $user): array
    {
        if (! $this->liveClasses->userCanJoin($user, $liveClass)) {
            throw new InvalidArgumentException('You are not enrolled for this live class.');
        }

        $role = $liveClass->instructor_id === $user->id || $user->hasRole(['Admin', 'admin', 'Super Admin'])
            ? 'host'
            : 'participant';

        if (! $liveClass->can_join_now && ! ($role === 'host' && $liveClass->status === LiveClass::STATUS_LIVE)) {
            throw new InvalidArgumentException('This live class can only be joined during its scheduled time window.');
        }

        return [
            'meeting_id' => $liveClass->meeting_id,
            'token' => $this->videoSdk->generateToken($liveClass->meeting_id, $user->id, $role),
            'user_name' => $user->full_name ?: $user->user_name ?: $user->email,
            'role' => $role,
            'live_class' => $liveClass->loadMissing(['course', 'instructor']),
        ];
    }

    public function enroll(User $user, LiveClass $liveClass): void
    {
        if ($liveClass->course_id !== null) {
            throw new InvalidArgumentException('Course-wise live classes inherit course enrollment.');
        }

        $this->liveClasses->enrollStudent($user, $liveClass);
    }

    public function syncStatuses(): int
    {
        $now = now();

        $dueToStart = LiveClass::query()
            ->where('status', LiveClass::STATUS_SCHEDULED)
            ->where('start_time', '<=', $now)
            ->where('end_time', '>', $now)
            ->get();

        foreach ($dueToStart as $liveClass) {
            $liveClass->forceFill(['status' => LiveClass::STATUS_LIVE])->save();
            LiveClassStarted::dispatch($liveClass);
        }

        $liveToCompleted = LiveClass::query()
            ->whereIn('status', [LiveClass::STATUS_SCHEDULED, LiveClass::STATUS_LIVE])
            ->where('end_time', '<=', $now)
            ->update(['status' => LiveClass::STATUS_COMPLETED]);

        return $dueToStart->count() + $liveToCompleted;
    }

    protected function assertActorCanManage(User $actor, LiveClass $liveClass): void
    {
        if ($actor->hasRole(['Admin', 'admin', 'Super Admin'])) {
            return;
        }

        if ($liveClass->instructor_id !== $actor->id) {
            throw new InvalidArgumentException('You are not allowed to manage this live class.');
        }
    }

    protected function assertInstructorCanManageCourse(User $actor, int $courseId): void
    {
        if ($actor->hasRole(['Admin', 'admin', 'Super Admin'])) {
            return;
        }

        $ownsCourse = Course::query()
            ->whereKey($courseId)
            ->whereHas('instructors', fn ($query) => $query->where('users.id', $actor->id))
            ->exists();

        if (! $ownsCourse) {
            throw new InvalidArgumentException('You can only schedule live classes for your own courses.');
        }
    }
}
