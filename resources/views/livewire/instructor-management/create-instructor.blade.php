<div class="nxl-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Create Instructor</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('instructors.index') }}" wire:navigate>Instructors</a></li>
                <li class="breadcrumb-item">Create</li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <form wire:submit.prevent="save">
                    <div class="card border-top-0">

                        <!-- Tabs -->
                        <div class="card-header p-0">
                            <ul class="nav nav-tabs flex-wrap w-100 text-center customers-nav-tabs">
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 1 ? 'active' : '' }}">Profile</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 2 ? 'active' : '' }}">Contact</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 3 ? 'active' : '' }}">Work Info</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 4 ? 'active' : '' }}">Password</span>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content">

                            {{-- STEP 1: Profile --}}
                            @if ($currentStep == 1)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">First Name <span class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="first_name" class="form-control">
                                                @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Last Name <span class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="last_name" class="form-control">
                                                @error('last_name') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">User Name</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="username" class="form-control" readonly>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Date of Birth</label>
                                            <div class="col-lg-8">
                                                <input type="date" wire:model="dob" class="form-control">
                                                @error('dob') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Education</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="education" class="form-control">
                                                @error('education') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Bio (Instructor Bio)</label>
                                            <div class="col-lg-8">
                                                <textarea wire:model="bio" class="form-control" rows="4"></textarea>
                                                @error('bio') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Skills</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="skill" class="form-control" 
                                                       placeholder="e.g., PHP, Laravel, React">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- STEP 2: Contact --}}
                            @if ($currentStep == 2)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Email <span class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="email" wire:model="email" class="form-control">
                                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Corporate Email</label>
                                            <div class="col-lg-8">
                                                <input type="email" wire:model="corp_email" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Mobile No <span class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="mobile_no" class="form-control">
                                                @error('mobile_no') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Alt Phone</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="alt_ph" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Address</label>
                                            <div class="col-lg-8">
                                                <textarea wire:model="address" class="form-control" rows="3"></textarea>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">City</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="city" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">State</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="state" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Country</label>
                                            <div class="col-lg-8">
                                                <select wire:model="country_id" class="form-control">
                                                    <option value="">-- Select --</option>
                                                    @foreach($countries as $country)
                                                        <option value="{{ $country->id }}">{{ $country->country_name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Pincode</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="pincode" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- STEP 3: Work Info --}}
                            @if ($currentStep == 3)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Designation</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="designation" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Department</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="department" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Date of Joining</label>
                                            <div class="col-lg-8">
                                                <input type="date" wire:model="date_of_joining" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Status</label>
                                            <div class="col-lg-8">
                                                <select wire:model="status" class="form-control">
                                                    <option value="Y">Active</option>
                                                    <option value="N">Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- STEP 4: Password --}}
                            @if ($currentStep == 4)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Password <span class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="password" wire:model="password" class="form-control">
                                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Confirm Password <span class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="password" wire:model="password_confirmation" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                        </div>

                        <!-- Footer Navigation -->
                        <div class="card-footer d-flex justify-content-between">
                            <div>
                                @if($currentStep > 1)
                                    <button type="button" wire:click="prevStep" class="btn btn-secondary">
                                        <i class="feather-arrow-left me-2"></i> Previous
                                    </button>
                                @endif
                            </div>
                            <div>
                                @if($currentStep < $totalSteps)
                                    <button type="button" wire:click="nextStep" class="btn btn-primary">
                                        Next <i class="feather-arrow-right ms-2"></i>
                                    </button>
                                @else
                                    <button type="submit" class="btn btn-success">
                                        <i class="feather-save me-2"></i> Create Instructor
                                    </button>
                                @endif
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
