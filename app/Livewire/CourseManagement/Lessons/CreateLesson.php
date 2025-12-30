<?php

namespace App\Livewire\CourseManagement\Lessons;

use App\Models\Course;
use App\Models\Lesson;
use Throwable;
use Livewire\Component;

class CreateLesson extends Component
{
    public Course $course;

    public $title = '';
    public $type = 'vimeo';
    public $content = '';
    public $vimeo_id = '';
    public $topic_id = null;
    public $new_topic_title = '';
    public $new_topic_description = '';

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'type' => 'required|in:vimeo,text,file',
            'vimeo_id' => 'nullable|string',
            'content' => 'nullable|string',
            'topic_id' => 'nullable|exists:topics,id',
            'new_topic_title' => 'nullable|string|max:255',
            'new_topic_description' => 'nullable|string',
        ];
    }

    public function mount(Course $course)
    {
        $this->course = $course;
    }

    protected $listeners = ['vimeoUploaded' => 'handleVimeoUploaded'];

    public function save()
    {

dd([
    'course_id' => $this->course->id,
    'title' => $this->title,
    'type' => $this->type,
    'topic_id' => $this->topic_id,
    'new_topic_title' => $this->new_topic_title,
    'new_topic_description' => $this->new_topic_description,
]);
        logger()->info('CreateLesson::save invoked', ['course_id' => $this->course->id, 'title' => $this->title, 'type' => $this->type]);
        try {
            $this->validate();
        } catch (\Illuminate\Validation\ValidationException $ve) {
            logger()->error('CreateLesson validation failed', [
                'course_id' => $this->course->id,
                'title' => $this->title,
                'type' => $this->type,
                'topic_id' => $this->topic_id,
                'new_topic_title' => $this->new_topic_title,
                'errors' => $ve->errors(),
            ]);
            session()->flash('error', 'Validation failed: ' . json_encode($ve->errors()));
            return;
        }

        $position = $this->course->lessons()->max('position') ?? 0;

        $topicId = $this->topic_id;
        // If new topic title is provided, create topic inline
        if ($this->new_topic_title) {
            try {
                $topic = \App\Models\Topic::create([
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
                session()->flash('error', 'Failed to create topic: ' . $e->getMessage());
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
                'vimeo_id' => $this->vimeo_id,
                'position' => $position + 1,
            ]);

            // If a media item on the course has the same vimeo_id, move it to the lesson
            if (! empty($this->vimeo_id)) {
                try {
                    foreach ($this->course->getMedia('vimeo_uploads') as $media) {
                        if ($media->getCustomProperty('vimeo_id') == $this->vimeo_id) {
                            // move the media to the lesson's `videos` collection
                            $media->move($lesson, 'videos');
                            break;
                        }
                    }
                } catch (Throwable $e) {
                    // log and continue - don't block lesson creation
                    logger()->error('Failed to move media to lesson', ['course_id' => $this->course->id, 'vimeo_id' => $this->vimeo_id, 'exception' => $e]);
                }
            }

            $this->reset(['title', 'type', 'content', 'vimeo_id']);

            session()->flash('success', 'Lesson added.');

            // Notify client to trigger refresh and show toast (browser will re-emit to Livewire)
            $this->dispatch('lessons-reordered');
            $this->dispatch('lesson-added', ['message' => 'Lesson added.']);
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
            session()->flash('error', 'Failed to add lesson: ' . $e->getMessage());
        }
    }

    public function handleVimeoUploaded($vimeoId)
    {
        $this->vimeo_id = $vimeoId;
        session()->flash('success', 'Vimeo video available (ID: ' . $vimeoId . '). You can now save the lesson.');
    }

    public function render()
    {
        $topics = $this->course->topics;
        return view('livewire.course-management.lessons.create-lesson', compact('topics'));
    }
}
