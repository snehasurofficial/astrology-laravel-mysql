<div class="nxl-content">

    <!-- ================= PAGE HEADER ================= -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Course Categories</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ url('/') }}">Home</a>
                </li>
                <li class="breadcrumb-item">Course Categories</li>
            </ul>
        </div>

    </div>
    <!-- ================= PAGE HEADER END ================= -->

    <!-- ================= MAIN CONTENT ================= -->
    <div class="main-content">
        <div class="row g-4">

            <!-- ================= LEFT: FORM ================= -->
            <div class="col-lg-4">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <h6 class="mb-0">
                            {{ $editingId ? 'Edit Category' : 'Add Category' }}
                        </h6>
                    </div>

                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input
                                type="text"
                                class="form-control"
                                wire:model.live="name"
                                wire:blur="syncSlugFromName"
                                placeholder="Category name">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Slug</label>
                            <input
                                type="text"
                                class="form-control"
                                wire:model.lazy="slug"
                                placeholder="category-slug">
                            @error('slug')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea
                                class="form-control"
                                rows="3"
                                wire:model.defer="description"
                                placeholder="Optional description"></textarea>
                            @error('description')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-end gap-2">
                        @if($editingId)
                            <button class="btn btn-light" wire:click="cancelEdit">
                                Cancel
                            </button>
                        @endif
                        <button class="btn btn-primary" wire:click="saveCategory">
                            {{ $editingId ? 'Update Category' : 'Save Category' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- ================= RIGHT: TABLE ================= -->
            <div class="col-lg-8">
                <div class="card stretch stretch-full">
                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">
                            <h6 class="mb-0">Categories</h6>
                            <div class="ms-auto w-50">
                                <input
                                    type="text"
                                    class="form-control"
                                    placeholder="Search categories..."
                                    wire:model.debounce.300ms="search">
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($categories as $category)
                                        <tr>
                                            <td>{{ $category->name }}</td>
                                            <td>{{ $category->slug }}</td>
                                            <td class="text-end">
                                                <div class="btn-group btn-group-sm">
                                                    <button
                                                        class="btn btn-outline-secondary"
                                                        wire:click="editCategory({{ $category->id }})">
                                                        Edit
                                                    </button>
                                                    <button
                                                        class="btn btn-outline-danger"
                                                        wire:click="confirmDelete({{ $category->id }})">
                                                        Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-4 text-muted">
                                                No categories found
                                            </td>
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
    <!-- ================= MAIN CONTENT END ================= -->

    <!-- ================= DELETE CONFIRM ================= -->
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
                    if (result.isConfirmed) {
                        Livewire.dispatch('deleteConfirmed', id);
                    }
                });
            });
        });
    </script>

</div>
