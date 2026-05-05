<div class="nxl-content">
    <div class="page-header mb-4 d-flex align-items-center justify-content-between">
        <div>
            <h5 class="fw-semibold mb-1">My Live Classes</h5>
            <small class="text-muted">Upcoming sessions, standalone enrollments, and recorded classes you can replay.</small>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">Enrolled Upcoming Classes</h6>
                    <div class="d-grid gap-3">
                        @forelse($liveClasses as $liveClass)
                            <div class="border rounded-3 p-3 d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <h6 class="mb-0">{{ $liveClass->title }}</h6>
                                        <span class="badge bg-{{ $liveClass->status === 'live' ? 'success' : 'warning' }}">{{ ucfirst($liveClass->status) }}</span>
                                    </div>
                                    <p class="text-muted mb-2">{{ $liveClass->description ?: 'No additional notes shared yet.' }}</p>
                                    <div class="small text-muted d-flex flex-wrap gap-3">
                                        <span><strong>Instructor:</strong> {{ $liveClass->instructor?->full_name ?: 'TBA' }}</span>
                                        <span><strong>Starts:</strong> {{ $liveClass->start_time->format('d M Y, h:i A') }}</span>
                                        <span><strong>Mode:</strong> {{ $liveClass->course ? 'Course-wise' : 'Standalone' }}</span>
                                    </div>
                                </div>

                                <div class="d-flex gap-2">
                                    @if($liveClass->can_join_now)
                                        <a href="{{ route('live-classes.room', $liveClass) }}" class="btn btn-success">Join Now</a>
                                    @else
                                        <button type="button" class="btn btn-light border" disabled>Join opens at start time</button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-5">No upcoming live classes found for your account.</div>
                        @endforelse
                    </div>

                    @if($availableStandaloneClasses->isNotEmpty())
                        <hr class="my-4">

                        <h6 class="mb-3">Available Standalone Live Classes</h6>
                        <div class="d-grid gap-3">
                            @foreach($availableStandaloneClasses as $liveClass)
                                <div class="border rounded-3 p-3 d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center bg-light-subtle">
                                    <div>
                                        <h6 class="mb-1">{{ $liveClass->title }}</h6>
                                        <p class="text-muted mb-2">{{ $liveClass->description ?: 'Standalone live session available for separate enrollment.' }}</p>
                                        <div class="small text-muted d-flex flex-wrap gap-3">
                                            <span><strong>Instructor:</strong> {{ $liveClass->instructor?->full_name ?: 'TBA' }}</span>
                                            <span><strong>Starts:</strong> {{ $liveClass->start_time->format('d M Y, h:i A') }}</span>
                                        </div>
                                    </div>

                                    <button type="button" wire:click="enroll({{ $liveClass->id }})" class="btn btn-primary">Enroll</button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($recordedLiveClasses->isNotEmpty())
                        <hr class="my-4">

                        <h6 class="mb-3">Recorded Classes</h6>
                        <div class="d-grid gap-3">
                            @foreach($recordedLiveClasses as $liveClass)
                                <div class="border rounded-3 p-3 d-flex flex-column flex-lg-row gap-3 justify-content-between align-items-lg-center bg-light">
                                    <div>
                                        <div class="d-flex align-items-center gap-2 mb-2">
                                            <h6 class="mb-0">{{ $liveClass->title }}</h6>
                                            <span class="badge bg-secondary">Recorded</span>
                                        </div>
                                        <p class="text-muted mb-2">{{ $liveClass->description ?: 'Replay this completed live class recording.' }}</p>
                                        <div class="small text-muted d-flex flex-wrap gap-3">
                                            <span><strong>Instructor:</strong> {{ $liveClass->instructor?->full_name ?: 'TBA' }}</span>
                                            <span><strong>Completed:</strong> {{ $liveClass->end_time->format('d M Y, h:i A') }}</span>
                                            <span><strong>Mode:</strong> {{ $liveClass->course ? 'Course-wise' : 'Standalone' }}</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('live-classes.recording', $liveClass) }}" class="btn btn-outline-primary">Watch Recording</a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">How Joining Works</h6>
                    <div class="d-grid gap-3 small text-muted">
                        <div>Course-wise live classes inherit access from your course enrollment.</div>
                        <div>Standalone live classes appear above once you enroll separately.</div>
                        <div>The room opens only during the scheduled session window and generates your VideoSDK token server-side.</div>
                        <div>Recorded classes reuse the same enrollment access and open after the session is completed.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success mt-3">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
    @endif
</div>
