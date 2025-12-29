<?php

namespace App\Livewire\CourseManagement\Lessons;

use App\Models\Course;
use Livewire\Component;

class ListLessons extends Component
{
    public Course $course;

    public $editingLessonId = null;

    protected $listeners = ['lessonsReordered' => 'refreshList'];

    public function mount(Course $course)
    {
        $this->course = $course;
    }

    public function render()
    {
        $lessons = $this->course->lessons()->orderBy('position')->get();
        return view('livewire.course-management.lessons.list-lessons', compact('lessons'));
    }

    public function refreshList()
    {
        // Force Livewire to re-render this component
        $this->emitSelf('$refresh');
    }

    public function refresh()
    {
        // kept for backwards compatibility
    }

    public function delete($id)
    {
        $lesson = $this->course->lessons()->findOrFail($id);
        $lesson->delete();
        session()->flash('success', 'Lesson deleted.');
    }
}
