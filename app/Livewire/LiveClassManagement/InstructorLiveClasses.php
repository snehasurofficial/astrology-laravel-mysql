<?php

namespace App\Livewire\LiveClassManagement;

use App\Models\Course;
use App\Models\LiveClass;
use App\Services\LiveClassService;
use App\Services\VideoSdkService;
use Throwable;
use Livewire\Component;

class InstructorLiveClasses extends Component
{
    public ?int $liveClassId = null;
    public string $title = '';
    public string $description = '';
    public ?int $course_id = null;
    public string $start_time = '';
    public string $end_time = '';
    public bool $is_recorded = false;
    public string $recording_url = '';
    public array $joinPayload = [];
    public array $videoSdkPreflight = [];

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'course_id' => ['nullable', 'exists:courses,id'],
            'start_time' => ['required', 'date'],
            'end_time' => ['required', 'date', 'after:start_time'],
            'is_recorded' => ['boolean'],
            'recording_url' => ['nullable', 'url', 'max:2048'],
        ];
    }

    public function mount(VideoSdkService $videoSdk): void
    {
        $this->start_time = now()->addHour()->format('Y-m-d\TH:i');
        $this->end_time = now()->addHours(2)->format('Y-m-d\TH:i');
        $this->videoSdkPreflight = $videoSdk->preflightStatus();
    }

    public function edit(int $liveClassId): void
    {
        $liveClass = LiveClass::query()->findOrFail($liveClassId);

        $this->liveClassId = $liveClass->id;
        $this->title = $liveClass->title;
        $this->description = (string) $liveClass->description;
        $this->course_id = $liveClass->course_id;
        $this->start_time = $liveClass->start_time->format('Y-m-d\TH:i');
        $this->end_time = $liveClass->end_time->format('Y-m-d\TH:i');
        $this->is_recorded = (bool) $liveClass->is_recorded;
        $this->recording_url = (string) $liveClass->recording_url;
    }

    public function save(LiveClassService $liveClasses): void
    {
        $validated = $this->validate();

        try {
            if ($this->liveClassId) {
                $liveClass = LiveClass::query()->findOrFail($this->liveClassId);
                $liveClasses->update($liveClass, $validated, auth()->user());
                session()->flash('success', 'Live class updated successfully.');
            } else {
                $liveClasses->create($validated, auth()->user());
                session()->flash('success', 'Live class created successfully.');
            }

            $this->resetForm();
        } catch (Throwable $exception) {
            report($exception);
            session()->flash('error', $exception->getMessage() ?: 'Unable to save the live class right now.');
        }
    }

    public function startClass(int $liveClassId, LiveClassService $liveClasses): void
    {
        try {
            $liveClass = LiveClass::query()->findOrFail($liveClassId);
            $liveClass = $liveClasses->start($liveClass, auth()->user());

            session()->flash('success', 'Live class started successfully.');

            $this->redirectRoute('live-classes.room', ['liveClass' => $liveClass->id], navigate: true);
        } catch (Throwable $exception) {
            report($exception);
            session()->flash('error', $exception->getMessage() ?: 'Unable to start the live class right now.');
        }
    }

    public function deleteClass(int $liveClassId, LiveClassService $liveClasses): void
    {
        try {
            $liveClass = LiveClass::query()->findOrFail($liveClassId);
            $liveClasses->delete($liveClass, auth()->user());

            if ($this->liveClassId === $liveClassId) {
                $this->resetForm();
            }

            session()->flash('success', 'Live class deleted successfully.');
        } catch (Throwable $exception) {
            report($exception);
            session()->flash('error', $exception->getMessage() ?: 'Unable to delete the live class right now.');
        }
    }

    public function syncRecording(int $liveClassId, LiveClassService $liveClasses): void
    {
        try {
            $liveClass = LiveClass::query()->findOrFail($liveClassId);
            $liveClass = $liveClasses->syncRecordingLink($liveClass, auth()->user());

            if ($this->liveClassId === $liveClass->id) {
                $this->recording_url = (string) $liveClass->recording_url;
            }

            session()->flash('success', 'Recording URL synced successfully.');
        } catch (Throwable $exception) {
            report($exception);
            session()->flash('error', $exception->getMessage() ?: 'Unable to sync recording URL right now.');
        }
    }

    public function resetForm(): void
    {
        $this->reset(['liveClassId', 'title', 'description', 'course_id', 'is_recorded', 'recording_url', 'joinPayload']);
        $this->start_time = now()->addHour()->format('Y-m-d\TH:i');
        $this->end_time = now()->addHours(2)->format('Y-m-d\TH:i');
    }

    public function render()
    {
        $user = auth()->user();

        $courses = Course::query()
            ->when(! $user->hasRole(['Admin', 'admin', 'Super Admin']), function ($query) use ($user) {
                $query->whereHas('instructors', fn ($instructorQuery) => $instructorQuery->where('users.id', $user->id));
            })
            ->orderBy('title')
            ->get();

        $liveClasses = LiveClass::query()
            ->with(['course'])
            ->ownedBy($user)
            ->latest('start_time')
            ->get();

        return view('livewire.live-class-management.instructor-live-classes', [
            'courses' => $courses,
            'liveClasses' => $liveClasses,
        ]);
    }
}
