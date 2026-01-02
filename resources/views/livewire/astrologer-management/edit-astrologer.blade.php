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
                                        <i class="feather-briefcase me-2"></i>Astrologer Profile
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
                            <div class="tab-content">

                                <!-- ================= ACCOUNT TAB ================= -->
                                <div class="tab-pane fade" 
                                     :class="{ 'show active': activeTab === 'account-tab' }"
                                     id="account-tab" 
                                     role="tabpanel">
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
                                <div class="tab-pane fade" 
                                     :class="{ 'show active': activeTab === 'profile-tab' }"
                                     id="profile-tab" 
                                     role="tabpanel">
                                    <div class="mb-4">
                                        <h6 class="fw-semibold mb-1">Astrologer Profile</h6>
                                        <small class="text-muted">Professional details & pricing</small>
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
                                        </style>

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

                                <!-- ================= PHOTO TAB ================= -->
                                <div class="tab-pane fade" 
                                     :class="{ 'show active': activeTab === 'photo-tab' }"
                                     id="photo-tab" 
                                     role="tabpanel">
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
                                            x-show="activeTab === 'profile-tab' || activeTab === 'photo-tab'"
                                            @click="activeTab = (activeTab === 'profile-tab' ? 'account-tab' : 'profile-tab')">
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

</div>

