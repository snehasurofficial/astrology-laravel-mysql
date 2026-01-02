<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Blog Categories</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" wire:navigate>Dashboard</a></li>
                <li class="breadcrumb-item">Blog Categories</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="content-area-body">
            <div class="row g-3">
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="mb-0">{{ $editingId ? 'Edit Category' : 'Add Category' }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" wire:model.live="name" wire:blur="syncSlugFromName" placeholder="Category name">
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Slug</label>
                                <input type="text" class="form-control" wire:model.lazy="slug" placeholder="category-slug">
                                @error('slug') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="3" wire:model.defer="description" placeholder="Optional description"></textarea>
                                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-end gap-2">
                            @if($editingId)
                                <button class="btn btn-light" type="button" wire:click="cancelEdit">Cancel</button>
                            @endif
                            <button class="btn btn-primary" type="button" wire:click="saveCategory">{{ $editingId ? 'Update Category' : 'Save Category' }}</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <h6 class="mb-0">Categories</h6>
                                <div class="ms-auto w-50">
                                    <input type="text" class="form-control" placeholder="Search categories" wire:model.debounce.300ms="search">
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($categories as $category)
                                        <tr>
                                            <td>{{ $category->name }}</td>
                                            <td>{{ $category->slug }}</td>
                                            <td class="text-end">
                                                <div class="btn-group">
                                                    <button class="btn btn-sm btn-outline-secondary" type="button" wire:click="editCategory({{ $category->id }})">Edit</button>
                                                    <button class="btn btn-sm btn-outline-danger" type="button" wire:click="confirmDelete({{ $category->id }})">Delete</button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4 text-muted">No categories found.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="pt-3">
                                {{ $categories->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('livewire:initialized', () => {
        Livewire.on('showDeleteConfirm', (id) => {
            Swal.fire({
                title: 'Delete this category?',
                text: 'This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it',
            }).then((result) => {
                if (result.isConfirmed) Livewire.dispatch('deleteConfirmed', id);
            });
        });
    });
</script>
