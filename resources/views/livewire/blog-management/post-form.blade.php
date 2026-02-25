<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">{{ $post ? 'Edit Post' : 'Create Post' }}</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" wire:navigate>Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('blog.posts.index') }}" wire:navigate>Blog</a></li>
                <li class="breadcrumb-item">{{ $post ? 'Edit' : 'Create' }}</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="content-area-body">
            <form wire:submit.prevent="save">
                <div class="row g-3">

                    <!-- Main editor area -->
                    <div class="col-lg-9">
                        <div class="card mb-3">
                            <div class="card-body">
                                <input type="text" class="form-control form-control-lg mb-2" wire:model.live="title" wire:blur="syncSlugFromTitle" placeholder="Add title">
                                @error('title') <small class="text-danger">{{ $message }}</small> @enderror

                                <div class="text-muted small mb-3">
                                    Permalink: <span class="text-primary">/blog/{{ $slug ?: 'your-slug' }}</span>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Slug</label>
                                    <input type="text" class="form-control" wire:model.lazy="slug" placeholder="post-slug">
                                    @error('slug') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="mb-3" x-data wire:ignore x-init="initTinyMCE($wire, 'editor-content', 'content')">
                                    <textarea id="editor-content" class="form-control" rows="14" data-editor="editor-content" data-wire-prop="content" placeholder="Start writing..."></textarea>
                                </div>
                                @error('content') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header"><strong>Excerpt</strong></div>
                            <div class="card-body">
                                <textarea class="form-control" rows="3" wire:model.defer="excerpt" placeholder="Write a short summary"></textarea>
                                @error('excerpt') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar meta boxes -->
                    <div class="col-lg-3">
                        <div class="card mb-3">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <strong>Publish</strong>
                                <a href="{{ route('blog.posts.index') }}" wire:navigate class="text-muted small">Back to list</a>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" wire:model.defer="status">
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                    </select>
                                    @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Publish at</label>
                                    <input type="datetime-local" class="form-control" wire:model.defer="published_at">
                                    @error('published_at') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('blog.posts.index') }}" wire:navigate class="btn btn-light btn-sm">Cancel</a>
                                    <button class="btn btn-primary btn-sm" type="submit">Save</button>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header"><strong>Categories</strong></div>
                            <div class="card-body">
                                <select class="form-select" wire:model.defer="blog_category_id">
                                    <option value="">Uncategorized</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('blog_category_id') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="card-header"><strong>Featured Image</strong></div>
                            <div class="card-body">
                                <div class="border border-dashed rounded-3 p-3 bg-light" style="cursor: pointer;" x-data="{
                                    isDropping: false,
                                    handleDrop(e) {
                                        e.preventDefault();
                                        this.isDropping = false;
                                        const files = e.dataTransfer.files;
                                        if (files && files.length) {
                                            let component = this.$root.closest('[wire\\:id]');
                                            if (component) {
                                                Livewire.find(component.getAttribute('wire:id')).upload('featured_image', files, () => {}, () => {});
                                            }
                                        }
                                    }
                                }"
                                     x-on:dragover.prevent="isDropping = true"
                                     x-on:dragleave.prevent="isDropping = false"
                                     x-on:drop="handleDrop"
                                     x-on:click="$refs.fileInput.click()"
                                     :class="{ 'border-primary': isDropping }">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <div>
                                            <div class="fw-semibold">Drag & drop image</div>
                                            <div class="text-muted small">JPG, PNG, WEBP up to 5MB</div>
                                        </div>
                                        <input type="file" class="d-none" x-ref="fileInput" wire:model="featured_image" accept="image/*">
                                    </div>

                                    @error('featured_image')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror

                                    <div class="mt-3 text-center">
                                        <div wire:loading.delay wire:target="featured_image" class="w-100">
                                            <div class="placeholder-glow">
                                                <div class="placeholder" style="height: 220px; width: 100%;"></div>
                                            </div>
                                        </div>

                                        <div wire:loading.remove wire:target="featured_image">
                                        @if($featured_image)
                                            <img src="{{ $featured_image->temporaryUrl() }}" alt="Preview" class="img-fluid rounded-3" style="max-height: 220px;">
                                        @elseif($existingImageUrl)
                                            <img src="{{ $existingImageUrl }}" alt="Current featured" class="img-fluid rounded-3" style="max-height: 220px;">
                                        @else
                                            <img
                                                src="{{ asset('assets/images/logo-full.png') }}"
                                                alt="Placeholder featured"
                                                class="img-fluid rounded-3 border"
                                                style="max-height: 220px; opacity: 0.6;">
                                        @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </form>

            {!! $this->tinyMceHelpers() !!}
        </div>
    </div>
</div>
