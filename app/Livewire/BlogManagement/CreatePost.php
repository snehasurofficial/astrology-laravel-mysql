<?php

namespace App\Livewire\BlogManagement;

class CreatePost extends PostForm
{
    public function mount(): void
    {
        $this->initializeForm(null);
    }
}
