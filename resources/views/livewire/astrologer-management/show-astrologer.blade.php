<div class="nxl-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Astrologer Profile</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('astrologers.list') }}" wire:navigate>Astrologers</a></li>
                <li class="breadcrumb-item">Profile</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('astrologers.edit', $astrologer) }}" wire:navigate class="btn btn-primary">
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
                        @if($astrologer->getFirstMediaUrl('photo'))
                            <img src="{{ $astrologer->getFirstMediaUrl('photo') }}" 
                                 alt="{{ $astrologer->name }}" 
                                 class="rounded-circle mb-3" 
                                 style="width: 120px; height: 120px; object-fit: cover;">
                        @else
                            <div class="avatar-text avatar-xxl bg-soft-primary text-primary mb-3 mx-auto">
                                {{ strtoupper(substr($astrologer->name, 0, 1)) }}
                            </div>
                        @endif
                        
                        <h5 class="mb-1">{{ $astrologer->name }}</h5>
                        <p class="text-muted">{{ $astrologer->experience }} years experience</p>
                        
                        <div class="d-flex gap-2 justify-content-center mb-3">
                            <span class="badge 
                                @if($astrologer->kyc_status === 'approved') bg-success
                                @elseif($astrologer->kyc_status === 'pending') bg-warning
                                @else bg-danger
                                @endif">
                                KYC: {{ ucfirst($astrologer->kyc_status) }}
                            </span>
                            
                            <span class="badge {{ $astrologer->online_status === 'online' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($astrologer->online_status) }}
                            </span>
                        </div>

                        <hr class="my-3">
                        
                        <div class="d-flex justify-content-around">
                            <div>
                                <h4 class="mb-0">{{ $totalBookings }}</h4>
                                <small class="text-muted">Total Bookings</small>
                            </div>
                            <div>
                                <h4 class="mb-0">{{ $completedBookings }}</h4>
                                <small class="text-muted">Completed</small>
                            </div>
                            <div>
                                <h4 class="mb-0">₹{{ number_format($totalEarnings, 2) }}</h4>
                                <small class="text-muted">Earnings</small>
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
                        @if($astrologer->user)
                        <div class="mb-3">
                            <small class="text-muted d-block">Email</small>
                            <strong>{{ $astrologer->user->email }}</strong>
                        </div>
                        <div class="mb-3">
                            <small class="text-muted d-block">Mobile</small>
                            <strong>{{ $astrologer->user->mobile_no }}</strong>
                        </div>
                        @endif
                        <div class="mb-3">
                            <small class="text-muted d-block">Rate</small>
                            <strong>₹{{ $astrologer->rate }}/min</strong>
                        </div>
                    </div>
                </div>

                <!-- Languages & Skills -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Languages & Skills</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <small class="text-muted d-block mb-2">Languages</small>
                            <div class="d-flex flex-wrap gap-1">
                                @forelse($astrologer->languages as $language)
                                    <span class="badge bg-light text-dark border">{{ $language->name }}</span>
                                @empty
                                    <span class="text-muted small">No languages added</span>
                                @endforelse
                            </div>
                        </div>
                        
                        <div>
                            <small class="text-muted d-block mb-2">Skills</small>
                            <div class="d-flex flex-wrap gap-1">
                                @forelse($astrologer->skills as $skill)
                                    <span class="badge bg-info bg-opacity-10 text-white border border-info">{{ $skill->name }}</span>
                                @empty
                                    <span class="text-muted small">No skills added</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Details -->
            <div class="col-lg-8">
                <!-- Availability Schedule -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="feather-clock me-2"></i>Availability Schedule
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($astrologer->availabilities->count() > 0)
                            @php
                                $groupedAvailabilities = $astrologer->availabilities->groupBy('day_of_week');
                            @endphp
                            
                            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                                @if($groupedAvailabilities->has($day))
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-3">
                                            <strong>{{ $day }}</strong>
                                        </div>
                                        <div class="col-md-9">
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach($groupedAvailabilities[$day] as $availability)
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                                        {{ $availability->start_time }} - {{ $availability->end_time }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <p class="text-muted text-center py-3">No availability schedule set</p>
                        @endif
                    </div>
                </div>

                <!-- Education Details -->
                @if($astrologer->education && count($astrologer->education) > 0)
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="feather-book-open me-2"></i>Education
                        </h6>
                    </div>
                    <div class="card-body">
                        @foreach($astrologer->education as $index => $edu)
                            <div class="border rounded p-3 mb-3 bg-light">
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted d-block">Degree</small>
                                        <strong>{{ $edu['degree'] ?? 'N/A' }}</strong>
                                    </div>
                                    <div class="col-md-4">
                                        <small class="text-muted d-block">Institution</small>
                                        <strong>{{ $edu['institution'] ?? 'N/A' }}</strong>
                                    </div>
                                    <div class="col-md-2">
                                        <small class="text-muted d-block">Year</small>
                                        <strong>{{ $edu['year'] ?? 'N/A' }}</strong>
                                    </div>
                                </div>
                                
                                @php
                                    $documents = $astrologer->getMedia('education_documents');
                                    $document = $documents->get($index);
                                @endphp
                                
                                @if($document)
                                    <div class="mt-2">
                                        <a href="{{ $document->getUrl() }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="feather-file-text me-1"></i>View Certificate
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- KYC Documents -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="feather-shield me-2"></i>KYC Documents
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="border rounded p-3 mb-3">
                                    <h6 class="mb-2">
                                        <i class="feather-credit-card text-primary me-2"></i>Aadhar Card
                                    </h6>
                                    @if($astrologer->aadhar_number)
                                        <p class="mb-2"><strong>Number:</strong> {{ $astrologer->aadhar_number }}</p>
                                    @endif
                                    @if($astrologer->getFirstMediaUrl('aadhar_document'))
                                        <a href="{{ $astrologer->getFirstMediaUrl('aadhar_document') }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="feather-eye me-1"></i>View Document
                                        </a>
                                    @else
                                        <span class="text-muted small">No document uploaded</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="border rounded p-3 mb-3">
                                    <h6 class="mb-2">
                                        <i class="feather-credit-card text-primary me-2"></i>PAN Card
                                    </h6>
                                    @if($astrologer->pan_number)
                                        <p class="mb-2"><strong>Number:</strong> {{ strtoupper($astrologer->pan_number) }}</p>
                                    @endif
                                    @if($astrologer->getFirstMediaUrl('pan_document'))
                                        <a href="{{ $astrologer->getFirstMediaUrl('pan_document') }}" 
                                           target="_blank" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="feather-eye me-1"></i>View Document
                                        </a>
                                    @else
                                        <span class="text-muted small">No document uploaded</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Bookings -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="feather-calendar me-2"></i>Recent Bookings
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($astrologer->bookings->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Booking ID</th>
                                            <th>Customer</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($astrologer->bookings->take(10) as $booking)
                                        <tr>
                                            <td>#{{ $booking->id }}</td>
                                            <td>{{ $booking->customer?->name ?? $booking->name ?? 'N/A' }}</td>
                                            <td>{{ $booking->scheduled_at ? \Carbon\Carbon::parse($booking->scheduled_at)->format('M d, Y') : 'N/A' }}</td>
                                            <td>₹{{ number_format(($booking->rate ?? 0) * ($booking->duration ?? 0), 2) }}</td>
                                            <td>
                                                @if($booking->status === 'completed')
                                                    <span class="badge bg-success">Completed</span>
                                                @elseif($booking->status === 'pending')
                                                    <span class="badge bg-warning">Pending</span>
                                                @elseif($booking->status === 'cancelled')
                                                    <span class="badge bg-danger">Cancelled</span>
                                                @else
                                                    <span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted text-center py-3">No bookings yet</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
