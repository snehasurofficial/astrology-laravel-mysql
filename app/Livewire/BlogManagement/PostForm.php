<?php

namespace App\Livewire\BlogManagement;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Traits\WithSweetAlert;
use App\Traits\WithTinyMCE;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class PostForm extends Component
{
    use WithSweetAlert, WithTinyMCE, WithFileUploads;

    public ?BlogPost $post = null;
    public $title = '';
    public $slug = '';
    public $excerpt = '';
    public $content = '';
    public $blog_category_id = '';
    public $status = 'draft';
    public $published_at = '';
    public $featured_image;
    public $existingImageUrl = '';
    public bool $slugManuallyEdited = false;

    protected function initializeForm(?BlogPost $post = null): void
    {
        $this->post = $post;

        if ($post) {
            $this->fill($post->only(['title', 'slug', 'excerpt', 'content', 'blog_category_id', 'status']));
            $this->published_at = optional($post->published_at)->format('Y-m-d\\TH:i');
            $this->existingImageUrl = $post->getFirstMediaUrl('featured_image') ?: '';
        }
    }

    protected function rules(): array
    {
        $slugRule = 'required|max:255|unique:blog_posts,slug';
        if ($this->post) {
            $slugRule = 'required|max:255|unique:blog_posts,slug,' . $this->post->id;
        }

        return [
            'title' => 'required|string|max:255',
            'slug' => $slugRule,
            'excerpt' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }

    public function updatedTitle(): void
    {
        $this->syncSlugFromTitle();
    }

    public function updatedSlug(): void
    {
        // Once user edits slug, stop auto-syncing from title
        $this->slugManuallyEdited = true;
    }

    public function syncSlugFromTitle(): void
    {
        if ($this->slugManuallyEdited) {
            return;
        }

        $this->slug = createSlug($this->title, BlogPost::class);
    }

    public function save()
    {
        $data = $this->validate();

        // Normalize optional fields to null for DB
        $data['blog_category_id'] = $data['blog_category_id'] ?: null;
        $data['published_at'] = $data['published_at'] ?: null;

        // Auto set published_at when status is published and no date provided
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $data['author_id'] = Auth::id();

        if ($this->post) {
            $this->post->update($data);
            $this->toast('Updated', 'Post updated successfully.', 'success');
        } else {
            $this->post = BlogPost::create($data);
            $this->toast('Created', 'Post created successfully.', 'success');
        }

        if ($this->featured_image) {
            if ($this->post->getFirstMedia('featured_image')) {
                $this->post->clearMediaCollection('featured_image');
            }

            $this->post
                ->addMedia($this->featured_image->getRealPath())
                ->usingFileName($this->featured_image->getClientOriginalName())
                ->toMediaCollection('featured_image');

            $this->existingImageUrl = $this->post->getFirstMediaUrl('featured_image');
        }

        $this->featured_image = null;

        return redirect()->route('blog.posts.index');
    }

    public function render()
    {
        $categories = BlogCategory::orderBy('name')->get();

        return view('livewire.blog-management.post-form', [
            'categories' => $categories,
        ]);
    }
}
