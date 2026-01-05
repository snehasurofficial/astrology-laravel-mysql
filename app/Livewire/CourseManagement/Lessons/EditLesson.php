<?php

namespace App\Livewire\CourseManagement\Lessons;

use App\Models\Lesson;


use App\Traits\WithSweetAlert;
use Livewire\Component;

class EditLesson extends Component
{
    use WithSweetAlert;

    public Lesson $lesson;

    public $title;
    public $type;
    public $content;
    public $vimeo_id;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'type' => 'required|in:vimeo,text,file',
            'vimeo_id' => 'nullable|string',
            'content' => 'nullable|string',
        ];
    }

    public function mount(Lesson $lesson)
    {
        $this->lesson = $lesson;
        $this->title = $lesson->title;
        $this->type = $lesson->type;
        $this->content = $lesson->content;
        $this->vimeo_id = $lesson->vimeo_id;
    }

    public function save()
    {
        $this->validate();

        $this->lesson->update([
            'title' => $this->title,
            'type' => $this->type,
            'content' => $this->content,
            'vimeo_id' => $this->vimeo_id,
        ]);

        $this->dispatch('lesson-updated');
        $this->dispatch(
            'close-modal',
            modalId: 'editLessonModal-' . $this->lesson->id
        );
        $this->toast('Success', 'Lesson updated. successfully!', 'success');

    }

    public function render()
    {
        return view('livewire.course-management.lessons.edit-lesson');
    }
}
