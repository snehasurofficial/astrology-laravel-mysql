<?php

namespace App\Livewire\CourseManagement\Topics;

use App\Traits\WithSweetAlert;
use App\Models\Course;
use App\Models\Topic;
use Livewire\Component;

class CreateTopic extends Component
{
    use WithSweetAlert;
    public Course $course;
    public $title = '';
    public $description = '';

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string|max:500',
    ];

    public function save()
    {
        $this->validate();
        $topic = $this->course->topics()->create([
            'title' => $this->title,
            'description' => $this->description,
            'position' => $this->course->topics()->max('position') + 1,
        ]);
        $this->dispatch('topic-added');
        $this->toast('Success', 'Topic added successfully!', 'success');
        $this->dispatch('close-modal', modalId: 'addTopicModal');

        $this->reset(['title', 'description']);
    }

    public function render()
    {
        return view('livewire.course-management.topics.create-topic');
    }
}
