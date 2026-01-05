<?php

namespace App\Livewire\CourseManagement\Lessons;

use App\Models\Course;
use Livewire\Component;
use Livewire\Attributes\On;

class ListLessons extends Component
{
    public Course $course;
    public $editingLessonId = null;
    public $lessons = [];

    // Handle Livewire Sortable order update
    public function updateLessonOrder($order)
    {
        foreach ($order as $index => $item) {
            $lesson = $this->course->lessons()->find($item['value']);
            if ($lesson) {
                $lesson->position = $index + 1;
                $lesson->save();
            }
        }
        $this->refreshList();
    }

    #[On('lessons-reordered')]
    #[On('lesson-added')]
    #[On('topic-added')]
    public function refreshList()
    {
        $this->course->refresh();
        $this->syncLessons();
        $this->dispatch('lessons-updated');
    }

    public function mount(Course $course)
    {
        $this->course = $course;
        $this->syncLessons();
    }

    public function syncLessons()
    {
        $this->lessons = [];
        foreach ($this->course->lessons as $lesson) {
            $this->lessons[$lesson->id] = [
                'title' => $lesson->title,
                'type' => $lesson->type,
                'vimeo_id' => $lesson->vimeo_id,
                'content' => $lesson->content,
            ];
        }
    }

    public function render()
    {
        $topics = $this->course->topics()
            ->with(['lessons' => function($q) {
                $q->orderBy('position');
            }])
            ->orderBy('position')
            ->get();

        $untopicedLessons = $this->course->lessons()
            ->whereNull('topic_id')
            ->orderBy('position')
            ->get();

        return view('livewire.course-management.lessons.list-lessons', compact('topics', 'untopicedLessons'));
    }

    public function refresh()
    {
        $this->refreshList();
    }

    public function updateLesson($id)
    {
        try {
            $lesson = $this->course->lessons()->findOrFail($id);
            $data = $this->lessons[$id] ?? [];

            $validated = validator($data, [
                'title' => 'required|string|max:255',
                'type' => 'required|in:vimeo,text,file',
                'vimeo_id' => 'nullable|string|max:255',
                'content' => 'nullable|string',
            ])->validate();

            $lesson->update($validated);

            session()->flash('success', 'Lesson updated successfully.');

            $this->course->refresh();
            $this->syncLessons();

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update lesson: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $lesson = $this->course->lessons()->findOrFail($id);
            $lesson->delete();

            session()->flash('success', 'Lesson deleted successfully.');

            $this->course->refresh();
            $this->syncLessons();

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to delete lesson: ' . $e->getMessage());
        }
    }
}
