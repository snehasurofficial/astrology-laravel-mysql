<x-app-layout>
    <div class="nxl-content">
        <div class="page-header mb-4 d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-semibold mb-1">{{ $liveClass->title }} Recording</h5>
                <small class="text-muted">
                    {{ $liveClass->course?->title ?: 'Standalone recorded class' }}
                    · Completed {{ $liveClass->end_time->format('d M Y, h:i A') }}
                </small>
            </div>

            <a href="{{ route('live-classes.my') }}" class="btn btn-light border">Back to Live Classes</a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 d-grid gap-4">
                <div>
                    <h6 class="mb-2">Replay Access</h6>
                    <p class="text-muted mb-0">This recording is protected by the same enrollment used for the live class.</p>
                </div>

                <div class="ratio ratio-16x9 rounded overflow-hidden border bg-dark-subtle">
                    <iframe
                        src="{{ $recordingUrl }}"
                        title="{{ $liveClass->title }} recording"
                        allow="autoplay; fullscreen; picture-in-picture"
                        allowfullscreen
                    ></iframe>
                </div>

                <div class="small text-muted d-flex flex-wrap gap-3">
                    <span><strong>Instructor:</strong> {{ $liveClass->instructor?->full_name ?: 'TBA' }}</span>
                    <span><strong>Recorded:</strong> {{ $liveClass->is_recorded ? 'Yes' : 'No' }}</span>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>