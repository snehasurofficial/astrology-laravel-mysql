<div class="card shadow-sm">
    <div class="card-body">
        <h6 class="fw-semibold mb-3">Categories</h6>
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <input type="text" class="form-control w-50" wire:model.debounce.300ms="search" placeholder="Search categories">
            <select class="form-select w-auto ms-2" wire:model="perPage">
                <option value="10">10 / page</option>
                <option value="25">25 / page</option>
                <option value="50">50 / page</option>
            </select>
        </div>
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Created</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr>
                        <td class="fw-semibold">{{ $cat->name }}</td>
                        <td>{{ $cat->description }}</td>
                        <td><small class="text-muted">{{ $cat->created_at->format('Y-m-d') }}</small></td>
                        <td>
                            <button class="btn btn-sm btn-link" wire:click="$dispatch('editCategory', {{ $cat->id }})">
                                <i class="feather-edit"></i> Edit
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">
            {{ $categories->links() }}
        </div>
        <livewire:course-category-management.edit-category />
    </div>
</div>
