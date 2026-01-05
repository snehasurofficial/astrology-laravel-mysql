<?php

namespace App\Livewire\CourseManagement;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Topic;
use App\Traits\WithSweetAlert;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithFileUploads;


class EditCourse extends Component
{
    public $activeTab = 'form';
    use WithFileUploads, WithSweetAlert;

    public $topicToDelete = null;

    // public function confirmDeleteTopic($topicId)
    // {
    //     $this->topicToDelete = $topicId;
    //     $this->dispatch('topic-delete-confirm', ['topicId' => $topicId]);
    // }



    #[On('deleteTopicConfirmed')]
    public function deleteTopicConfirmed(int $id)
    {
        $topic = Topic::find($id);

        if (! $topic) {
            return $this->toast('Error', 'Topic not found.', 'error');
        }

        if ($topic->lessons()->count() > 0) {
            return $this->toast(
                'Cannot Delete',
                'This topic contains lessons. Please delete lessons first.',
                'error'
            );
        }
        $topic->delete();
        $this->toast('Deleted!', 'Topic deleted successfully.', 'success');
        $this->dispatch('topic-updated');
    }

    public Course $course;

    public $title;
    public $summary;
    public $price;
    public $status;
    public $course_category_id;
    public $categories = [];
    public $max_students;
    public $difficulty_level;
    public $enrollment_expiration;
    public $is_public;
    public $enable_qa;
    public $total_duration;

    public $difficultyLevels = [
        'beginner' => 'Beginner',
        'intermediate' => 'Intermediate',
        'advanced' => 'Advanced',
    ];

    public $lessonToDelete = null;

    // public function confirmDeleteLesson($lessonId)
    // {
    //     $this->lessonToDelete = $lessonId;
    //     $this->dispatch('lesson-delete-confirm', ['lessonId' => $lessonId]);
    // }

    #[On('deleteLessonConfirmed')]
    public function deleteLessonConfirmed(int $id)
    {
        $lesson = Lesson::find($id);

        if (! $lesson) {
            return $this->toast('Error', 'Lesson not found.', 'error');
        }

        $lesson->delete();

        $this->toast('Deleted!', 'Lesson deleted successfully.', 'success');

        // refresh UI
        $this->dispatch('lesson-updated');
    }



    // cover upload
    public $cover;

    protected $listeners = [
        'openPublishModal' => 'openPublishModal',
        'openPreviewModal' => 'openPreviewModal',
        'topic-added' => '$refresh',
        'topic-updated' => '$refresh',
        'lesson-added' => '$refresh',
        'lesson-updated' => '$refresh',
        'lessons-reordered' => '$refresh',
        'lesson-delete-confirmed' => '$refresh',
        'deleteTopicConfirmed',
    ];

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
        $this->max_students = $course->max_students;
        $this->difficulty_level = $course->difficulty_level;
        $this->enrollment_expiration = $course->enrollment_expiration;
        $this->is_public = $course->is_public;
        $this->enable_qa = $course->enable_qa;
        $this->total_duration = $course->total_duration;
        $this->categories = \App\Models\CourseCategory::all();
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
            'max_students' => $this->max_students,
            'difficulty_level' => $this->difficulty_level,
            'enrollment_expiration' => $this->enrollment_expiration,
            'is_public' => $this->is_public,
            'enable_qa' => $this->enable_qa,
            'total_duration' => $this->total_duration,
        ]);

        $this->toast('Success', 'Course saved.', 'success');
    }

    public function render()
    {
        return view('livewire.course-management.edit-course', [
            'categories' => $this->categories,
            'difficultyLevels' => $this->difficultyLevels,
        ]);
    }
}
