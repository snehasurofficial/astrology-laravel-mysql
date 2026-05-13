<div class="nxl-content">
    <div class="page-header mb-4 d-flex align-items-center justify-content-between">
        <div>
            <h5 class="fw-semibold mb-1">Live Classes</h5>
            <small class="text-muted">Schedule course-based or standalone live sessions.</small>
        </div>
    </div>

    <div class="main-content row g-4">
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">{{ $liveClassId ? 'Edit Live Class' : 'Create Live Class' }}</h6>

                    @if($videoSdkPreflight)
                        <div class="alert alert-{{ $videoSdkPreflight['level'] === 'danger' ? 'danger' : ($videoSdkPreflight['level'] === 'warning' ? 'warning' : 'success') }}">
                            {{ $videoSdkPreflight['message'] }}
                        </div>
                    @endif

                    <form wire:submit="save" class="d-grid gap-3">
                        <div>
                            <label class="form-label">Title</label>
                            <input type="text" wire:model="title" class="form-control" placeholder="Weekly doubt clearing session">
                            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div>
                            <label class="form-label">Description</label>
                            <textarea wire:model="description" class="form-control" rows="3" placeholder="Agenda, joining notes, and what will be covered."></textarea>
                            @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div>
                            <label class="form-label">Course (optional)</label>
                            <select wire:model="course_id" class="form-select">
                                <option value="">Standalone live class</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                                @endforeach
                            </select>
                            @error('course_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Start Time</label>
                                <input type="datetime-local" wire:model="start_time" class="form-control">
                                @error('start_time') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">End Time</label>
                                <input type="datetime-local" wire:model="end_time" class="form-control">
                                @error('end_time') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        <label class="form-check d-flex gap-2 align-items-center">
                            <input type="checkbox" wire:model="is_recorded" class="form-check-input">
                            <span class="form-check-label">Record session</span>
                        </label>

                        <div>
                            <label class="form-label">Recording URL</label>
                            <input type="url" wire:model="recording_url" class="form-control" placeholder="https://videos.example.com/replays/session-123">
                            <small class="text-muted">Optional. The app will try to sync this automatically from VideoSDK when the class ends, or you can sync it later.</small>
                            @error('recording_url') <small class="text-danger d-block">{{ $message }}</small> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                {{ $liveClassId ? 'Update' : 'Create' }} Live Class
                            </button>
                            @if($liveClassId)
                                <button type="button" wire:click="resetForm" class="btn btn-light border">Cancel</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Title</th>
                                    <th>Mode</th>
                                    <th>Schedule</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($liveClasses as $liveClass)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $liveClass->title }}</div>
                                            <small class="text-muted">Meeting: {{ $liveClass->meeting_id }}</small>
                                            @if(in_array($liveClass->status, ['scheduled', 'live'], true))
                                                <div class="mt-2 small">
                                                    <div>
                                                        <span class="text-muted">Participant Join URL:</span>
                                                        <a href="{{ route('live-classes.room', $liveClass) }}" class="text-break">{{ route('live-classes.room', $liveClass) }}</a>
                                                    </div>
                                                    <div class="text-muted">Only enrolled participants can enter during the scheduled session window.</div>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            @if($liveClass->course)
                                                <span class="badge bg-soft-primary text-primary">{{ $liveClass->course->title }}</span>
                                            @else
                                                <span class="badge bg-soft-info text-info">Standalone</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div>{{ $liveClass->start_time->format('d M Y, h:i A') }}</div>
                                            <small class="text-muted">to {{ $liveClass->end_time->format('h:i A') }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $liveClass->status === 'live' ? 'success' : ($liveClass->status === 'completed' ? 'secondary' : 'warning') }}">
                                                {{ ucfirst($liveClass->status) }}
                                            </span>
                                            @if($liveClass->is_recorded)
                                                <div><small class="text-muted">Recording enabled</small></div>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="button" wire:click="edit({{ $liveClass->id }})" class="btn btn-sm btn-light border">Edit</button>
                                                @if($liveClass->status === 'scheduled')
                                                    <button type="button" wire:click="startClass({{ $liveClass->id }})" class="btn btn-sm btn-success">Start</button>
                                                @endif
                                                @if(in_array($liveClass->status, ['scheduled', 'live'], true))
                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-outline-secondary"
                                                        onclick="copyLiveClassRoomLink('{{ route('live-classes.room', $liveClass) }}')"
                                                    >
                                                        Copy Join Link
                                                    </button>
                                                @endif
                                                @if($liveClass->can_join_now || $liveClass->status === 'live')
                                                    <a href="{{ route('live-classes.room', $liveClass) }}" class="btn btn-sm btn-primary">Open Room</a>
                                                @endif
                                                @if($liveClass->is_recorded && $liveClass->status === 'completed')
                                                    <button type="button" wire:click="syncRecording({{ $liveClass->id }})" class="btn btn-sm btn-outline-primary">Sync Recording</button>
                                                @endif
                                                <button type="button" wire:click="deleteClass({{ $liveClass->id }})" class="btn btn-sm btn-outline-danger">Delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No live classes scheduled yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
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

    <script>
        async function copyLiveClassRoomLink(url) {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(url);
                window.alert('Participant join link copied.');
                return;
            }

            window.prompt('Copy participant join link:', url);
        }
    </script>
</div>
