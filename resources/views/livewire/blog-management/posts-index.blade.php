<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Blog Posts</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" wire:navigate>Dashboard</a></li>
                <li class="breadcrumb-item">Blog</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                    <a href="{{ route('blog.posts.create') }}" wire:navigate class="btn btn-primary">
                        <i class="feather-plus me-2"></i>
                        <span>Create Post</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="content-area-body">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" placeholder="Title or content" wire:model.debounce.400ms="search">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Category</label>
                            <select class="form-select" wire:model="categoryId">
                                <option value="">All</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" wire:model="status">
                                <option value="">Any</option>
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card stretch">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Author</th>
                                <th>Published</th>
                                <th></th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($posts as $post)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $post->title }}</div>
                                        <div class="text-muted small">{{ $post->slug }}</div>
                                    </td>
                                    <td>{{ optional($post->category)->name ?? 'Uncategorized' }}</td>
                                    <td>
                                        <span class="badge @if($post->status === 'published') bg-soft-success text-success @else bg-soft-secondary text-secondary @endif">
                                            {{ ucfirst($post->status) }}
                                        </span>
                                    </td>
                                    <td>{{ optional($post->author)->name ?? 'N/A' }}</td>
                                    <td>{{ optional($post->published_at)->format('d M Y') ?? '—' }}</td>
                                    <td class="text-end">
                                        <div class="btn-group">
                                            <a href="{{ route('blog.posts.edit', $post->id) }}" wire:navigate class="btn btn-sm btn-outline-secondary">Edit</a>
                                            @if($post->status === 'published')
                                                <button class="btn btn-sm btn-outline-warning" wire:click="unpublish({{ $post->id }})">Unpublish</button>
                                            @else
                                                <button class="btn btn-sm btn-outline-success" wire:click="publish({{ $post->id }})">Publish</button>
                                            @endif
                                            <button class="btn btn-sm btn-outline-danger" wire:click="delete({{ $post->id }})">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No posts found.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3 border-top">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
