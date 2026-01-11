<div class="nxl-content">

    <style>
        .ec-section {
            background: #fff;
        }

        .ec-section .ec-section-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .ec-choice-card {
            transition: all .15s ease-in-out;
            cursor: pointer;
        }

        .ec-choice-card:hover {
            border-color: #0d6efd;
            box-shadow: 0 .25rem .75rem rgba(13, 110, 253, .08);
        }

        .ec-choice-card.ec-choice-selected {
            border-color: #0d6efd !important;
            background: rgba(13, 110, 253, .03);
            box-shadow: 0 .25rem .75rem rgba(13, 110, 253, .10);
        }
    </style>

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Create Email Campaign</h5>
            </div>
            <ul class="breadcrumb ms-3">
                <li class="breadcrumb-item"><a href="{{ route('campaigns.index') }}" wire:navigate>Email Campaigns</a></li>
                <li class="breadcrumb-item">Create</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">

                <div class="card stretch stretch-full">
                    <div class="card-body p-4">

                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-3 mb-4">
                            <div>
                                <h6 class="fw-bold mb-1">Create a campaign & schedule delivery</h6>
                                <p class="text-muted mb-0">Use HTML content and template variables to personalize messages.</p>
                            </div>
                            <div class="text-muted small">
                                <span class="badge bg-light text-dark border">Tips</span>
                                Keep subjects short, and test with a small segment.
                            </div>
                        </div>

                        <!-- GLOBAL ERRORS -->
                        @if ($errors->any())
                            <div class="alert alert-danger d-flex gap-2 align-items-start">
                                <i class="feather-alert-triangle mt-1"></i>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form wire:submit.prevent="schedule">

                            <!-- Campaign Details -->
                            <div class="ec-section border rounded-3 p-4 mb-4">
                                <div class="ec-section-title mb-3">
                                    <div>
                                        <h6 class="fw-semibold mb-0"><i class="feather-edit-3 me-2"></i>Campaign Details</h6>
                                        <small class="text-muted">Name, subject, and email HTML content.</small>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <!-- Campaign Name -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Campaign Name <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="feather-tag"></i></span>
                                            <input
                                                type="text"
                                                wire:model.defer="name"
                                                class="form-control"
                                                placeholder="e.g. Summer Sale 2026"
                                            >
                                        </div>
                                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                                        <div class="form-text">Internal name for tracking and reporting.</div>
                                    </div>

                                    <!-- Subject -->
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Email Subject <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="feather-mail"></i></span>
                                            <input
                                                type="text"
                                                wire:model.defer="subject"
                                                class="form-control"
                                                placeholder="e.g. Get 50% Off – Limited Time!"
                                            >
                                        </div>
                                        @error('subject') <small class="text-danger">{{ $message }}</small> @enderror
                                        <div class="form-text">Displayed in the recipient’s inbox.</div>
                                    </div>

                                    <!-- Content -->
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Email Content (HTML) <span class="text-danger">*</span></label>
                                        <textarea
                                            wire:model.defer="content"
                                            rows="12"
                                            class="form-control font-monospace"
                                            placeholder="<h1>Hello @{{name}}</h1><p>Your email content here...</p>"
                                        ></textarea>
                                        @error('content') <small class="text-danger">{{ $message }}</small> @enderror
                                        <small class="text-muted d-block mt-2">
                                            Available variables:
                                            <code>@{{name}}</code>, <code>@{{email}}</code>
                                            <span class="mx-2">•</span>
                                            Tip: Keep CSS inline for better email client support.
                                        </small>
                                    </div>
                                </div>
                            </div>

                            <!-- Recipients -->
                            <div class="ec-section border rounded-3 p-4 mb-4">
                                <div class="ec-section-title mb-3">
                                    <div>
                                        <h6 class="fw-semibold mb-0"><i class="feather-users me-2"></i>Recipients</h6>
                                        <small class="text-muted">Choose who should receive this campaign.</small>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <!-- All Subscribers -->
                                    <div class="col-md-6">
                                        <div class="ec-choice-card p-3 border rounded-3 h-100 {{ $recipientType === 'all' ? 'ec-choice-selected' : '' }}">
                                            <div class="form-check mb-0">
                                            <input
                                                type="radio"
                                                wire:model.live="recipientType"
                                                value="all"
                                                class="form-check-input"
                                                id="recipientAll"
                                            >
                                            <label class="form-check-label w-100" for="recipientAll">
                                                <div class="d-flex align-items-start justify-content-between">
                                                    <div>
                                                        <strong>All Active Subscribers</strong>
                                                        <p class="text-muted small mb-0">Send to everyone in your list</p>
                                                    </div>
                                                    <span class="badge bg-light text-dark border">Recommended</span>
                                                </div>
                                            </label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- By Tags -->
                                    <div class="col-md-6">
                                        <div class="ec-choice-card p-3 border rounded-3 h-100 {{ $recipientType === 'tags' ? 'ec-choice-selected' : '' }}">
                                            <div class="form-check mb-0">
                                            <input
                                                type="radio"
                                                wire:model.live="recipientType"
                                                value="tags"
                                                class="form-check-input"
                                                id="recipientTags"
                                            >
                                            <label class="form-check-label w-100" for="recipientTags">
                                                <strong>By Tags</strong>
                                                <p class="text-muted small mb-0">Send to a segment using tags</p>
                                            </label>
                                            </div>
                                        </div>
                                    </div>

                                    @if($recipientType === 'tags')
                                        <div class="col-md-12">
                                            <div class="p-3 bg-light border rounded-3">
                                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                    <label class="form-label fw-semibold mb-0">Select Tags</label>
                                                    <small class="text-muted">Pick one or more tags</small>
                                                </div>

                                                <div class="d-flex flex-wrap gap-2 mt-3">
                                                    @forelse($availableTags as $tag)
                                                        <input
                                                            type="checkbox"
                                                            wire:model="selectedTags"
                                                            value="{{ $tag }}"
                                                            class="btn-check"
                                                            id="tag-{{ $loop->index }}"
                                                        >
                                                        <label class="btn btn-outline-primary btn-sm" for="tag-{{ $loop->index }}">
                                                            <i class="feather-hash me-1"></i>{{ $tag }}
                                                        </label>
                                                    @empty
                                                        <small class="text-muted">No tags available</small>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Schedule -->
                            <div class="ec-section border rounded-3 p-4 mb-4">
                                <div class="ec-section-title mb-3">
                                    <div>
                                        <h6 class="fw-semibold mb-0"><i class="feather-calendar me-2"></i>Schedule</h6>
                                        <small class="text-muted">Send now or schedule for later.</small>
                                    </div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Send At (Optional)</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="feather-clock"></i></span>
                                            <input
                                                type="datetime-local"
                                                wire:model.defer="scheduled_at"
                                                class="form-control"
                                            >
                                        </div>
                                        <small class="text-muted">Leave empty to send immediately. Timezone: {{ config('app.timezone') }}</small>
                                        @error('scheduled_at') <small class="text-danger d-block">{{ $message }}</small> @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('campaigns.index') }}" wire:navigate class="btn btn-light">
                                    Cancel
                                </a>
                                <button
                                    type="button"
                                    wire:click="saveDraft"
                                    class="btn btn-secondary"
                                    wire:loading.attr="disabled"
                                    wire:target="saveDraft"
                                >
                                    <span wire:loading wire:target="saveDraft" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                    <i wire:loading.remove wire:target="saveDraft" class="feather-save me-2"></i>
                                    Save as Draft
                                </button>
                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                    wire:loading.attr="disabled"
                                    wire:target="schedule"
                                >
                                    <span wire:loading wire:target="schedule" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                    <i wire:loading.remove wire:target="schedule" class="feather-send me-2"></i>
                                    Schedule Campaign
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
