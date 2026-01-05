<div class="nxl-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Instructor Profile</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('instructors.index') }}" wire:navigate>Instructors</a></li>
                <li class="breadcrumb-item">Profile</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('instructors.edit', $instructor) }}" wire:navigate class="btn btn-primary">
                    <i class="feather-edit me-2"></i>Edit
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <!-- Left Column: Profile Info -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="avatar-text avatar-xxl bg-soft-primary text-primary mb-3 mx-auto">
                            {{ strtoupper(substr($instructor->first_name, 0, 1)) }}{{ strtoupper(substr($instructor->last_name, 0, 1)) }}
                        </div>
                        <h5 class="mb-1">{{ $instructor->full_name }}</h5>
                        <p class="text-muted">{{ $instructor->designation ?? 'Instructor' }}</p>
                        
                        @if($instructor->status === 'Y')
                            <span class="badge bg-soft-success text-success">Active</span>
                        @else
                            <span class="badge bg-soft-danger text-danger">Inactive</span>
                        @endif

                        <hr class="my-3">
                        
                        <div class="d-flex justify-content-around">
                            <div>
                                <h4 class="mb-0">{{ $coursesCount }}</h4>
                                <small class="text-muted">Total Courses</small>
                            </div>
                            <div>
                                <h4 class="mb-0">{{ $publishedCourses }}</h4>
                                <small class="text-muted">Published</small>
                            </div>
                            <div>
                                <h4 class="mb-0">{{ $studentsCount }}</h4>
                                <small class="text-muted">Students</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Contact Information</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted d-block">Email</small>
                            <strong>{{ $instructor->email }}</strong>
                        </div>
                        @if($instructor->corp_email)
                        <div class="mb-3">
                            <small class="text-muted d-block">Corporate Email</small>
                            <strong>{{ $instructor->corp_email }}</strong>
                        </div>
                        @endif
                        @if($instructor->mobile_no)
                        <div class="mb-3">
                            <small class="text-muted d-block">Phone</small>
                            <strong>{{ $instructor->mobile_no }}</strong>
                        </div>
                        @endif
                        @if($instructor->alt_ph)
                        <div class="mb-3">
                            <small class="text-muted d-block">Alt Phone</small>
                            <strong>{{ $instructor->alt_ph }}</strong>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Details and Courses -->
            <div class="col-lg-8">
                <!-- Personal Details -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Personal Details</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>User Name:</strong></div>
                            <div class="col-sm-8">{{ $instructor->user_name }}</div>
                        </div>
                        @if($instructor->alias_name)
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Alias Name:</strong></div>
                            <div class="col-sm-8">{{ $instructor->alias_name }}</div>
                        </div>
                        @endif
                        @if($instructor->dob)
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Date of Birth:</strong></div>
                            <div class="col-sm-8">{{ $instructor->dob->format('M d, Y') }}</div>
                        </div>
                        @endif
                        @if($instructor->education)
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Education:</strong></div>
                            <div class="col-sm-8">{{ $instructor->education }}</div>
                        </div>
                        @endif
                        @if($instructor->skill)
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Skills:</strong></div>
                            <div class="col-sm-8">{{ $instructor->skill }}</div>
                        </div>
                        @endif
                        @if($instructor->address || $instructor->city || $instructor->state || $instructor->country)
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Location:</strong></div>
                            <div class="col-sm-8">
                                {{ collect([$instructor->address, $instructor->city, $instructor->state, $instructor->country?->country_name])->filter()->join(', ') }}
                            </div>
                        </div>
                        @endif
                        @if($instructor->date_of_joining)
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Joined:</strong></div>
                            <div class="col-sm-8">{{ $instructor->date_of_joining->format('M d, Y') }}</div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Courses List -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Courses</h6>
                        <a href="{{ route('courses.create') }}" class="btn btn-sm btn-primary">
                            <i class="feather-plus"></i> Add Course
                        </a>
                    </div>
                    <div class="card-body">
                        @if($instructor->taughtCourses->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Category</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($instructor->taughtCourses as $course)
                                        <tr>
                                            <td>{{ $course->title }}</td>
                                            <td>{{ $course->category?->name ?? 'N/A' }}</td>
                                            <td>${{ number_format($course->price, 2) }}</td>
                                            <td>
                                                @if($course->status === 'published')
                                                    <span class="badge bg-soft-success text-success">Published</span>
                                                @else
                                                    <span class="badge bg-soft-warning text-warning">Draft</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-light">
                                                    <i class="feather-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted text-center py-3">No courses yet</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
