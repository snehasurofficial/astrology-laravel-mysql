<?php

namespace App\Livewire\CourseManagement;

use App\Models\Course;
use App\Traits\WithSweetAlert;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditCourse extends Component
{
    use WithFileUploads, WithSweetAlert;

    public Course $course;

    public $title;
    public $summary;
    public $price;
    public $status;
    public $course_category_id;
    public $categories = [];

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
            'course_category_id' => 'required|exists:course_categories,id',
        ];
    }

    public function mount(Course $course)
    {
        $this->course = $course;
        $this->title = $course->title;
        $this->summary = $course->summary;
        $this->price = $course->price;
        $this->status = $course->status;
        $this->course_category_id = $course->course_category_id;
        $this->categories = \App\Models\CourseCategory::all();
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

        // remove existing cover media if present
        try {
            $this->course->clearMediaCollection('covers');
        } catch (\Throwable $_) {
            // ignore
        }

        // attach new cover using Spatie Media Library
        $this->course->addMedia($this->cover->getRealPath())
            ->usingFileName($this->cover->getClientOriginalName())
            ->preservingOriginal()
            ->toMediaCollection('covers');

        $this->toast('Success', 'Cover image uploaded.', 'success');
    }

    public function publish()
    {
        $this->course->update(['status' => 'published']);
        $this->toast('Success', 'Course published.', 'success');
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
            'course_category_id' => $this->course_category_id,
        ]);

        $this->toast('Success', 'Course saved.', 'success');
    }

    public function render()
    {
        return view('livewire.course-management.edit-course', [
            'categories' => $this->categories,
        ]);
    }
}
