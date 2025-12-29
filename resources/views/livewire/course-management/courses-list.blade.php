<div class="nxl-content">
    <div class="page-header mb-3 d-flex align-items-center justify-content-between">
        <div class="page-header-left">
            <div class="page-header-title">
                <h5 class="m-b-10">Courses</h5>
                <small class="text-muted">Manage all courses</small>
            </div>
        </div>

        <div class="page-header-right">
            <a href="{{ route('courses.create') }}" class="btn btn-primary">
                <i class="feather-plus me-1"></i> Create course
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" wire:model.debounce.300ms="search" placeholder="Search courses...">
                </div>
                <div class="col-md-3 ms-auto text-end">
                    <select class="form-select w-auto d-inline-block" wire:model="perPage">
                        <option value="10">10 / page</option>
                        <option value="25">25 / page</option>
                        <option value="50">50 / page</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Instructor</th>
                            <th>Lessons</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $course)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $course->cover_url ?? 'https://via.placeholder.com/80x50?text=Cover' }}" alt="cover" class="rounded" style="width:80px;height:50px;object-fit:cover">
                                    <div>
                                        <div class="fw-semibold">{{ $course->title }}</div>
                                        <div class="small text-muted">{{ Str::limit($course->summary, 60) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $course->instructor?->name ?? '—' }}</td>
                            <td>{{ $course->lessons()->count() }}</td>
                            <td>₹{{ number_format($course->price, 2) }}</td>
                            <td><span class="badge bg-{{ $course->status == 'published' ? 'success' : 'secondary' }}">{{ ucfirst($course->status) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('public.courses.show', $course) }}" target="_blank" class="btn btn-sm btn-outline-secondary me-1">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-primary">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No courses found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <small class="text-muted">Showing {{ $courses->firstItem() ?? 0 }} to {{ $courses->lastItem() ?? 0 }} of {{ $courses->total() }} results</small>
                </div>
                <div>
                    {{ $courses->links() }}
                </div>
            </div>
        </div>
    </div>
</div>