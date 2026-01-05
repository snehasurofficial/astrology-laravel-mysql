<?php

namespace App\Livewire\CourseManagement\Lessons;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Topic;
use App\Traits\WithSweetAlert;
use Illuminate\Validation\ValidationException;
use Throwable;
use Livewire\Component;

class CreateLesson extends Component
{
    use WithSweetAlert;
    public Course $course;
    public $topic = null; // Accepts a Topic model or null

    public $title = '';
    public $type = 'vimeo';
    public $content = '';
    public $vimeo_id = '';
    public $topic_id = null;
    public $new_topic_title = '';
    public $new_topic_description = '';

    protected function rules()
    {
        $rules = [
            'title' => 'required|string|max:255',
            'type' => 'required|in:vimeo,text,file',
            'vimeo_id' => 'nullable|string',
            'content' => 'nullable|string',
            'topic_id' => 'nullable|exists:topics,id',
            'new_topic_title' => 'nullable|string|max:255',
            'new_topic_description' => 'nullable|string',
        ];
        if ($this->type === 'vimeo') {
            $rules['vimeo_id'] = 'required|url';
        }
        return $rules;
    }

    public function mount(Course $course, $topic = null)
    {
        $this->course = $course;
        if ($topic) {
            $this->topic = $topic;
            $this->topic_id = $topic->id;
        }
    }

    // No vimeo upload events needed

    public function save()
    {
        logger()->info('CreateLesson::save invoked', ['course_id' => $this->course->id, 'title' => $this->title, 'type' => $this->type]);
        try {
            $this->validate();
        } catch (ValidationException $ve) {
            logger()->error('CreateLesson validation failed', [
                'course_id' => $this->course->id,
                'title' => $this->title,
                'type' => $this->type,
                'topic_id' => $this->topic_id,
                'new_topic_title' => $this->new_topic_title,
                'errors' => $ve->errors(),
            ]);
            $this->toast('error', 'Validation failed: ' . json_encode($ve->errors()), 'error');
            return;
        }

        $position = $this->course->lessons()->max('position') ?? 0;

        $topicId = $this->topic_id;
        // If new topic title is provided, create topic inline
        if ($this->new_topic_title) {
            try {
                $topic = Topic::create([
                    'course_id' => $this->course->id,
                    'title' => $this->new_topic_title,
                    'description' => $this->new_topic_description,
                    'position' => ($this->course->topics()->max('position') ?? 0) + 1,
                ]);
                $topicId = $topic->id;
            } catch (\Throwable $e) {
                logger()->error('Failed to create topic inline', [
                    'course_id' => $this->course->id,
                    'new_topic_title' => $this->new_topic_title,
                    'exception' => $e,
                ]);
                $this->toast('error', 'Failed to create topic: ' . $e->getMessage(), 'success');
                return;
            }
        }

        try {
            $lesson = Lesson::create([
                'course_id' => $this->course->id,
                'topic_id' => $topicId,
                'title' => $this->title,
                'type' => $this->type,
                'content' => $this->content,
                'vimeo_id' => $this->type === 'vimeo' ? $this->vimeo_id : null,
                'position' => $position + 1,
            ]);

            $this->reset(['title', 'type', 'content', 'vimeo_id']);

            $this->toast('Success', 'Lesson added successfully!', 'success');
            $this->dispatch('lessons-reordered');
            $this->dispatch('lesson-added', ['message' => 'Lesson added.']);
            $this->dispatch(
                'close-modal',
                modalId: 'addLessonModal-' . ($this->topic?->id ?? $topicId)
            );

        } catch (Throwable $e) {
            logger()->error('Failed to create lesson', [
                'course_id' => $this->course->id,
                'data' => [
                    'title' => $this->title,
                    'type' => $this->type,
                    'vimeo_id' => $this->vimeo_id,
                    'topic_id' => $topicId,
                ],
                'exception' => $e,
            ]);
            $this->toast('Error', $e->getMessage(), 'error');
        }
    }



    public function render()
    {
        $topics = $this->course->topics;
        return view('livewire.course-management.lessons.create-lesson', [
            'topics' => $topics,
            'topic' => $this->topic,
        ]);
    }
}
