<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5>Edit User</h5>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">

                <div class="card border-top-0">

                    <!-- Tabs -->
                    <div class="card-header p-0">
                       <ul class="nav nav-tabs flex-wrap w-100 text-center customers-nav-tabs">
    <li class="nav-item flex-fill">
        <span
            class="nav-link {{ $currentStep == 1 ? 'active' : '' }}"
            style="cursor:pointer"
            wire:click="goToStep(1)">
            Profile
        </span>
    </li>

    <li class="nav-item flex-fill">
        <span
            class="nav-link {{ $currentStep == 2 ? 'active' : '' }}"
            style="cursor:pointer"
            wire:click="goToStep(2)">
            Contact
        </span>
    </li>

    <li class="nav-item flex-fill">
        <span
            class="nav-link {{ $currentStep == 3 ? 'active' : '' }}"
            style="cursor:pointer"
            wire:click="goToStep(3)">
            Work
        </span>
    </li>

    <li class="nav-item flex-fill">
        <span
            class="nav-link {{ $currentStep == 4 ? 'active' : '' }}"
            style="cursor:pointer"
            wire:click="goToStep(4)">
            Password
        </span>
    </li>
</ul>

                    </div>

                    <div class="tab-content">

                        {{-- ================= PROFILE ================= --}}
                        @if ($currentStep == 1)
                            <div class="tab-pane fade show active">
                                <div class="card-body">

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">First Name *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="first_name" class="form-control">
                                            @error('first_name')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Last Name *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="last_name" class="form-control">
                                            @error('last_name')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Username</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model="username" class="form-control" readonly>
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Alias Name *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="alias_name" class="form-control">
                                            @error('alias_name')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Date of Birth *</label>
                                        <div class="col-lg-8">
                                            <input type="date" wire:model.defer="dob" class="form-control">
                                            @error('dob')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Education *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="education" class="form-control">
                                            @error('education')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Skill</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="skill" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Hobbies</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="hobbies" class="form-control">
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
                                        <label class="col-lg-4 col-form-label">Email *</label>
                                        <div class="col-lg-8">
                                            <input type="email" wire:model.defer="email" class="form-control">
                                            @error('email')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Corporate Email</label>
                                        <div class="col-lg-8">
                                            <input type="email" wire:model.defer="corporate_email"
                                                class="form-control">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Mobile No *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="mobile_no" class="form-control">
                                            @error('mobile_no')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Alt Contact No</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="alt_contact" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Address *</label>
                                        <div class="col-lg-8">
                                            <textarea wire:model.defer="address" class="form-control"></textarea>
                                            @error('address')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">City *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="city" class="form-control">
                                            @error('city')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">State *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="state" class="form-control">
                                            @error('state')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Country *</label>
                                        <div class="col-lg-8">
                                            <select wire:model.defer="country_id" class="form-control">
                                                <option value="">Select Country</option>
                                                @foreach ($countries as $country)
                                                    <option value="{{ $country->id }}">{{ $country->country_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('country_id')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Pincode *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="pincode" class="form-control">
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
                                        <label class="col-lg-4 col-form-label">Department *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="department" class="form-control">
                                            @error('department')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Designation *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="designation"
                                                class="form-control">
                                            @error('designation')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Date of Joining *</label>
                                        <div class="col-lg-8">
                                            <input type="date" wire:model.defer="date_of_joining"
                                                class="form-control">
                                            @error('date_of_joining')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Shift *</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="shift" class="form-control">
                                            @error('shift')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Strength</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="strength" class="form-control">
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Warning</label>
                                        <div class="col-lg-8">
                                            <input type="text" wire:model.defer="warning" class="form-control">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endif

                        {{-- ================= PASSWORD ================= --}}
                        @if ($currentStep == 4)
                            <div class="tab-pane fade show active">
                                <div class="card-body">

                                    <div class="alert alert-warning">
                                        Leave password fields blank if you do not want to change it.
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">New Password</label>
                                        <div class="col-lg-8">
                                            <input type="password" wire:model.defer="password" class="form-control">
                                            @error('password')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="row mb-3">
                                        <label class="col-lg-4 col-form-label">Confirm Password</label>
                                        <div class="col-lg-8">
                                            <input type="password" wire:model.defer="password_confirmation"
                                                class="form-control">
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endif

                    </div>


                    <!-- Footer -->
                    <div class="card-footer d-flex justify-content-between">

                        <button type="button" wire:click="previousStep" class="btn btn-light"
                            @if ($currentStep == 1) disabled @endif>
                            Previous
                        </button>

                        <div class="d-flex gap-2">
                            <button type="button" wire:click="saveStep" class="btn btn-outline-primary">
                                Save
                            </button>

                            @if ($currentStep < 4)
                                <button type="button" wire:click="saveAndNext" class="btn btn-primary">
                                    Save & Next
                                </button>
                            @else
                                <button type="button" wire:click="saveStep" class="btn btn-success">
                                    Save Changes
                                </button>
                            @endif
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
