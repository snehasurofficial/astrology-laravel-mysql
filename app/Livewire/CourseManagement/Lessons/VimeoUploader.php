<?php

namespace App\Livewire\CourseManagement\Lessons;

use App\Services\VimeoService;
use App\Models\Course;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

class VimeoUploader extends Component
{
    use WithFileUploads;

    public Course $course;

    public $videoFile;
    public $uploading = false;

    protected $rules = [
        'videoFile' => 'required|file|max:12288', // max 12288 KB (12 MB)
    ];

    public function upload(VimeoService $vimeo)
    {
        $this->validate();

        $this->uploading = true;

        $media = null;

        try {
            // Attach uploaded file to the course via Spatie Media Library
            $media = $this->course->addMedia($this->videoFile->getRealPath())
                ->usingFileName($this->videoFile->getClientOriginalName())
                ->preservingOriginal()
                ->toMediaCollection('vimeo_uploads');

            // Use the stored media path for Vimeo upload
            $path = $media->getPath();

            $res = $vimeo->uploadVideoFromPath($path, ['name' => $this->videoFile->getClientOriginalName()]);

            // Extract video id
            $uri = data_get($res, 'uri'); // e.g., /videos/12345
            $id = collect(explode('/', $uri))->last();

            // Store the vimeo id on the media item
            $media->setCustomProperty('vimeo_id', $id);
            $media->save();

            // Dispatch a browser event with the vimeo id (client JS will re-emit to Livewire)
            $this->dispatch('vimeo-uploaded', ['id' => $id]);

            session()->flash('success', 'Video uploaded to Vimeo successfully.');
        } catch (Throwable $e) {
            // Cleanup media if created
            if ($media) {
                try { $media->delete(); } catch (Throwable $_) { }
            }

            logger()->error('Vimeo upload error: ' . $e->getMessage(), ['exception' => $e]);
            session()->flash('error', 'Upload failed: ' . $e->getMessage());
        } finally {
            $this->uploading = false;
        }
    }

    public function render()
    {
        return view('livewire.course-management.lessons.vimeo-uploader');
    }
}
