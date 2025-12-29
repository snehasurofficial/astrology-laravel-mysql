<div class="nxl-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Users</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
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
                                    <span class="nav-link {{ $currentStep == 1 ? 'active' : '' }}" style="cursor:pointer">Profile</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 2 ? 'active' : '' }}" style="cursor:pointer">Contact</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 3 ? 'active' : '' }}" style="cursor:pointer">Work</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 4 ? 'active' : '' }}" style="cursor:pointer">Password</span>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content">

                            {{-- ================= PROFILE ================= --}}
                            @if ($currentStep == 1)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">First Name <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="first_name" class="form-control">
                                                @error('first_name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Last Name<span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="last_name" class="form-control">
                                                @error('last_name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">User Name </label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="username" class="form-control"
                                                    readonly>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Alias Name<span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="alias_name" class="form-control">
                                                @error('alias_name')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Date of Birth<span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="date" wire:model="dob" class="form-control">
                                                @error('dob')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Education<span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="education" class="form-control">
                                                @error('education')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Skill</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="skill" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Hobbies</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="hobbies" class="form-control">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endif

                            {{-- ================= CONTACT ================= --}}
                            @if ($currentStep == 2)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Email <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="email" wire:model="email" class="form-control">
                                                @error('email')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Corporate Email</label>
                                            <div class="col-lg-8">
                                                <input type="email" wire:model="alt_email"
                                                    class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Mobile No <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="mobile_no" class="form-control">
                                                @error('mobile_no')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Alt Contact No</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="alt_contact" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Address <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <textarea wire:model="address" class="form-control"></textarea>
                                                @error('address')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">City <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="city" class="form-control">
                                                @error('city')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">State <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="state" class="form-control">
                                                @error('state')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Country <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <select wire:model="country_id" class="form-control">
                                                    <option value="">Select Country</option>
                                                    @foreach ($countries as $country)
                                                        <option value="{{ $country->id }}">
                                                            {{ $country->country_name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('country_id')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Pincode <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="pincode" class="form-control">
                                                @error('pincode')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endif

                            {{-- ================= WORK ================= --}}
                            @if ($currentStep == 3)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Department <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="department" class="form-control">
                                                @error('department')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Designation <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="designation" class="form-control">
                                                @error('designation')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Date of Joining <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="date" wire:model="date_of_joining"
                                                    class="form-control">
                                                @error('date_of_joining')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Shift <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="shift" class="form-control">
                                                @error('shift')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Strength</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="strength" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Warning</label>
                                            <div class="col-lg-8">
                                                <input type="text" wire:model="warning" class="form-control">
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endif

                            {{-- ================= PASSWORD ================= --}}
                            @if ($currentStep == 4)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Password <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="password" wire:model="password" class="form-control">
                                                @error('password')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <label class="col-lg-4 col-form-label">Confirm Password <span
                                                    class="text-danger">*</span></label>
                                            <div class="col-lg-8">
                                                <input type="password" wire:model="password_confirmation"
                                                    class="form-control">
                                                @error('password_confirmation')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="alert alert-info">
                                            <strong>Password Requirements</strong>
                                            <ul class="mb-0">
                                                <li>Minimum 8 characters</li>
                                                <li>At least one number</li>
                                                <li>At least one special character</li>
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            @endif

                        </div>

                        <!-- Footer Buttons -->
                        <div class="card-footer d-flex justify-content-between">
                            @if ($currentStep > 1)
                                <button type="button" wire:click="previousStep" class="btn btn-light">
                                    Previous
                                </button>
                            @endif

                            @if ($currentStep < 4)
                                <button type="button" wire:click="nextStep" class="btn btn-primary">
                                    Next
                                </button>
                            @else
                                <button type="submit" class="btn btn-success">
                                    Create Customer
                                </button>
                            @endif
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
