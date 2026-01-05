<?php

namespace App\Livewire\CourseManagement\Topics;

use App\Models\Topic;
use App\Models\Course;
use App\Traits\WithSweetAlert;
use Livewire\Component;

class EditTopic extends Component
{
    use WithSweetAlert;
    public Course $course;
    public Topic $topic;
    public $title;
    public $description;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ];
    }

    public function mount(Course $course, Topic $topic)
    {
        $this->course = $course;
        $this->topic = $topic;
        $this->title = $topic->title;
        $this->description = $topic->description;
    }

    public function save()
    {
        $this->validate();
        $this->topic->update([
            'title' => $this->title,
            'description' => $this->description,
        ]);
        $this->dispatch('topic-updated');
        $this->dispatch(
            'close-modal',
            modalId: 'editTopicModal-' . $this->topic->id
        );
        $this->toast('Success', 'Topic updated successfully!', 'success');
    }

    public function render()
    {
        return view('livewire.course-management.topics.edit-topic');
    }
}
