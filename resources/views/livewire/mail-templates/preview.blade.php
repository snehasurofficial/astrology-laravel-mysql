<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Preview Template</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('mail-templates.index') }}">Email Templates</a></li>
                <li class="breadcrumb-item">Preview</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <a href="{{ route('mail-templates.index') }}" class="btn btn-light-brand">
                    <i class="feather-arrow-left me-2"></i> Back
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">

            <!-- LEFT SECTION: Preview -->
            <div class="col-lg-8">
                <div class="card stretch stretch-full">
                    <div class="card-body">

                        <!-- Preview JSON -->
                        <div class="mb-3">
                            <label class="form-label">Preview Data (JSON)</label>
                            <textarea wire:model.lazy="dataJson" rows="6" class="form-control"></textarea>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 mb-4">

                            <!-- Render Preview Button -->
                            <button
                                wire:click="renderTemplate"
                                wire:loading.attr="disabled"
                                wire:target="renderTemplate"
                                class="btn btn-secondary d-flex align-items-center gap-1">
                                <!-- Normal State -->
                                <span wire:loading.remove wire:target="renderTemplate">
                                    <i class="feather-refresh-ccw me-1"></i>
                                    Render Preview
                                </span>

                                <!-- Loading State -->
                                <span wire:loading wire:target="renderTemplate">
                                    <span class="spinner-border spinner-border-sm me-1"></span>
                                    Rendering...
                                </span>
                            </button>

                            <!-- Send Test Email Button -->
                            <button
                                wire:click="testSend"
                                wire:loading.attr="disabled"
                                wire:target="testSend"
                                class="btn btn-primary d-flex align-items-center gap-1">
                                <!-- Normal State -->
                                <span wire:loading.remove wire:target="testSend">
                                    <i class="feather-send me-1"></i>
                                    Send Test Email
                                </span>

                                <!-- Loading State -->
                                <span wire:loading wire:target="testSend">
                                    <span class="spinner-border spinner-border-sm me-1"></span>
                                    Sending...
                                </span>
                            </button>

                        </div>


                        <!-- Subject Card -->
                        <div class="card mb-3">
                            <div class="card-header fw-bold">Subject</div>
                            <div class="card-body">
                                {{ $renderedSubject ?: '—' }}
                            </div>
                        </div>

                        <!-- HTML Preview Card -->
                        <div class="card">
                            <div class="card-header fw-bold">HTML Preview</div>
                            <div class="card-body">
                                @if($renderedHtml)
                                {!! $renderedHtml !!}
                                @else
                                <em class="text-muted">No preview yet.</em>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- RIGHT SECTION: Tools -->
            <div class="col-lg-4">
                <div class="card stretch stretch-full">
                    <div class="card-body">

                        <!-- Send To Field -->
                        <h6 class="fw-bold mb-2">Test Send To</h6>
                        <input type="email" wire:model.defer="to" class="form-control mb-3" />
                        @error('to')
                        <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror
                        <p class="text-muted small mb-3">
                            Enter a real inbox address here. The configured sender address is used for the "from" header and is not the mailbox that receives the test email.
                        </p>

                        <!-- Quick Variable Info -->
                        <h6 class="fw-bold mt-3">Quick Variable Examples</h6>
                        <p class="text-muted small">
                            Use JSON like:
                            <code>{"name":"John","company":"Astrologer Raju Maharaj","email":"john@example.com","date":"2025-11-02"}</code>
                        </p>

                        <p class="text-muted small mb-0">
                            Wrapper settings are configured on the template form. Full HTML documents bypass the shared wrapper; body-only templates inherit it automatically.
                        </p>

                        <p class="text-muted small mt-2 mb-0">
                            The master layout can show a global logo, footer social links, and an optional tracking pixel from your env-backed app config.
                        </p>

                        <!-- Insert Sample Button -->
                        <button
                            type="button"
                            class="btn btn-light w-100 mt-2 d-flex justify-content-center align-items-center gap-2"
                            wire:click="loadSample"
                            wire:loading.attr="disabled">
                            <!-- Normal State -->
                            <span wire:loading.remove>
                                <i class="feather-code me-1"></i>
                                Insert Sample Data
                            </span>

                            <!-- Loading State -->
                            <span wire:loading wire:target="loadSample">
                                <span class="spinner-border spinner-border-sm me-1"></span>
                                Loading...
                            </span>
                        </button>


                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
