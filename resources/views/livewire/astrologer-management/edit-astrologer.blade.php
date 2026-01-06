<div class="nxl-content">

    <!-- ================= PAGE HEADER ================= -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Edit Astrologer</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" wire:navigate>Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('astrologers.list') }}" wire:navigate>Astrologers</a>
                </li>
                <li class="breadcrumb-item">Edit</li>
            </ul>
        </div>
    </div>
    <!-- ================= END PAGE HEADER ================= -->


    <!-- ================= MAIN CONTENT ================= -->
    <div class="main-content">
        <div class="row justify-content-center">
            <div class="col-lg-9 col-xl-12">
                <form wire:submit.prevent="save" x-data="{ activeTab: 'account-tab' }">

                    <div class="card shadow-sm">
                        <div class="card-header bg-white">
                            <ul class="nav nav-tabs nav-tabs-custom border-0" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link"
                                       :class="{ 'active': activeTab === 'account-tab' }"
                                       @click.prevent="activeTab = 'account-tab'"
                                       href="#account-tab"
                                       role="tab">
                                        <i class="feather-user me-2"></i>Account Details
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link"
                                       :class="{ 'active': activeTab === 'profile-tab' }"
                                       @click.prevent="activeTab = 'profile-tab'"
                                       href="#profile-tab"
                                       role="tab">
                                        <i class="feather-briefcase me-2"></i>Profile Details
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link"
                                       :class="{ 'active': activeTab === 'skills-tab' }"
                                       @click.prevent="activeTab = 'skills-tab'"
                                       href="#skills-tab"
                                       role="tab">
                                        <i class="feather-award me-2"></i>Skills & Education
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link"
                                       :class="{ 'active': activeTab === 'kyc-tab' }"
                                       @click.prevent="activeTab = 'kyc-tab'"
                                       href="#kyc-tab"
                                       role="tab">
                                        <i class="feather-shield me-2"></i>KYC Verification
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link"
                                       :class="{ 'active': activeTab === 'photo-tab' }"
                                       @click.prevent="activeTab = 'photo-tab'"
                                       href="#photo-tab"
                                       role="tab">
                                        <i class="feather-image me-2"></i>Profile Photo
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body">

                                <!-- ================= ACCOUNT TAB ================= -->
                                <div x-show="activeTab === 'account-tab'" id="account-tab">
                                    <div class="mb-4">
                                        <h6 class="fw-semibold mb-1">User Account Details</h6>
                                        <small class="text-muted">Login & contact information</small>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label required">First Name</label>
                                            <input type="text" class="form-control" wire:model.defer="first_name" placeholder="Enter first name">
                                            @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label required">Last Name</label>
                                            <input type="text" class="form-control" wire:model.defer="last_name" placeholder="Enter last name">
                                            @error('last_name') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label required">Email Address</label>
                                            <input type="email" class="form-control" wire:model.defer="email" placeholder="email@example.com">
                                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label required">Mobile Number</label>
                                            <input type="tel" class="form-control" wire:model.defer="mobile_no" placeholder="Enter 10 digit mobile number" maxlength="10" pattern="[0-9]{10}">
                                            @error('mobile_no') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- ================= PROFILE TAB ================= -->
                                <div x-show="activeTab === 'profile-tab'" id="profile-tab">
                                    <div class="mb-4">
                                        <h6 class="fw-semibold mb-1">Profile Details</h6>
                                        <small class="text-muted">Professional information & pricing</small>
                                    </div>
                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label">Experience (Years)</label>
                                            <input type="number" class="form-control" wire:model.defer="experience" min="0" placeholder="0">
                                            @error('experience') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Rate (₹ / min)</label>
                                            <input type="number" class="form-control" wire:model.defer="rate" step="0.01" placeholder="0">
                                            @error('rate') <small class="text-danger">{{ $message }}</small> @enderror
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label d-block mb-2">Languages</label>
                                            <div class="border rounded p-2 bg-light" style="max-height: 180px; overflow-y: auto;">
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach($languageOptions as $language)
                                                        <label class="language-chip" style="cursor: pointer;">
                                                            <input type="checkbox"
                                                                   wire:model.defer="languages"
                                                                   value="{{ $language->id }}"
                                                                   class="d-none language-checkbox">
                                                            <span class="badge language-badge"
                                                                  style="font-size: 0.75rem; padding: 0.35rem 0.65rem; transition: all 0.2s ease;">
                                                                <i class="feather-check" style="font-size: 0.7rem; margin-right: 0.2rem; display: none;"></i>
                                                                {{ $language->name }}
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                            @error('languages') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                                        </div>


                                  <div class="col-12">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold">
                <i class="feather-clock me-1"></i> Availability
            </h6>

            <button type="button"
                    class="btn btn-sm btn-outline-primary"
                    wire:click="addAvailabilityRow">
                <i class="feather-plus"></i> Add Day
            </button>
        </div>

        <div class="card-body">

            @foreach($availabilities as $index => $row)
                <div class="row g-2 align-items-end mb-3 border rounded p-2 bg-light"
                     wire:key="availability-row-{{ $index }}">
                    
                    {{-- Slot List --}}
                    @if(!empty($row['slots']))
                        <div class="col-12 mt-2">
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($row['slots'] as $sIndex => $slot)
                                    <span class="badge bg-secondary d-flex align-items-center gap-2">
                                        {{ $slot['from'] }} – {{ $slot['to'] }}
                                        <i class="feather-x cursor-pointer"
                                           wire:click="removeSlot({{ $index }}, {{ $sIndex }})"></i>
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">Day</label>
                        <select class="form-select form-select-sm"
                                wire:model.defer="availabilities.{{ $index }}.day">
                            <option value="">Select Day</option>
                            @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                                <option value="{{ $day }}">{{ $day }}</option>
                            @endforeach
                        </select>
                        @error("availabilities.$index.day")
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">From</label>
                        <input type="time"
                               class="form-control form-control-sm"
                               wire:model.defer="availabilities.{{ $index }}.from">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold small">To</label>
                        <input type="time"
                               class="form-control form-control-sm"
                               wire:model.defer="availabilities.{{ $index }}.to">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="button"
                                class="btn btn-sm btn-outline-success w-100"
                                wire:click="addSlot({{ $index }})">
                            <i class="feather-plus"></i> Slot
                        </button>
                        <button type="button"
                                class="btn btn-sm btn-outline-danger"
                                wire:click="removeAvailabilityRow({{ $index }})">
                            <i class="feather-trash"></i>
                        </button>
                    </div>
                </div>
            @endforeach
            @if(empty($availabilities))
                <div class="text-muted small text-center py-3">
                    No availability added yet.
                </div>
            @endif

        </div>
    </div>
</div>


                                        <div class="col-md-3">
                                            <label class="form-label">KYC Status</label>
                                            <select class="form-select" wire:model.defer="kyc_status">
                                                <option value="pending">Pending</option>
                                                <option value="approved">Approved</option>
                                                <option value="rejected">Rejected</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Online Status</label>
                                            <select class="form-select" wire:model.defer="online_status">
                                                <option value="offline">Offline</option>
                                                <option value="online">Online</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- ================= SKILLS & EDUCATION TAB ================= -->
                                <div x-show="activeTab === 'skills-tab'" id="skills-tab">
                                    <div class="mb-4">
                                        <h6 class="fw-semibold mb-1">Skills & Education</h6>
                                        <small class="text-muted">Expertise and qualifications</small>
                                    </div>
                                    <div class="row g-3">
                                        <!-- Skills Section -->
                                        <div class="col-md-12">
                                            <label class="form-label d-block mb-2">Skills</label>
                                            <div class="border rounded p-2 bg-light" style="max-height: 180px; overflow-y: auto;">
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach($skillOptions as $skill)
                                                        <label class="skill-chip" style="cursor: pointer;">
                                                            <input type="checkbox"
                                                                   wire:model.defer="skills"
                                                                   value="{{ $skill->id }}"
                                                                   class="d-none skill-checkbox">
                                                            <span class="badge skill-badge"
                                                                  style="font-size: 0.75rem; padding: 0.35rem 0.65rem; transition: all 0.2s ease;">
                                                                <i class="feather-check" style="font-size: 0.7rem; margin-right: 0.2rem; display: none;"></i>
                                                                {{ $skill->name }}
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                            @error('skills') <small class="text-danger d-block mt-1">{{ $message }}</small> @enderror
                                        </div>

                                        <!-- ================= EDUCATION SECTION ================= -->
                                        <div class="col-md-12">
                                            <label class="form-label fw-semibold mb-2">
                                                <i class="feather-book-open me-1 text-primary"></i> Education Details
                                            </label>

                                            <div class="card border shadow-sm">
                                                <div class="card-body p-3">

                                                    @foreach($education as $index => $edu)
                                                    <div class="border rounded-3 p-3 mb-3 bg-light position-relative"
                                                        wire:key="education-{{ $index }}">

                                                        <!-- Remove Button -->
                                                        <button type="button"
                                                            class="btn btn-sm btn-light-danger position-absolute top-0 end-0 m-2"
                                                            wire:click="removeEducation({{ $index }})"
                                                            title="Remove">
                                                            <i class="feather-trash-2"></i>
                                                        </button>

                                                        <div class="row g-3 align-items-end">

                                                            <!-- Degree -->
                                                            <div class="col-md-4">
                                                                <label class="form-label small text-muted">Degree / Certificate</label>
                                                                <input type="text"
                                                                    class="form-control form-control-sm"
                                                                    wire:model.defer="education.{{ $index }}.degree"
                                                                    placeholder="e.g. B.Tech, MBA">
                                                                @error("education.{$index}.degree")
                                                                <small class="text-danger">{{ $message }}</small>
                                                                @enderror
                                                            </div>

                                                            <!-- Institution -->
                                                            <div class="col-md-4">
                                                                <label class="form-label small text-muted">Institution</label>
                                                                <input type="text"
                                                                    class="form-control form-control-sm"
                                                                    wire:model.defer="education.{{ $index }}.institution"
                                                                    placeholder="University / College Name">
                                                                @error("education.{$index}.institution")
                                                                <small class="text-danger">{{ $message }}</small>
                                                                @enderror
                                                            </div>

                                                            <!-- Year -->
                                                            <div class="col-md-2">
                                                                <label class="form-label small text-muted">Year</label>
                                                                <input type="text"
                                                                    class="form-control form-control-sm"
                                                                    wire:model.defer="education.{{ $index }}.year"
                                                                    placeholder="YYYY">
                                                                @error("education.{$index}.year")
                                                                <small class="text-danger">{{ $message }}</small>
                                                                @enderror
                                                            </div>

                                                            <!-- Document Upload -->
                                                            <div class="col-md-2">
                                                                <label class="form-label small text-muted">Certificate</label>

                                                                <!-- Show existing document if available -->
                                                                @if(isset($edu['document']) && is_string($edu['document']) && $edu['document'])
                                                                    <div class="mb-2">
                                                                        <a href="{{ $edu['document'] }}"
                                                                           target="_blank"
                                                                           class="btn btn-sm btn-success w-100 d-flex align-items-center justify-content-center gap-1">
                                                                            <i class="feather-file" style="font-size: 0.875rem;"></i>
                                                                            <span class="small">View</span>
                                                                        </a>
                                                                        <small class="text-muted d-block mt-1" style="font-size: 0.7rem;">Current file</small>
                                                                    </div>
                                                                @endif

                                                                <div x-data="{ fileName: '' }" class="position-relative">
                                                                    <input type="file"
                                                                        class="d-none"
                                                                        x-ref="fileInput{{ $index }}"
                                                                        wire:model="education.{{ $index }}.document"
                                                                        accept=".pdf,.jpg,.jpeg,.png"
                                                                        @change="fileName = $event.target.files[0]?.name || ''">

                                                                    <button type="button"
                                                                        class="btn btn-sm btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-1"
                                                                        @click="$refs.fileInput{{ $index }}.click()"
                                                                        :class="{ 'btn-outline-success': fileName }">
                                                                        <i class="feather-upload" style="font-size: 0.875rem;"></i>
                                                                        <span x-text="fileName ? 'Replace' : '{{ isset($edu['document']) && is_string($edu['document']) && $edu['document'] ? 'Replace' : 'Upload' }}'" class="small"></span>
                                                                    </button>

                                                                    <small x-show="fileName"
                                                                        x-text="fileName.length > 15 ? fileName.substring(0, 12) + '...' : fileName"
                                                                        class="text-success d-block mt-1 text-truncate"
                                                                        style="font-size: 0.7rem;"
                                                                        :title="fileName"></small>
                                                                </div>
                                                                @error("education.{$index}.document")
                                                                <small class="text-danger">{{ $message }}</small>
                                                                @enderror
                                                            </div>

                                                        </div>
                                                    </div>
                                                    @endforeach

                                                    <!-- Add Button -->
                                                    <div class="text-end">
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-primary"
                                                            wire:click="addEducation">
                                                            <i class="feather-plus-circle me-1"></i> Add Education
                                                        </button>
                                                    </div>

                                                </div>
                                            </div>

                                            @error('education')
                                            <small class="text-danger d-block mt-1">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- ================= KYC VERIFICATION TAB ================= -->
                                <div x-show="activeTab === 'kyc-tab'" id="kyc-tab">
                                    <div class="mb-4">
                                        <h6 class="fw-semibold mb-1">KYC Verification</h6>
                                        <small class="text-muted">Identity verification documents</small>
                                    </div>

                                    <div class="row g-4">
                                        <!-- Aadhar Card Section -->
                                        <div class="col-md-6">
                                            <div class="card border">
                                                <div class="card-body">
                                                    <h6 class="mb-3">
                                                        <i class="feather-credit-card text-primary me-2"></i>Aadhar Card
                                                    </h6>

                                                    <div class="mb-3">
                                                        <label class="form-label">Aadhar Number</label>
                                                        <input type="text"
                                                               class="form-control"
                                                               wire:model.defer="aadhar_number"
                                                               placeholder="Enter 12 digit Aadhar number"
                                                               maxlength="12"
                                                               pattern="[0-9]{12}">
                                                        @error('aadhar_number') <small class="text-danger">{{ $message }}</small> @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Aadhar Document</label>

                                                        @if($existingAadharDocUrl)
                                                        <div class="mb-2">
                                                            <a href="{{ $existingAadharDocUrl }}"
                                                               target="_blank"
                                                               class="btn btn-sm btn-success">
                                                                <i class="feather-file-text me-1"></i> View Current Document
                                                            </a>
                                                        </div>
                                                        @endif

                                                        <div x-data="{ fileName: '' }">
                                                            <input type="file"
                                                                   class="d-none"
                                                                   x-ref="aadharInput"
                                                                   wire:model="aadhar_document"
                                                                   accept=".pdf,.jpg,.jpeg,.png"
                                                                   @change="fileName = $event.target.files[0]?.name || ''">

                                                            <button type="button"
                                                                    class="btn btn-outline-primary w-100"
                                                                    :class="{ 'btn-outline-success': fileName }"
                                                                    @click="$refs.aadharInput.click()">
                                                                <i class="feather-upload me-2"></i>
                                                                <span x-text="fileName ? 'File Selected' : (@if($existingAadharDocUrl) 'Replace Document' @else 'Upload Document' @endif)"></span>
                                                            </button>

                                                            <small x-show="fileName"
                                                                   x-text="fileName"
                                                                   class="text-success d-block mt-2"
                                                                   :title="fileName"></small>
                                                        </div>
                                                        @error('aadhar_document') <small class="text-danger">{{ $message }}</small> @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- PAN Card Section -->
                                        <div class="col-md-6">
                                            <div class="card border">
                                                <div class="card-body">
                                                    <h6 class="mb-3">
                                                        <i class="feather-credit-card text-primary me-2"></i>PAN Card
                                                    </h6>

                                                    <div class="mb-3">
                                                        <label class="form-label">PAN Number</label>
                                                        <input type="text"
                                                               class="form-control text-uppercase"
                                                               wire:model.defer="pan_number"
                                                               placeholder="Enter 10 character PAN"
                                                               maxlength="10"
                                                               pattern="[A-Z]{5}[0-9]{4}[A-Z]{1}">
                                                        @error('pan_number') <small class="text-danger">{{ $message }}</small> @enderror
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">PAN Document</label>

                                                        @if($existingPanDocUrl)
                                                        <div class="mb-2">
                                                            <a href="{{ $existingPanDocUrl }}"
                                                               target="_blank"
                                                               class="btn btn-sm btn-success">
                                                                <i class="feather-file-text me-1"></i> View Current Document
                                                            </a>
                                                        </div>
                                                        @endif

                                                        <div x-data="{ fileName: '' }">
                                                            <input type="file"
                                                                   class="d-none"
                                                                   x-ref="panInput"
                                                                   wire:model="pan_document"
                                                                   accept=".pdf,.jpg,.jpeg,.png"
                                                                   @change="fileName = $event.target.files[0]?.name || ''">

                                                            <button type="button"
                                                                    class="btn btn-outline-primary w-100"
                                                                    :class="{ 'btn-outline-success': fileName }"
                                                                    @click="$refs.panInput.click()">
                                                                <i class="feather-upload me-2"></i>
                                                                <span x-text="fileName ? 'File Selected' : (@if($existingPanDocUrl) 'Replace Document' @else 'Upload Document' @endif)"></span>
                                                            </button>

                                                            <small x-show="fileName"
                                                                   x-text="fileName"
                                                                   class="text-success d-block mt-2"
                                                                   :title="fileName"></small>
                                                        </div>
                                                        @error('pan_document') <small class="text-danger">{{ $message }}</small> @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ================= PHOTO TAB ================= -->
                                <div x-show="activeTab === 'photo-tab'" id="photo-tab">
                                    <div class="mb-4">
                                        <h6 class="fw-semibold mb-1">Profile Photo</h6>
                                        <small class="text-muted">Upload astrologer image</small>
                                    </div>

                                    @if($existingPhotoUrl)
                                        <div class="text-center mb-4">
                                            <div class="fw-semibold mb-2">Current Photo</div>
                                            <img src="{{ $existingPhotoUrl }}"
                                                 alt="Current Photo"
                                                 class="img-fluid rounded-3"
                                                 style="max-height:220px">
                                        </div>
                                    @endif

                                    <div class="border border-dashed rounded-3 p-4 text-center bg-light"
                                         style="cursor:pointer"
                                         x-data
                                         x-on:click="$refs.photoInput.click()">

                                        <i class="feather-upload-cloud fs-32 text-primary mb-2"></i>
                                        <div class="fw-semibold">Click or drag & drop image</div>
                                        <div class="text-muted small">JPG, PNG, WEBP (max 5MB)</div>

                                        <input type="file" class="d-none" x-ref="photoInput" wire:model="photo" accept="image/*">
                                    </div>
                                    @error('photo') <small class="text-danger d-block mt-2">{{ $message }}</small> @enderror

                                    <div class="mt-3 text-center">
                                        <!-- Skeleton Loader -->
                                        <div wire:loading wire:target="photo" class="w-100">
                                            <div class="placeholder-glow">
                                                <div class="placeholder rounded-3 bg-secondary" style="height:220px;width:100%"></div>
                                            </div>
                                        </div>

                                        <!-- Image Preview -->
                                        <div wire:loading.remove wire:target="photo">
                                            @if($photo)
                                                <div class="fw-semibold mb-2 text-success">New Photo Preview</div>
                                                <img src="{{ $photo->temporaryUrl() }}"
                                                     class="img-fluid rounded-3"
                                                     style="max-height:220px">
                                            @endif
                                        </div>
                                    </div>
                                </div>

                        </div>

                        <div class="card-footer bg-white">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('astrologers.list') }}" class="btn btn-light" wire:navigate>
                                    Cancel
                                </a>

                                <div class="d-flex gap-2">
                                    <!-- Previous Button -->
                                    <button type="button"
                                            class="btn btn-secondary"
                                            x-show="activeTab === 'profile-tab' || activeTab === 'skills-tab' || activeTab === 'kyc-tab' || activeTab === 'photo-tab'"
                                            @click="
                                                if (activeTab === 'profile-tab') activeTab = 'account-tab';
                                                else if (activeTab === 'skills-tab') activeTab = 'profile-tab';
                                                else if (activeTab === 'kyc-tab') activeTab = 'skills-tab';
                                                else if (activeTab === 'photo-tab') activeTab = 'kyc-tab';
                                            ">
                                        <i class="feather-arrow-left me-2"></i>Previous
                                    </button>

                                    <!-- Save Button for Account Tab -->
                                    <button type="button"
                                            class="btn btn-success"
                                            x-show="activeTab === 'account-tab'"
                                            wire:click="saveTab('account-tab')"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="saveTab"><i class="feather-save me-2"></i>Save Account</span>
                                        <span wire:loading wire:target="saveTab"><span class="spinner-border spinner-border-sm me-1"></span>Saving...</span>
                                    </button>

                                    <!-- Next Button for Account Tab -->
                                    <button type="button"
                                            class="btn btn-primary px-4"
                                            x-show="activeTab === 'account-tab'"
                                            wire:click="validateAndNext('account-tab')"
                                            x-on:move-to-tab.window="activeTab = $event.detail"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="validateAndNext">Next<i class="feather-arrow-right ms-2"></i></span>
                                        <span wire:loading wire:target="validateAndNext"><span class="spinner-border spinner-border-sm me-1"></span>Validating...</span>
                                    </button>

                                    <!-- Save Button for Profile Tab -->
                                    <button type="button"
                                            class="btn btn-success"
                                            x-show="activeTab === 'profile-tab'"
                                            wire:click="saveTab('profile-tab')"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="saveTab"><i class="feather-save me-2"></i>Save Profile</span>
                                        <span wire:loading wire:target="saveTab"><span class="spinner-border spinner-border-sm me-1"></span>Saving...</span>
                                    </button>

                                    <!-- Next Button for Profile Tab -->
                                    <button type="button"
                                            class="btn btn-primary px-4"
                                            x-show="activeTab === 'profile-tab'"
                                            wire:click="validateAndNext('profile-tab')"
                                            x-on:move-to-tab.window="activeTab = $event.detail"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="validateAndNext">Next<i class="feather-arrow-right ms-2"></i></span>
                                        <span wire:loading wire:target="validateAndNext"><span class="spinner-border spinner-border-sm me-1"></span>Validating...</span>
                                    </button>

                                    <!-- Save Button for Skills Tab -->
                                    <button type="button"
                                            class="btn btn-success"
                                            x-show="activeTab === 'skills-tab'"
                                            wire:click="saveTab('skills-tab')"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="saveTab"><i class="feather-save me-2"></i>Save Skills</span>
                                        <span wire:loading wire:target="saveTab"><span class="spinner-border spinner-border-sm me-1"></span>Saving...</span>
                                    </button>

                                    <!-- Next Button for Skills Tab -->
                                    <button type="button"
                                            class="btn btn-primary px-4"
                                            x-show="activeTab === 'skills-tab'"
                                            wire:click="validateAndNext('skills-tab')"
                                            x-on:move-to-tab.window="activeTab = $event.detail"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="validateAndNext">Next<i class="feather-arrow-right ms-2"></i></span>
                                        <span wire:loading wire:target="validateAndNext"><span class="spinner-border spinner-border-sm me-1"></span>Validating...</span>
                                    </button>

                                    <!-- Save Button for Skills Tab -->
                                    <button type="button"
                                            class="btn btn-success"
                                            x-show="activeTab === 'skills-tab'"
                                            wire:click="saveTab('skills-tab')"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="saveTab"><i class="feather-save me-2"></i>Save Skills</span>
                                        <span wire:loading wire:target="saveTab"><span class="spinner-border spinner-border-sm me-1"></span>Saving...</span>
                                    </button>

                                    <!-- Next Button for Skills Tab -->
                                    <button type="button"
                                            class="btn btn-primary px-4"
                                            x-show="activeTab === 'skills-tab'"
                                            wire:click="validateAndNext('skills-tab')"
                                            x-on:move-to-tab.window="activeTab = $event.detail"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="validateAndNext">Next<i class="feather-arrow-right ms-2"></i></span>
                                        <span wire:loading wire:target="validateAndNext"><span class="spinner-border spinner-border-sm me-1"></span>Validating...</span>
                                    </button>

                                    <!-- Save Button for KYC Tab -->
                                    <button type="button"
                                            class="btn btn-success"
                                            x-show="activeTab === 'kyc-tab'"
                                            wire:click="saveTab('kyc-tab')"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="saveTab"><i class="feather-save me-2"></i>Save KYC</span>
                                        <span wire:loading wire:target="saveTab"><span class="spinner-border spinner-border-sm me-1"></span>Saving...</span>
                                    </button>

                                    <!-- Next Button for KYC Tab -->
                                    <button type="button"
                                            class="btn btn-primary px-4"
                                            x-show="activeTab === 'kyc-tab'"
                                            wire:click="validateAndNext('kyc-tab')"
                                            x-on:move-to-tab.window="activeTab = $event.detail"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="validateAndNext">Next<i class="feather-arrow-right ms-2"></i></span>
                                        <span wire:loading wire:target="validateAndNext"><span class="spinner-border spinner-border-sm me-1"></span>Validating...</span>
                                    </button>

                                    <!-- Save Button for Photo Tab -->
                                    <button type="button"
                                            class="btn btn-success"
                                            x-show="activeTab === 'photo-tab'"
                                            wire:click="saveTab('photo-tab')"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="saveTab"><i class="feather-save me-2"></i>Save Photo</span>
                                        <span wire:loading wire:target="saveTab"><span class="spinner-border spinner-border-sm me-1"></span>Saving...</span>
                                    </button>

                                    <!-- Save All & Exit Button for Photo Tab -->
                                    <button type="submit"
                                            class="btn btn-primary px-4"
                                            x-show="activeTab === 'photo-tab'"
                                            wire:loading.attr="disabled">
                                        <span wire:loading.remove wire:target="save"><i class="feather-check me-2"></i>Save All & Exit</span>
                                        <span wire:loading wire:target="save"><span class="spinner-border spinner-border-sm me-1"></span>Saving...</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <!-- ================= END MAIN CONTENT ================= -->

    <!-- Badge Styles -->
    <style>
        .language-badge {
            background-color: #e9ecef;
            color: #495057;
            border: 1.5px solid #dee2e6;
            font-weight: 500;
        }
        .language-checkbox:checked + .language-badge {
            background-color: #0d6efd;
            color: white;
            border-color: #0d6efd;
        }
        .language-checkbox:checked + .language-badge i {
            display: inline !important;
        }
        .language-badge:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .skill-badge {
            background-color: #e7f5ff;
            color: #0c5aa3;
            border: 1.5px solid #bee3f8;
            font-weight: 500;
        }
        .skill-checkbox:checked + .skill-badge {
            background-color: #17a2b8;
            color: white;
            border-color: #17a2b8;
        }
        .skill-checkbox:checked + .skill-badge i {
            display: inline !important;
        }
        .skill-badge:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>

</div>

