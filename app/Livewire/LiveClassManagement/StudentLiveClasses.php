<?php

namespace App\Livewire\LiveClassManagement;

use App\Models\Enrollment;
use App\Models\LiveClass;
use App\Repositories\LiveClassRepository;
use App\Services\LiveClassService;
use Livewire\Component;

class StudentLiveClasses extends Component
{
    public array $joinPayload = [];

    public function enroll(int $liveClassId, LiveClassService $liveClasses): void
    {
        $liveClass = LiveClass::query()->findOrFail($liveClassId);
        $liveClasses->enroll(auth()->user(), $liveClass);

        session()->flash('success', 'Standalone live class enrollment successful.');
    }

    public function join(int $liveClassId, LiveClassService $liveClasses): void
    {
        $liveClass = LiveClass::query()->findOrFail($liveClassId);
        $this->joinPayload = $liveClasses->joinPayload($liveClass, auth()->user());
    }

    public function render(LiveClassRepository $liveClasses)
    {
        $user = auth()->user();

        $availableStandaloneClasses = LiveClass::query()
            ->with('instructor')
            ->whereNull('course_id')
            ->whereIn('status', [LiveClass::STATUS_SCHEDULED, LiveClass::STATUS_LIVE])
            ->whereDoesntHave('enrollments', function ($query) use ($user) {
                $query
                    ->forLiveClass()
                    ->where('user_id', $user->id)
                    ->where('status', Enrollment::STATUS_ACTIVE);
            })
            ->orderBy('start_time')
            ->get();

        return view('livewire.live-class-management.student-live-classes', [
            'liveClasses' => $liveClasses->upcomingForStudent($user),
            'recordedLiveClasses' => $liveClasses->recordedForStudent($user),
            'availableStandaloneClasses' => $availableStandaloneClasses,
        ]);
    }
}
