<?php

namespace App\Livewire\BlogManagement;

use App\Models\BlogPost;

class EditPost extends PostForm
{
    public function mount(BlogPost $post): void
    {
        $this->initializeForm($post);
    }
}
