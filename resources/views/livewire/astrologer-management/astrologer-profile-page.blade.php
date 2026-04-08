<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 mb-4 overflow-hidden">
                <div class="p-4 p-md-5" style="background: linear-gradient(135deg, #f8fafc 0%, #eef6ff 55%, #fdfdfd 100%);">
                    <div class="d-flex flex-column flex-md-row align-items-start gap-4">
                        <div class="flex-shrink-0 text-center">
                            @if($astrologer->getFirstMediaUrl('photo'))
                                <img src="{{ $astrologer->getFirstMediaUrl('photo') }}" alt="{{ $astrologer->name }}" class="border border-4 border-white shadow-sm" style="width: 170px; height: 170px; object-fit: contain;">
                            @else
                                <div class="avatar-text avatar-xxl bg-white text-primary border border-4 border-white shadow-sm mx-auto" style="width: 170px; height: 170px; display: flex; align-items: center; justify-content: center; font-size: 3.2rem; font-weight: 700;">
                                    {{ strtoupper(substr($astrologer->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="mt-3 d-flex flex-wrap justify-content-center gap-2">
                                @if($astrologer->kyc_status==='approved')
                                    <span class="badge  bg-success px-3 py-2">KYC: {{ ucfirst($astrologer->kyc_status) }}</span>
                                @elseif($astrologer->kyc_status==='pending')
                                    <span class="badge  bg-warning text-dark px-3 py-2">KYC: {{ ucfirst($astrologer->kyc_status) }}</span>
                                @else
                                    <span class="badge  bg-danger px-3 py-2">KYC: {{ ucfirst($astrologer->kyc_status) }}</span>
                                @endif
                                <span class="badge  {{ $astrologer->online_status==='online' ? 'bg-success' : 'bg-secondary' }} px-3 py-2">{{ ucfirst($astrologer->online_status) }}</span>
                            </div>
                        </div>

                        <div class="flex-grow-1 w-100">
                            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-start gap-3 mb-3">
                                <div>
                                    <h2 class="mb-1 fw-bold">{{ $astrologer->display_name ?: $astrologer->name }}</h2>
                                    <p class="text-muted mb-0 fs-6">{{ $astrologer->short_intro ?: 'Professional astrologer profile' }}</p>
                                </div>
                                <div class="d-flex flex-column align-items-stretch gap-3">
                                    <div class="border rounded-3 bg-white px-4 py-3 shadow-sm">
                                        <div class="small text-muted text-uppercase fw-semibold mb-1">Consultation Rate</div>
                                        <div class="fs-4 fw-bold text-dark">₹{{ $astrologer->rate }}<span class="fs-6 text-muted fw-normal">/min</span></div>
                                    </div>
                                    @if(auth()->check() && auth()->user()->hasAnyRole(['admin', 'Super Admin']) && $this->canModerateProfile())
                                        <div class="d-flex flex-wrap gap-2 justify-content-xl-end">
                                            <button type="button" class="btn btn-success btn-sm px-3" wire:click="openModerationModal('approve')">
                                                <i class="feather-check-circle me-1"></i>Approve
                                            </button>
                                            <button type="button" class="btn btn-outline-danger btn-sm px-3" wire:click="openModerationModal('reject')">
                                                <i class="feather-x-circle me-1"></i>Reject / Request Changes
                                            </button>
                                        </div>
                                    @elseif(auth()->check() && auth()->user()->hasAnyRole(['admin', 'Super Admin']))
                                        <div class="border rounded-3 bg-light px-3 py-2 text-muted small text-center">
                                            Moderation is closed for this profile because KYC is already {{ $astrologer->kyc_status }}.
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge  bg-white text-dark border px-3 py-2"><i class="feather-briefcase me-1 text-primary"></i>{{ $astrologer->experience }} yrs exp</span>
                                <span class="badge  bg-white text-dark border px-3 py-2"><i class="feather-map-pin me-1 text-primary"></i>{{ $astrologer->city?->name ?: 'City N/A' }}, {{ $astrologer->state?->name ?: 'State N/A' }}</span>
                                <span class="badge  bg-white text-dark border px-3 py-2"><i class="feather-message-circle me-1 text-primary"></i>{{ $astrologer->consultation_mode ?: 'Consultation N/A' }}</span>
                            </div>

                            <div class="border rounded-3 bg-white p-3 mb-3 shadow-sm">
                                <div class="small text-muted text-uppercase fw-semibold mb-1">Address</div>
                                <div class="text-dark">
                                    {{ $astrologer->address ?: 'Address not available' }}
                                    @if($astrologer->city?->name || $astrologer->state?->name || $astrologer->pin_code)
                                        , {{ $astrologer->city?->name }}{{ $astrologer->city?->name && $astrologer->state?->name ? ',' : '' }} {{ $astrologer->state?->name }}{{ $astrologer->pin_code ? ' - ' . $astrologer->pin_code : '' }}
                                    @endif
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-lg-6">
                                    <div class="border rounded-3 bg-white p-3 h-100 shadow-sm">
                                        <div class="small text-muted text-uppercase fw-semibold mb-2">Languages</div>
                                        <div class="d-flex flex-wrap gap-2">
                                            @forelse($astrologer->languages as $lang)
                                                <span class="badge  bg-light text-dark border px-3 py-2">{{ $lang->name }}</span>
                                            @empty
                                                <span class="text-muted small">N/A</span>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="border rounded-3 bg-white p-3 h-100 shadow-sm">
                                        <div class="small text-muted text-uppercase fw-semibold mb-2">Skills</div>
                                        <div class="d-flex flex-wrap gap-2">
                                            @forelse($astrologer->skills as $skill)
                                                <span class="badge  bg-info bg-opacity-10 text-dark border border-info px-3 py-2">{{ $skill->name }}</span>
                                            @empty
                                                <span class="text-muted small">N/A</span>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="border rounded-3 bg-white p-3 shadow-sm">
                                        <div class="small text-muted text-uppercase fw-semibold mb-2">Contact</div>
                                        <div class="row g-2">
                                            <div class="col-md-6"><span class="text-muted">Email:</span> <span class="fw-semibold text-dark">{{ $astrologer->user?->email ?: 'N/A' }}</span></div>
                                            <div class="col-md-6"><span class="text-muted">Mobile:</span> <span class="fw-semibold text-dark">{{ $astrologer->user?->mobile_no ?: 'N/A' }}</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <h5 class="mb-1"><i class="feather-user me-2 text-primary"></i>About</h5>
                                    <p class="text-muted small mb-0">Profile overview, personal introduction, and professional summary.</p>
                                </div>
                                <span class="badge  bg-light text-dark border px-3 py-2">Overview</span>
                            </div>
                        </div>
                        <div class="card-body">
                            @if(!empty($astrologer->details_bio))
                                <div class="border rounded-3 bg-light-subtle p-4 p-md-4">
                                    <div class="small text-muted text-uppercase fw-semibold mb-2">Biography</div>
                                    <p class="mb-0 text-dark lh-lg">{{ $astrologer->details_bio }}</p>
                                </div>
                            @else
                                <div class="text-center py-4 px-3 border rounded-3 bg-light-subtle">
                                    <div class="mb-2">
                                        <i class="feather-user text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                    <h6 class="mb-1">No profile summary available</h6>
                                    <p class="text-muted mb-0 small">This astrologer has not added a detailed introduction yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <h5 class="mb-1"><i class="feather-clock me-2 text-primary"></i>Availability</h5>
                                    <p class="text-muted small mb-0">Weekly consultation schedule and active time slots.</p>
                                </div>
                                <span class="badge  bg-light text-dark border px-3 py-2">
                                    {{ $astrologer->availabilities->count() }} Slots
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            @php
                                $availabilityDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                                $groupedAvailabilities = $astrologer->availabilities->groupBy('day');
                            @endphp

                            @if($astrologer->availabilities->isNotEmpty())
                                <div class="row g-3">
                                    @foreach($availabilityDays as $day)
                                        <div class="col-md-6 col-xl-4">
                                            <div class="border rounded-3 h-100 p-3 bg-light-subtle">
                                                <div class="d-flex align-items-center justify-content-between mb-3">
                                                    <h6 class="mb-0 fw-bold text-dark">{{ $day }}</h6>
                                                    @if($groupedAvailabilities->has($day))
                                                        <span class="badge  bg-success-subtle text-success border px-3 py-2">
                                                            {{ $groupedAvailabilities->get($day)->count() }} slot{{ $groupedAvailabilities->get($day)->count() > 1 ? 's' : '' }}
                                                        </span>
                                                    @else
                                                        <span class="badge  bg-secondary-subtle text-secondary border px-3 py-2">Off</span>
                                                    @endif
                                                </div>

                                                @if($groupedAvailabilities->has($day))
                                                    <div class="d-flex flex-column gap-2">
                                                        @foreach($groupedAvailabilities->get($day) as $slot)
                                                            <div class="d-flex align-items-center justify-content-between px-3 py-2 bg-white border rounded-3">
                                                                <span class="text-muted small">Available</span>
                                                                <span class="fw-semibold text-dark">{{ date('g:i A', strtotime($slot->from_time)) }} - {{ date('g:i A', strtotime($slot->to_time)) }}</span>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="text-muted small">No consultation slots available for this day.</div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4 px-3 border rounded-3 bg-light-subtle">
                                    <div class="mb-2">
                                        <i class="feather-clock text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                    <h6 class="mb-1">No availability added</h6>
                                    <p class="text-muted mb-0 small">This astrologer has not added a consultation schedule yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    @php
                        $educationItems = is_array($astrologer->education) ? $astrologer->education : [];
                        $educationDocuments = $astrologer->getMedia('education_documents');
                    @endphp
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <h5 class="mb-1"><i class="feather-book-open me-2 text-primary"></i>Education</h5>
                                    <p class="text-muted small mb-0">Academic background and supporting credentials.</p>
                                </div>
                                <span class="badge  bg-light text-dark border px-3 py-2">
                                    {{ count($educationItems) }} Records
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            @if(!empty($educationItems))
                                <div class="d-flex flex-column gap-3">
                                    @foreach($educationItems as $i => $edu)
                                        @php $doc = $educationDocuments->get($i); @endphp
                                        <div class="border rounded-3 p-3 p-md-4 bg-light-subtle">
                                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                                                <div>
                                                    <h6 class="mb-1 fw-bold text-dark">{{ $edu['degree'] ?? 'N/A' }}</h6>
                                                    <div class="text-muted">{{ $edu['institution'] ?? 'N/A' }}</div>
                                                </div>
                                                <span class="badge  bg-primary-subtle text-primary border px-3 py-2">
                                                    {{ $edu['year'] ?? 'N/A' }}
                                                </span>
                                            </div>

                                            <div class="row g-3 align-items-center">
                                                <div class="col-md-8">
                                                    <div class="small text-muted text-uppercase fw-semibold mb-1">Qualification Summary</div>
                                                    <div class="text-dark">
                                                        {{ $edu['degree'] ?? 'N/A' }} from {{ $edu['institution'] ?? 'N/A' }}
                                                    </div>
                                                </div>
                                                <div class="col-md-4 text-md-end">
                                                    @if($doc)
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-outline-primary px-3"
                                                            onclick="openDocumentPreviewModal(@js($doc->getUrl()), 'Education Certificate')"
                                                        >
                                                            <i class="feather-file-text me-1"></i>Certificate
                                                        </button>
                                                    @else
                                                        <span class="badge  bg-secondary-subtle text-secondary border px-3 py-2">No Document</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-4 px-3 border rounded-3 bg-light-subtle">
                                    <div class="mb-2">
                                        <i class="feather-book-open text-muted" style="font-size: 2rem;"></i>
                                    </div>
                                    <h6 class="mb-1">No education details available</h6>
                                    <p class="text-muted mb-0 small">This astrologer has not added academic background yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <div>
                                <h5 class="mb-1"><i class="feather-shield me-2 text-primary"></i>Verification & Payout</h5>
                                <p class="text-muted small mb-0">Identity documents, payout details, and signature.</p>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column gap-4">
                            <div class="border rounded-3 p-3 bg-light-subtle">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="mb-0 fw-bold">KYC Details</h6>
                                    <span class="badge  px-3 py-2 {{ $astrologer->kyc_status==='approved' ? 'bg-success' : ($astrologer->kyc_status==='pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ ucfirst($astrologer->kyc_status) }}
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <div class="small text-muted text-uppercase fw-semibold mb-1">Aadhar</div>
                                    <div class="fw-semibold text-dark">{{ $astrologer->aadhar_number ?: 'N/A' }}</div>
                                    @if($astrologer->getFirstMediaUrl('aadhar_document'))
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary mt-2 px-3"
                                            onclick="openDocumentPreviewModal(@js($astrologer->getFirstMediaUrl('aadhar_document')), 'Aadhar Document')"
                                        >
                                            <i class="feather-eye me-1"></i>View Aadhar
                                        </button>
                                    @endif
                                </div>
                                <div>
                                    <div class="small text-muted text-uppercase fw-semibold mb-1">PAN</div>
                                    <div class="fw-semibold text-dark">{{ $astrologer->pan_number ?: 'N/A' }}</div>
                                    @if($astrologer->getFirstMediaUrl('pan_document'))
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary mt-2 px-3"
                                            onclick="openDocumentPreviewModal(@js($astrologer->getFirstMediaUrl('pan_document')), 'PAN Document')"
                                        >
                                            <i class="feather-eye me-1"></i>View PAN
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <div class="border rounded-3 p-3 bg-light-subtle">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="mb-0 fw-bold">Bank Details</h6>
                                    <i class="feather-credit-card text-primary"></i>
                                </div>
                                <div class="d-flex flex-column gap-2 small">
                                    <div><span class="text-muted">Account Holder:</span> <span class="fw-semibold text-dark">{{ $astrologer->ac_holder_name ?: 'N/A' }}</span></div>
                                    <div><span class="text-muted">Bank:</span> <span class="fw-semibold text-dark">{{ $astrologer->bank_name ?: 'N/A' }}</span></div>
                                    <div><span class="text-muted">Account #:</span> <span class="fw-semibold text-dark">{{ $astrologer->ac_number ?: 'N/A' }}</span></div>
                                    <div><span class="text-muted">IFSC:</span> <span class="fw-semibold text-dark">{{ $astrologer->ifsc_code ?: 'N/A' }}</span></div>
                                    <div><span class="text-muted">Branch:</span> <span class="fw-semibold text-dark">{{ $astrologer->branch_name ?: 'N/A' }}</span></div>
                                    <div><span class="text-muted">UPI ID:</span> <span class="fw-semibold text-dark">{{ $astrologer->upi_id ?: 'N/A' }}</span></div>
                                </div>
                            </div>

                            <div class="border rounded-3 p-3 bg-light-subtle">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="mb-0 fw-bold">Signature</h6>
                                    <i class="feather-edit-3 text-primary"></i>
                                </div>
                                @if($astrologer->getFirstMediaUrl('signature'))
                                    <div class="text-center">
                                        <div class="border rounded-3 bg-white p-3 mb-3">
                                            <img
                                                src="{{ $astrologer->getFirstMediaUrl('signature') }}"
                                                alt="{{ $astrologer->name }} signature"
                                                class="img-fluid"
                                                style="max-height: 140px; object-fit: contain;"
                                            >
                                        </div>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary px-3"
                                            onclick="openDocumentPreviewModal(@js($astrologer->getFirstMediaUrl('signature')), 'Signature')"
                                        >
                                            <i class="feather-eye me-1"></i>View Signature
                                        </button>
                                    </div>
                                @else
                                    <div class="text-center py-3 border rounded-3 bg-white">
                                        <i class="feather-edit-3 text-muted" style="font-size: 2rem;"></i>
                                        <p class="text-muted mt-2 mb-0 small">No signature uploaded.</p>
                                    </div>
                                @endif
                            </div>

                            @if(auth()->check() && auth()->user()->hasAnyRole(['admin', 'Super Admin']))
                                <div class="border rounded-3 p-3 bg-light-subtle">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <h6 class="mb-0 fw-bold">Moderation History</h6>
                                        <i class="feather-clock text-primary"></i>
                                    </div>

                                    @if($astrologer->moderationHistories->isNotEmpty())
                                        <div class="d-flex flex-column gap-3">
                                            @foreach($astrologer->moderationHistories as $history)
                                                <div class="border rounded-3 bg-white p-3">
                                                    <div class="d-flex align-items-start justify-content-between gap-2 mb-2 flex-wrap">
                                                        <div>
                                                            <div class="fw-semibold text-dark">
                                                                {{ ucfirst($history->action) }}
                                                                <span class="text-muted fw-normal">{{ $history->old_status ? ucfirst($history->old_status) : 'N/A' }} -> {{ ucfirst($history->new_status) }}</span>
                                                            </div>
                                                            <div class="small text-muted">
                                                                {{ $history->changedBy?->full_name ?: 'System' }}
                                                                @if($history->changed_role)
                                                                    · {{ $history->changed_role }}
                                                                @endif
                                                                · {{ $history->created_at?->format('d M Y, h:i A') }}
                                                            </div>
                                                        </div>
                                                        <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                                                            <span class="badge {{ $history->action === 'approve' ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                                                                {{ ucfirst($history->action) }}
                                                            </span>
                                                            <button
                                                                type="button"
                                                                class="btn btn-sm btn-outline-primary px-3"
                                                                wire:click="resendModerationEmail({{ $history->id }})"
                                                                wire:loading.attr="disabled"
                                                                wire:target="resendModerationEmail({{ $history->id }})"
                                                            >
                                                                <span wire:loading.remove wire:target="resendModerationEmail({{ $history->id }})">
                                                                    <i class="feather-mail me-1"></i>Resend Email
                                                                </span>
                                                                <span wire:loading wire:target="resendModerationEmail({{ $history->id }})">
                                                                    <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                                                    Sending...
                                                                </span>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    @if(!empty($history->issue_fields))
                                                        <div class="mb-2">
                                                            <div class="small text-muted text-uppercase fw-semibold mb-1">Issue Fields</div>
                                                            <div class="d-flex flex-wrap gap-2">
                                                                @foreach($history->issue_fields as $field)
                                                                    <span class="badge bg-light text-dark border px-3 py-2">
                                                                        {{ $issueFieldOptions[$field] ?? $field }}
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif

                                                    @if($history->moderation_note)
                                                        <div>
                                                            <div class="small text-muted text-uppercase fw-semibold mb-1">Admin Note</div>
                                                            <div class="small text-dark">{{ $history->moderation_note }}</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="text-center py-3 border rounded-3 bg-white">
                                            <i class="feather-clock text-muted" style="font-size: 1.75rem;"></i>
                                            <p class="text-muted mt-2 mb-0 small">No moderation history recorded yet.</p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div
                id="documentPreviewModal"
                style="display:none; background:rgba(0,0,0,0.5);"
                class="modal position-fixed top-0 start-0 w-100 h-100 p-3"
                tabindex="-1"
                data-bs-backdrop="static"
                data-bs-keyboard="false"
                aria-modal="true"
                role="dialog"
            >
                <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-white">
                            <div>
                                <h5 class="modal-title" id="documentPreviewTitle">Document Preview</h5>
                                <p class="text-muted small mb-0">Previewing selected file</p>
                            </div>
                            <button type="button" class="btn-close" onclick="closeDocumentPreviewModal()"></button>
                        </div>
                        <div class="modal-body text-center bg-light" style="min-height: 70vh;">
                            <div id="documentPreviewEmpty" class="d-flex align-items-center justify-content-center h-100 text-muted">
                                No document available.
                            </div>
                            <iframe id="documentPreviewFrame" src="" width="100%" height="600px" class="border rounded bg-white d-none"></iframe>
                            <img id="documentPreviewImage" src="" alt="Document Preview" class="img-fluid rounded border bg-white shadow-sm d-none" style="max-height: 600px; object-fit: contain;">
                        </div>
                    </div>
                </div>
            </div>

            @if($showModerationModal)
                <div class="modal fade show d-block" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" aria-modal="true" role="dialog" style="background:rgba(0,0,0,0.5);">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-header bg-white">
                                <div>
                                    <h5 class="modal-title mb-1">
                                        {{ $moderationAction === 'approve' ? 'Approve Astrologer Profile' : 'Reject / Request Changes' }}
                                    </h5>
                                    <p class="text-muted small mb-0">
                                        {{ $moderationAction === 'approve'
                                            ? 'This will approve the astrologer profile and notify the astrologer.'
                                            : 'Select the fields that require changes and notify the astrologer with actionable feedback.' }}
                                    </p>
                                </div>
                                <button type="button" class="btn-close" wire:click="closeModerationModal"></button>
                            </div>
                            <div class="modal-body bg-light">
                                @if($moderationAction === 'approve')
                                    <div class="border rounded-3 bg-white p-4">
                                        <div class="d-flex align-items-start gap-3">
                                            <div class="text-success fs-3">
                                                <i class="feather-check-circle"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-1">Confirm approval</h6>
                                                <p class="text-muted mb-0 small">
                                                    The profile status will be set to approved and the astrologer will receive a notification that their KYC and profile details were accepted.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="border rounded-3 bg-white p-4 mb-3">
                                        <div class="small text-muted text-uppercase fw-semibold mb-3">Fields To Modify</div>
                                        <div class="row g-2">
                                            @foreach($issueFieldOptions as $fieldKey => $fieldLabel)
                                                <div class="col-md-6">
                                                    <label class="d-flex align-items-center gap-2 border rounded-3 px-3 py-2 bg-light-subtle h-100">
                                                        <input type="checkbox" wire:model="selectedIssueFields" value="{{ $fieldKey }}" class="form-check-input mt-0">
                                                        <span class="small text-dark">{{ $fieldLabel }}</span>
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                        @error('selectedIssueFields')
                                            <div class="text-danger small mt-2">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="border rounded-3 bg-white p-4">
                                        <label class="form-label small text-muted text-uppercase fw-semibold">Additional Note</label>
                                        <textarea
                                            wire:model.defer="moderationNote"
                                            class="form-control"
                                            rows="4"
                                            placeholder="Add any extra instructions for the astrologer about what needs to be corrected."
                                        ></textarea>
                                    </div>
                                @endif
                            </div>
                            <div class="modal-footer bg-white">
                                <button type="button" class="btn btn-light" wire:click="closeModerationModal">Cancel</button>
                                <button
                                    type="button"
                                    class="btn {{ $moderationAction === 'approve' ? 'btn-success' : 'btn-danger' }}"
                                    wire:click="submitModeration"
                                    wire:loading.attr="disabled"
                                    wire:target="submitModeration"
                                >
                                    <span wire:loading.remove wire:target="submitModeration">
                                        {{ $moderationAction === 'approve' ? 'Confirm Approval' : 'Send Rejection Notice' }}
                                    </span>
                                    <span wire:loading wire:target="submitModeration">
                                        <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                                        {{ $moderationAction === 'approve' ? 'Approving...' : 'Sending...' }}
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('documentPreviewModal');
        const title = document.getElementById('documentPreviewTitle');
        const frame = document.getElementById('documentPreviewFrame');
        const image = document.getElementById('documentPreviewImage');
        const empty = document.getElementById('documentPreviewEmpty');

        if (!modal || !title || !frame || !image || !empty || window.openDocumentPreviewModal) {
            return;
        }

        const resetPreview = function () {
            frame.src = '';
            image.src = '';
            image.alt = 'Document Preview';
            frame.classList.add('d-none');
            image.classList.add('d-none');
            empty.classList.remove('d-none');
            title.textContent = 'Document Preview';
        };

        window.openDocumentPreviewModal = function (url, documentTitle) {
            resetPreview();

            title.textContent = documentTitle || 'Document Preview';

            if (!url) {
                modal.style.display = 'block';
                document.body.classList.add('overflow-hidden');
                return;
            }

            const normalizedUrl = String(url);
            const isPdf = normalizedUrl.split('?')[0].toLowerCase().endsWith('.pdf');

            empty.classList.add('d-none');

            if (isPdf) {
                frame.src = normalizedUrl;
                frame.classList.remove('d-none');
            } else {
                image.src = normalizedUrl;
                image.alt = documentTitle || 'Document Preview';
                image.classList.remove('d-none');
            }

            modal.style.display = 'block';
            document.body.classList.add('overflow-hidden');
        };

        window.closeDocumentPreviewModal = function () {
            modal.style.display = 'none';
            document.body.classList.remove('overflow-hidden');
            resetPreview();
        };

    })();
</script>
