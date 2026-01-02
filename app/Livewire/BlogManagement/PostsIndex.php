<?php

namespace App\Livewire\BlogManagement;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Traits\WithSweetAlert;
use Livewire\Component;
use Livewire\WithPagination;

class PostsIndex extends Component
{
    use WithPagination, WithSweetAlert;

    public $search = '';
    public $status = '';
    public $categoryId = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'categoryId' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryId(): void
    {
        $this->resetPage();
    }

    public function publish(int $postId): void
    {
        $post = BlogPost::find($postId);
        if (! $post) {
            return;
        }

        $post->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->toast('Published', 'Post has been published.', 'success');
    }

    public function unpublish(int $postId): void
    {
        $post = BlogPost::find($postId);
        if (! $post) {
            return;
        }

        $post->update([
            'status' => 'draft',
        ]);

        $this->toast('Updated', 'Post moved to draft.', 'success');
    }

    public function delete(int $postId): void
    {
        $post = BlogPost::find($postId);
        if (! $post) {
            return;
        }

        $post->delete();
        $this->toast('Deleted', 'Post removed.', 'success');
        $this->resetPage();
    }

    public function render()
    {
        $query = BlogPost::with(['category', 'author'])->orderByDesc('created_at');

        if ($this->search !== '') {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('excerpt', 'like', $search)
                    ->orWhere('content', 'like', $search);
            });
        }

        if ($this->status !== '') {
            $query->where('status', $this->status);
        }

        if ($this->categoryId !== '') {
            $query->where('blog_category_id', $this->categoryId);
        }

        $posts = $query->paginate(10);
        $categories = BlogCategory::orderBy('name')->get();

        return view('livewire.blog-management.posts-index', [
            'posts' => $posts,
            'categories' => $categories,
        ]);
    }
}
