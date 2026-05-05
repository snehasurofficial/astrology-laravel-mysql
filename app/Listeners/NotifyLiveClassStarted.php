<?php

namespace App\Listeners;

use App\Events\LiveClassStarted;
use App\Models\Enrollment;
use App\Models\User;
use App\Services\NotificationService;

class NotifyLiveClassStarted
{
    public function __construct(protected NotificationService $notifications)
    {
    }

    public function handle(LiveClassStarted $event): void
    {
        $liveClass = $event->liveClass->loadMissing(['course', 'instructor']);

        $users = User::query()
            ->when($liveClass->course_id, function ($query) use ($liveClass) {
                $query->whereHas('enrollments', function ($enrollmentQuery) use ($liveClass) {
                    $enrollmentQuery->active()->forCourse()->where('course_id', $liveClass->course_id);
                });
            }, function ($query) use ($liveClass) {
                $query->whereHas('liveClassEnrollments', function ($enrollmentQuery) use ($liveClass) {
                    $enrollmentQuery
                        ->forLiveClass()
                        ->where('live_class_id', $liveClass->id)
                        ->where('status', Enrollment::STATUS_ACTIVE);
                });
            })
            ->get(['id']);

        foreach ($users as $user) {
            $this->notifications->send(
                userId: $user->id,
                title: 'Live class is now live',
                message: sprintf('%s has started and is ready to join.', $liveClass->title),
                type: 'live_class',
                relatedId: $liveClass->id,
                relatedType: \App\Models\LiveClass::class
            );
        }
    }
}
