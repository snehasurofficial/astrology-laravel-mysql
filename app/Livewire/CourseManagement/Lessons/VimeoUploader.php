<?php

namespace App\Livewire\CourseManagement\Lessons;

use App\Services\VimeoService;
use Livewire\Component;
use Livewire\WithFileUploads;

class VimeoUploader extends Component
{
    use WithFileUploads;

    public $videoFile;
    public $uploading = false;

    protected $rules = [
        'videoFile' => 'required|file|max:512000', // 500MB limit recommended to tune
    ];

    public function upload(VimeoService $vimeo)
    {
        $this->validate();

        $this->uploading = true;

        // Livewire temporary file -> path
        $path = $this->videoFile->getRealPath();

        $res = $vimeo->uploadVideoFromPath($path, ['name' => $this->videoFile->getClientOriginalName()]);

        // Extract video id
        $uri = data_get($res, 'uri'); // e.g., /videos/12345
        $id = collect(explode('/', $uri))->last();

        $this->uploading = false;

        // Dispatch a browser event with the vimeo id (client JS will re-emit to Livewire)
        $this->dispatch('vimeo-uploaded', ['id' => $id]);

        session()->flash('success', 'Video uploaded to Vimeo successfully.');
    }

    public function render()
    {
        return view('livewire.course-management.lessons.vimeo-uploader');
    }
}
