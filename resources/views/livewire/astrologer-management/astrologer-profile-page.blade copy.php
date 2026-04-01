<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-body p-4 d-flex flex-column flex-md-row align-items-center gap-4">
                    <div class="flex-shrink-0 text-center">
                        @if($astrologer->getFirstMediaUrl('photo'))
                            <img src="{{ $astrologer->getFirstMediaUrl('photo') }}" alt="{{ $astrologer->name }}" class="rounded-circle border" style="width: 140px; height: 140px; object-fit: cover;">
                        @else
                            <div class="avatar-text avatar-xxl bg-soft-primary text-primary mb-3 mx-auto" style="width: 140px; height: 140px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                                {{ strtoupper(substr($astrologer->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="mt-3">
                            @if($astrologer->kyc_status==='approved')
                                <span class="badge bg-success">KYC: {{ ucfirst($astrologer->kyc_status) }}</span>
                            @elseif($astrologer->kyc_status==='pending')
                                <span class="badge bg-warning">KYC: {{ ucfirst($astrologer->kyc_status) }}</span>
                            @else
                                <span class="badge bg-danger">KYC: {{ ucfirst($astrologer->kyc_status) }}</span>
                            @endif
                            <span class="badge {{ $astrologer->online_status==='online' ? 'bg-success' : 'bg-secondary' }} ms-1">{{ ucfirst($astrologer->online_status) }}</span>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <h2 class="mb-1">{{ $astrologer->display_name ?: $astrologer->name }}</h2>
                        <p class="text-muted mb-2">{{ $astrologer->short_intro }}</p>
                        <div class="mb-2">
                            <span class="me-3"><i class="feather-briefcase me-1"></i>{{ $astrologer->experience }} yrs exp</span>
                            <span class="me-3"><i class="feather-map-pin me-1"></i>{{ $astrologer->city?->name }}, {{ $astrologer->state?->name }}</span>
                            <span><span class="me-1 fw-semibold">Rs.</span>₹{{ $astrologer->rate }}/min</span>
                        </div>
                        <div class="mb-2 text-muted">
                            <i class="feather-navigation me-1"></i>
                            {{ $astrologer->address ?: 'Address not available' }}
                            @if($astrologer->city?->name || $astrologer->state?->name || $astrologer->pin_code)
                                , {{ $astrologer->city?->name }}{{ $astrologer->city?->name && $astrologer->state?->name ? ',' : '' }} {{ $astrologer->state?->name }}{{ $astrologer->pin_code ? ' - ' . $astrologer->pin_code : '' }}
                            @endif
                        </div>
                        <div class="mb-2">
                            <strong>Consultation:</strong> {{ $astrologer->consultation_mode ?: 'N/A' }}
                        </div>
                        <div class="mb-2">
                            <strong>Languages:</strong>
                            @forelse($astrologer->languages as $lang)
                                <span class="badge bg-light text-dark border">{{ $lang->name }}</span>
                            @empty
                                <span class="text-muted small">N/A</span>
                            @endforelse
                        </div>
                        <div class="mb-2">
                            <strong>Skills:</strong>
                            @forelse($astrologer->skills as $skill)
                                <span class="badge bg-info bg-opacity-10 text-white border border-info">{{ $skill->name }}</span>
                            @empty
                                <span class="text-muted small">N/A</span>
                            @endforelse
                        </div>
                        <div class="mb-2">
                            <strong>Email:</strong> {{ $astrologer->user?->email }}<br>
                            <strong>Mobile:</strong> {{ $astrologer->user?->mobile_no }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="card mb-4">
                        <div class="card-header bg-white border-bottom-0">
                            <h5 class="mb-0"><i class="feather-user me-2"></i>About</h5>
                        </div>
                        <div class="card-body">
                            <p>{{ $astrologer->details_bio ?: 'No detailed bio provided.' }}</p>
                        </div>
                    </div>
                    <div class="card mb-4 border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                <div>
                                    <h5 class="mb-1"><i class="feather-clock me-2 text-primary"></i>Availability</h5>
                                    <p class="text-muted small mb-0">Weekly consultation schedule and active time slots.</p>
                                </div>
                                <span class="badge bg-light text-dark border px-3 py-2">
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
                                                        <span class="badge bg-success-subtle text-success border">
                                                            {{ $groupedAvailabilities->get($day)->count() }} slot{{ $groupedAvailabilities->get($day)->count() > 1 ? 's' : '' }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary-subtle text-secondary border">Off</span>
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
                                <span class="badge bg-light text-dark border px-3 py-2">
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
                                                <span class="badge bg-primary-subtle text-primary border px-3 py-2">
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
                                                        <a href="{{ $doc->getUrl() }}" target="_blank" class="btn btn-sm btn-outline-primary px-3">
                                                            <i class="feather-file-text me-1"></i>Certificate
                                                        </a>
                                                    @else
                                                        <span class="badge bg-secondary-subtle text-secondary border px-3 py-2">No Document</span>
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
                                    <span class="badge {{ $astrologer->kyc_status==='approved' ? 'bg-success' : ($astrologer->kyc_status==='pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ ucfirst($astrologer->kyc_status) }}
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <div class="small text-muted text-uppercase fw-semibold mb-1">Aadhar</div>
                                    <div class="fw-semibold text-dark">{{ $astrologer->aadhar_number ?: 'N/A' }}</div>
                                    @if($astrologer->getFirstMediaUrl('aadhar_document'))
                                        <a href="{{ $astrologer->getFirstMediaUrl('aadhar_document') }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2 px-3">
                                            <i class="feather-eye me-1"></i>View Aadhar
                                        </a>
                                    @endif
                                </div>
                                <div>
                                    <div class="small text-muted text-uppercase fw-semibold mb-1">PAN</div>
                                    <div class="fw-semibold text-dark">{{ $astrologer->pan_number ?: 'N/A' }}</div>
                                    @if($astrologer->getFirstMediaUrl('pan_document'))
                                        <a href="{{ $astrologer->getFirstMediaUrl('pan_document') }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2 px-3">
                                            <i class="feather-eye me-1"></i>View PAN
                                        </a>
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
                                        <a href="{{ $astrologer->getFirstMediaUrl('signature') }}" target="_blank" class="btn btn-sm btn-outline-primary px-3">
                                            <i class="feather-eye me-1"></i>View Signature
                                        </a>
                                    </div>
                                @else
                                    <div class="text-center py-3 border rounded-3 bg-white">
                                        <i class="feather-edit-3 text-muted" style="font-size: 2rem;"></i>
                                        <p class="text-muted mt-2 mb-0 small">No signature uploaded.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
