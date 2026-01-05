<div class="nxl-content">

    {{-- ================= PAGE HEADER ================= --}}
    <div class="page-header mb-4 d-flex align-items-center justify-content-between">
        <div>
            <h5 class="fw-semibold mb-1">Courses</h5>
            <small class="text-muted">Manage and organize your courses</small>
        </div>

        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            <i class="feather-plus me-1"></i>
            Create course
        </a>
    </div>

    {{-- ================= CARD ================= --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            {{-- Filters --}}
            <div class="row align-items-center mb-4">
                <div class="col-md-6">
                    <input type="text"
                           class="form-control"
                           wire:model.live="search"
                           placeholder="Search by course title or instructor">
                </div>

                <div class="col-md-5 ms-auto ">
                    <select class="form-select d-inline-block w-auto"
                            wire:model="perPage">
                        <option value="10">10 / page</option>
                        <option value="25">25 / page</option>
                        <option value="50">50 / page</option>
                    </select>
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table align-middle table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Course</th>
                            <th>Instructor</th>
                            <th class="text-center">Lessons</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($courses as $course)
                            <tr>

                                {{-- Course --}}
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $course->cover_url ?? 'https://via.placeholder.com/80x50?text=Cover' }}"
                                             class="rounded"
                                             style="width:80px;height:50px;object-fit:cover">

                                        <div>
                                            <div class="fw-semibold">
                                                {{ $course->title }}
                                            </div>
                                            @if($course->summary)
                                                <div class="small text-muted">
                                                    {{ Str::limit($course->summary, 70) }}
                                                </div>
                                            @endif
                                            @if($course->category)
                                                <div class="small text-primary mt-1">
                                                    <i class="feather-tag me-1"></i>
                                                    {{ $course->category->name }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                {{-- Instructor --}}
                                <td>
                                    @if($course->instructors && $course->instructors->count() > 0)
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($course->instructors->take(3) as $index => $instructor)
                                                @php
                                                    $colors = ['primary', 'success', 'info', 'warning', 'danger', 'purple'];
                                                    $color = $colors[$index % count($colors)];
                                                @endphp
                                                <div class="d-flex align-items-center bg-soft-{{ $color }} rounded px-2 py-1" style="border: 1px solid rgba(var(--bs-{{ $color }}-rgb), 0.2);">
                                                    <div class="avatar-text avatar-sm bg-{{ $color }} text-white me-1" style="width: 20px; height: 20px; font-size: 9px; line-height: 20px; border-radius: 50%; text-align: center; font-weight: 600;">
                                                        {{ strtoupper(substr($instructor->first_name, 0, 1)) }}{{ strtoupper(substr($instructor->last_name, 0, 1)) }}
                                                    </div>
                                                    <small class="text-dark fw-medium">{{ $instructor->first_name }}</small>
                                                </div>
                                            @endforeach
                                            @if($course->instructors->count() > 3)
                                                <span class="badge bg-gradient-primary">+{{ $course->instructors->count() - 3 }}</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- Lessons --}}
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border fw-semibold">
                                        {{ $course->lessons()->count() }}
                                    </span>
                                </td>

                                {{-- Price --}}
                                <td>
                                    ₹{{ number_format($course->price, 2) }}
                                </td>

                                {{-- Status --}}
                                <td>
                                    <span class="badge d-inline-flex align-items-center gap-1
                                        bg-{{ $course->status === 'published' ? 'success' : 'secondary' }}">
                                        <i class="feather-circle" style="font-size:6px"></i>
                                        {{ ucfirst($course->status) }}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td class="text-end">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light border"
                                                data-bs-toggle="dropdown">
                                            Actions
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item"
                                                   href="{{ route('courses.edit', $course) }}">
                                                    Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item"
                                                   target="_blank"
                                                   href="{{ route('public.courses.show', $course) }}">
                                                    View public page
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No courses found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Footer --}}
            <div class="d-flex justify-content-between align-items-center mt-4">
                <small class="text-muted">
                    Showing
                    {{ $courses->firstItem() ?? 0 }}
                    to
                    {{ $courses->lastItem() ?? 0 }}
                    of
                    {{ $courses->total() }}
                    results
                </small>

                {{ $courses->links() }}
            </div>

        </div>
    </div>

</div>
