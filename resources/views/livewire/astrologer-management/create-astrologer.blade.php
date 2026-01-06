<div class="nxl-content">

    <!-- ================= PAGE HEADER ================= -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Add Astrologer</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dashboard') }}" wire:navigate>Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('astrologers.list') }}" wire:navigate>Astrologers</a>
                </li>
                <li class="breadcrumb-item">Add</li>
            </ul>
        </div>
    </div>

    <!-- ================= MAIN CONTENT ================= -->
    <div class="main-content">
        <form wire:submit.prevent="save">

            <div class="card shadow-sm">

                <!-- ================= STEPPER ================= -->
                <div class="card-header bg-white">
                    <ul class="nav nav-tabs border-0">
                        @foreach([
                            1 => ['Account','feather-user'],
                            2 => ['Profile','feather-briefcase'],
                            3 => ['Skills','feather-award'],
                            4 => ['KYC','feather-shield'],
                            5 => ['Photo','feather-image'],
                        ] as $step => $meta)
                            <li class="nav-item">
                                <span class="nav-link {{ $currentStep == $step ? 'active' : '' }}">
                                    <i class="{{ $meta[1] }} me-1"></i> {{ $meta[0] }}
                                    @if($currentStep > $step)
                                        <i class="feather-check-circle text-success ms-1"></i>
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="card-body">

                    <!-- ================= STEP 1 : ACCOUNT ================= -->
                    @if($currentStep === 1)
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label required">First Name</label>
                                <input type="text" class="form-control" wire:model.defer="first_name">
                                @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" wire:model.defer="last_name">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label required">Email</label>
                                <input type="email" class="form-control" wire:model.defer="email">
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label required">Mobile</label>
                                <input type="text" class="form-control" wire:model.defer="mobile_no" maxlength="10">
                                @error('mobile_no') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label required">Password</label>
                                <input type="password" class="form-control" wire:model.defer="password">
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>
                    @endif

                    <!-- ================= STEP 2 : PROFILE + AVAILABILITY ================= -->
                    @if($currentStep === 2)

                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label class="form-label">Experience (Years)</label>
                                <input type="number" class="form-control" wire:model.defer="experience">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Rate (₹ / min)</label>
                                <input type="number" step="0.01" class="form-control" wire:model.defer="rate">
                            </div>
                        </div>

                        <!-- AVAILABILITY -->
                        <div class="card border shadow-sm">
                            <div class="card-header bg-light d-flex justify-content-between">
                                <h6 class="mb-0"><i class="feather-clock me-1"></i> Availability</h6>
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                        wire:click="addAvailabilityRow">
                                    <i class="feather-plus"></i> Add Day
                                </button>
                            </div>

                            <div class="card-body">
                                @forelse($availabilities as $index => $row)
                                    <div class="border rounded p-3 mb-3 bg-light"
                                         wire:key="availability-{{ $index }}">

                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-3">
                                                <label class="form-label small">Day</label>
                                                <select class="form-select form-select-sm"
                                                        wire:model.defer="availabilities.{{ $index }}.day">
                                                    <option value="">Select</option>
                                                    @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                                                        <option value="{{ $day }}">{{ $day }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label small">From</label>
                                                <input type="time" class="form-control form-control-sm"
                                                       wire:model.defer="availabilities.{{ $index }}.from">
                                            </div>

                                            <div class="col-md-3">
                                                <label class="form-label small">To</label>
                                                <input type="time" class="form-control form-control-sm"
                                                       wire:model.defer="availabilities.{{ $index }}.to">
                                            </div>

                                            <div class="col-md-3 d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-success w-100"
                                                        wire:click="addSlot({{ $index }})">
                                                    <i class="feather-plus"></i> Slot
                                                </button>

                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                        wire:click="removeAvailabilityRow({{ $index }})">
                                                    <i class="feather-trash"></i>
                                                </button>
                                            </div>
                                        </div>

                                        @if(!empty($row['slots']))
                                            <div class="mt-3 d-flex flex-wrap gap-2">
                                                @foreach($row['slots'] as $sIndex => $slot)
                                                    <span class="badge bg-secondary">
                                                        {{ $slot['from'] }} - {{ $slot['to'] }}
                                                        <i class="feather-x ms-1 cursor-pointer"
                                                           wire:click="removeSlot({{ $index }}, {{ $sIndex }})"></i>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                    </div>
                                @empty
                                    <div class="text-muted text-center py-3">
                                        No availability added.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endif

                    <!-- ================= STEP 3 : SKILLS & EDUCATION ================= -->
                    @if($currentStep === 3)
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Skills</label>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($skillOptions as $skill)
                                        <label class="badge bg-light text-dark">
                                            <input type="checkbox"
                                                   wire:model.defer="skills"
                                                   value="{{ $skill->id }}">
                                            {{ $skill->name }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- ================= STEP 4 : KYC ================= -->
                    @if($currentStep === 4)
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Aadhar Number</label>
                                <input type="text" class="form-control" wire:model.defer="aadhar_number">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">PAN Number</label>
                                <input type="text" class="form-control" wire:model.defer="pan_number">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Aadhar Document</label>
                                <input type="file" class="form-control" wire:model="aadhar_document">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">PAN Document</label>
                                <input type="file" class="form-control" wire:model="pan_document">
                            </div>
                        </div>
                    @endif

                    <!-- ================= STEP 5 : PHOTO ================= -->
                    @if($currentStep === 5)
                        <div class="text-center">
                            <input type="file" wire:model="photo" class="form-control mb-3">
                            @if($photo)
                                <img src="{{ $photo->temporaryUrl() }}" class="img-fluid rounded" style="max-height:200px">
                            @endif
                        </div>
                    @endif

                </div>

                <!-- ================= FOOTER ================= -->
                <div class="card-footer bg-white d-flex justify-content-between">
                    <a href="{{ route('astrologers.list') }}" class="btn btn-light" wire:navigate>Cancel</a>

                    <div class="d-flex gap-2">
                        @if($currentStep > 1)
                            <button type="button" class="btn btn-secondary" wire:click="prevStep">
                                <i class="feather-arrow-left me-1"></i> Previous
                            </button>
                        @endif

                        @if($currentStep < $totalSteps)
                            <button type="button" class="btn btn-primary" wire:click="nextStep">
                                Next <i class="feather-arrow-right ms-1"></i>
                            </button>
                        @else
                            <button type="submit" class="btn btn-success">
                                <i class="feather-save me-1"></i> Save Astrologer
                            </button>
                        @endif
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>
