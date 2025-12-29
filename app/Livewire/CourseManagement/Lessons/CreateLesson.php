<?php

namespace App\Livewire\CourseManagement\Lessons;

use App\Models\Course;
use App\Models\Lesson;
use Livewire\Component;

class CreateLesson extends Component
{
    public Course $course;

    public $title = '';
    public $type = 'vimeo';
    public $content = '';
    public $vimeo_id = '';

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'type' => 'required|in:vimeo,text,file',
            'vimeo_id' => 'nullable|string',
            'content' => 'nullable|string',
        ];
    }

    public function mount(Course $course)
    {
        $this->course = $course;
    }

    protected $listeners = ['vimeoUploaded' => 'handleVimeoUploaded'];

    public function save()
    {
        $this->validate();

        $position = $this->course->lessons()->max('position') ?? 0;

        Lesson::create([
            'course_id' => $this->course->id,
            'title' => $this->title,
            'type' => $this->type,
            'content' => $this->content,
            'vimeo_id' => $this->vimeo_id,
            'position' => $position + 1,
        ]);

        $this->reset(['title', 'type', 'content', 'vimeo_id']);

        session()->flash('success', 'Lesson added.');

        // Notify client to trigger refresh and show toast (browser will re-emit to Livewire)
        $this->dispatch('lessons-reordered');
        $this->dispatch('lesson-added', ['message' => 'Lesson added.']);
    }

    public function handleVimeoUploaded($vimeoId)
    {
        $this->vimeo_id = $vimeoId;
        session()->flash('success', 'Vimeo video available (ID: ' . $vimeoId . '). You can now save the lesson.');
    }

    public function render()
    {
        return view('livewire.course-management.lessons.create-lesson');
    }
}
