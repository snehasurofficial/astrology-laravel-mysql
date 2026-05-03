<x-app-layout>
    <div class="nxl-content live-class-room-page">
        <style>
            .live-class-room-page .room-shell {
                background: linear-gradient(135deg, #f4efe8 0%, #e7eef7 100%);
                border-radius: 24px;
                overflow: hidden;
                border: 1px solid rgba(17, 24, 39, 0.08);
            }

            .live-class-room-page .room-sidebar {
                background: rgba(255, 255, 255, 0.82);
                backdrop-filter: blur(10px);
                border-right: 1px solid rgba(17, 24, 39, 0.08);
            }

            .live-class-room-page .room-stage {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                gap: 1rem;
                min-height: 70vh;
            }

            .live-class-room-page .live-class-tile {
                background: #101828;
                color: #f8fafc;
                border-radius: 20px;
                overflow: hidden;
                min-height: 280px;
                position: relative;
                display: flex;
                flex-direction: column;
                border: 1px solid rgba(255, 255, 255, 0.08);
            }

            .live-class-room-page .live-class-media {
                flex: 1;
                position: relative;
                background: radial-gradient(circle at top, rgba(148, 163, 184, 0.2), transparent 60%), #0f172a;
            }

            .live-class-room-page .live-class-media video,
            .live-class-room-page .live-class-media audio {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .live-class-room-page .live-class-placeholder {
                position: absolute;
                inset: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 4rem;
                font-weight: 700;
                color: rgba(255, 255, 255, 0.9);
                background: linear-gradient(135deg, rgba(15, 23, 42, 0.4), rgba(30, 41, 59, 0.8));
            }

            .live-class-room-page .live-class-footer {
                padding: 1rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                background: rgba(15, 23, 42, 0.92);
            }

            .live-class-room-page .live-class-footer small {
                display: block;
                color: rgba(226, 232, 240, 0.8);
            }

            .live-class-room-page .live-class-indicators {
                display: flex;
                gap: 0.5rem;
                flex-wrap: wrap;
                justify-content: end;
            }

            .live-class-room-page .live-class-tile.is-local {
                border-color: rgba(34, 197, 94, 0.45);
                box-shadow: 0 0 0 1px rgba(34, 197, 94, 0.18) inset;
            }

            .live-class-room-page .room-empty-state {
                min-height: 70vh;
                border: 1px dashed rgba(15, 23, 42, 0.15);
                border-radius: 20px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 2rem;
                text-align: center;
                background: rgba(255, 255, 255, 0.56);
            }
        </style>

        <div class="page-header mb-4 d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-semibold mb-1">{{ $liveClass->title }}</h5>
                <small class="text-muted">
                    {{ $liveClass->course?->title ?: 'Standalone live class' }}
                    · {{ $liveClass->start_time->format('d M Y, h:i A') }}
                </small>
            </div>

            <a href="{{ route('live-classes.my') }}" class="btn btn-light border">Back to Live Classes</a>
        </div>

        <div class="room-shell row g-0 shadow-sm">
            <aside class="col-xl-3 room-sidebar p-4">
                <div class="d-grid gap-3">
                    <div>
                        <span id="meetingStatus" class="badge bg-warning">Connecting...</span>
                    </div>

                    <div>
                        <div class="text-muted small">Meeting ID</div>
                        <div class="fw-semibold">{{ $joinPayload['meeting_id'] }}</div>
                    </div>

                    <div>
                        <div class="text-muted small">Role</div>
                        <div class="fw-semibold text-capitalize">{{ $joinPayload['role'] }}</div>
                    </div>

                    <div>
                        <div class="text-muted small">Participants</div>
                        <div class="fw-semibold"><span id="participantCount">0</span> connected</div>
                    </div>

                    <div>
                        <div class="text-muted small">Instructor</div>
                        <div class="fw-semibold">{{ $liveClass->instructor?->full_name ?: 'TBA' }}</div>
                    </div>

                    <div class="alert alert-danger d-none mb-0" id="meetingError"></div>

                    <div class="d-grid gap-2 pt-2">
                        <button type="button" id="toggleMic" class="btn btn-light border">Unmute Mic</button>
                        <button type="button" id="toggleWebcam" class="btn btn-light border">Start Camera</button>
                        @if($joinPayload['role'] === 'host')
                            <button type="button" id="endMeeting" class="btn btn-outline-dark">End For Everyone</button>
                        @endif
                        <button type="button" id="leaveMeeting" class="btn btn-danger">Leave Meeting</button>
                    </div>
                </div>
            </aside>

            <section class="col-xl-9 p-4">
                <div id="roomEmptyState" class="room-empty-state mb-3">
                    <h4 class="mb-2">Waiting for participants</h4>
                    <p class="text-muted mb-0">Your room is ready. Participant tiles will appear here as people join.</p>
                </div>
                <div id="participantStage" class="room-stage"></div>
            </section>
        </div>
    </div>

    <script>
        window.liveClassRoom = {
            sdkUrl: 'https://sdk.videosdk.live/js-sdk/0.3.2/videosdk.js',
            meetingId: @json($joinPayload['meeting_id']),
            token: @json($joinPayload['token']),
            userName: @json($joinPayload['user_name']),
            role: @json($joinPayload['role']),
            csrfToken: @json(csrf_token()),
            endUrl: @json(route('live-classes.end', $liveClass)),
            exitUrl: @json(route('live-classes.my')),
            hostExitUrl: @json(route('live-classes.manage')),
        };
    </script>
    @vite('resources/js/live-class-room.js')
</x-app-layout>
