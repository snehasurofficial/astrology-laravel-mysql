<?php

namespace App\Livewire\CourseManagement;

use App\Models\Course;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditCourse extends Component
{
    use WithFileUploads;

    public Course $course;

    public $title;
    public $summary;
    public $price;
    public $status;

    // UI state for tabbed layout
    public $activeTab = 'details';

    // cover upload
    public $cover;

    protected $listeners = ['openPublishModal' => 'openPublishModal', 'openPreviewModal' => 'openPreviewModal'];

    public function openPublishModal($courseId)
    {
        // no-op placeholder; front-end will open bootstrap modal via Livewire event
        $this->dispatch('open-publish-modal');
    }

    public function openPreviewModal($courseId)
    {
        $this->dispatch('open-preview-modal');
    }

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'status' => 'required|in:draft,published',
        ];
    }

    public function mount(Course $course)
    {
        $this->course = $course;
        $this->title = $course->title;
        $this->summary = $course->summary;
        $this->price = $course->price;
        $this->status = $course->status;
    }

    public function setTab(string $tab)
    {
        $this->activeTab = $tab;
    }

    public function updatedCover()
    {
        $this->validate([
            'cover' => 'image|max:5120', // 5MB
        ]);

        $path = $this->cover->store('covers', 'public');
        $this->course->update(['cover_path' => $path]);

        session()->flash('success', 'Cover image uploaded.');
    }

    public function publish()
    {
        $this->course->update(['status' => 'published']);
        session()->flash('success', 'Course published.');
        $this->dispatch('close-publish-modal');
    }

    public function save()
    {
        $this->validate();

        $this->course->update([
            'title' => $this->title,
            'summary' => $this->summary,
            'price' => $this->price,
            'status' => $this->status,
        ]);

        session()->flash('success', 'Course saved.');
    }

    public function render()
    {
        return view('livewire.course-management.edit-course');
    }
}
