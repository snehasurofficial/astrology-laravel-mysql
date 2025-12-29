<div class="nxl-content">
    <style>
        .plan-card {
            transition: all 0.25s ease;
            cursor: pointer;
            border-radius: 10px;
            position: relative;
        }

        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            border-color: #0d6efd;
        }

        /* Check indicator - hidden by default */
        .plan-check-indicator {
            position: absolute;
            top: 10px;
            right: 10px;
            color: #0d6efd;
            font-size: 1.5rem;
            opacity: 0;
            transform: scale(0);
            transition: all 0.3s ease;
        }

        /* Selected/Checked state */
        .btn-check:checked+.plan-card {
            border: 3px solid #0d6efd;
            background: linear-gradient(135deg, #f0f8ff 0%, #e3f2fd 100%);
            box-shadow: 0 0 20px rgba(13, 110, 253, 0.4);
            transform: scale(1.02);
        }

        /* Show check indicator when selected */
        .btn-check:checked+.plan-card .plan-check-indicator {
            opacity: 1;
            transform: scale(1);
        }

        /* Highlight the title when selected */
        .btn-check:checked+.plan-card h5 {
            color: #0d6efd !important;
        }

        /* Pulse animation on selection */
        .btn-check:checked+.plan-card {
            animation: pulse-border 0.5s ease-out;
        }

        @keyframes pulse-border {
            0% {
                box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.7);
            }

            100% {
                box-shadow: 0 0 0 15px rgba(13, 110, 253, 0);
            }
        }

        /* Circle Step Indicators */
        .step-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #6c757d;
            transition: 0.3s;
        }

        .step-circle.active {
            background: #0d6efd;
            color: #fff;
        }

        .step-circle.completed {
            background: #198754;
            color: #fff;
        }

        .step-line {
            height: 2px;
            background: #e9ecef;
            flex-grow: 1;
        }

        /* Livewire Loading Styles */
        [wire\:loading] {
            opacity: 0.6;
            pointer-events: none;
        }
    </style>

    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Customers</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">Edit</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="page-header-right-items">
                <div class="d-flex d-md-none">
                    <a href="javascript:void(0)" class="page-header-right-close-toggle">
                        <i class="feather-arrow-left me-2"></i>
                        <span>Back</span>
                    </a>
                </div>
                <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                    <a href="{{ route('customers') }}" wire:navigate class="btn btn-primary">
                        <i class="feather-user-plus me-2"></i>
                        <span>View Customers</span>
                    </a>
                </div>
            </div>
            <div class="d-md-none d-flex align-items-center">
                <a href="javascript:void(0)" class="page-header-right-open-toggle">
                    <i class="feather-align-right fs-20"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card border-top-0">

                    {{-- TABS --}}
                    <div class="card-header p-0">
                        <ul class="nav nav-tabs flex-wrap w-100 text-center customers-nav-tabs">

                            {{-- PROFILE --}}
                            <li class="nav-item flex-fill border-top">
                                <a href="javascript:;"
                                    wire:click.prevent="goToStep('profile')"
                                    class="nav-link {{ $step == 'profile' ? 'active' : '' }}">
                                    Profile
                                </a>
                            </li>

                            {{-- BILLING --}}
                            <li class="nav-item flex-fill border-top">
                                <a href="javascript:;"
                                    wire:click.prevent="goToStep('billing')"
                                    class="nav-link {{ $step == 'billing' ? 'active' : '' }}
               {{ empty($completed_steps['profile']) ? 'disabled text-muted' : '' }}"
                                    style="cursor: {{ empty($completed_steps['profile']) ? 'not-allowed' : 'pointer' }};">
                                    Billing & Shipping
                                </a>
                            </li>

                            {{-- SUBSCRIPTION --}}
                            <li class="nav-item flex-fill border-top">
                                <a href="javascript:;"
                                    wire:click.prevent="goToStep('subscription')"
                                    class="nav-link {{ $step == 'subscription' ? 'active' : '' }}
               {{ empty($completed_steps['billing']) ? 'disabled text-muted' : '' }}"
                                    style="cursor: {{ empty($completed_steps['billing']) ? 'not-allowed' : 'pointer' }};">
                                    Subscription
                                </a>
                            </li>

                        </ul>
                    </div>


                    {{-- PROGRESS --}}
                    @php
                    $flow = ['profile','billing','subscription'];

                    $current = 3;

                    @endphp
                    {{-- $current = array_search($step,$flow) + 1;--}}
                    <div class="p-4 pb-0">
                        <div class="progress" style="height:8px">
                            <div class="progress-bar" style="width: {{ ($current/3)*100 }}%"></div>
                        </div>
                        <div class="text-end small text-muted mt-1">
                            Step {{ $current }} of 3
                        </div>
                    </div>

                    <div class="card-body">

                        {{-- STEP 1: PROFILE --}}
                        @if ($step === 'profile')
                        <h5 class="fw-bold mb-4">Personal Information</h5>

                        {{-- NAME --}}
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                Name <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <div class="input-group">
                                    <select wire:model="title" class="form-select" style="max-width: 90px;">
                                        <option value="Mr">Mr</option>
                                        <option value="Mrs">Mrs</option>
                                        <option value="Ms">Ms</option>
                                    </select>

                                    <input wire:model="first_name" type="text" class="form-control" placeholder="First Name">
                                    <input wire:model="middle_name" type="text" class="form-control" placeholder="Middle Name">
                                    <input wire:model="last_name" type="text" class="form-control" placeholder="Last Name">
                                </div>

                                @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
                                @error('last_name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- PRIMARY EMAIL --}}
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                Primary Email <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="primary_email" type="email" class="form-control"
                                    placeholder="Primary Email">
                                @error('primary_email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- SECONDARY EMAIL --}}
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">Secondary Email</label>
                            <div class="col-lg-8">
                                <input wire:model="alt_email" type="email" class="form-control"
                                    placeholder="Secondary Email">
                            </div>
                        </div>

                        {{-- DOB --}}
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                Date of Birth <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="dob" type="date" class="form-control">
                                @error('dob') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- CELL PHONE --}}
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                Cell Phone <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="cell_phone" type="text" class="form-control"
                                    placeholder="Cell Phone">
                                @error('cell_phone') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- HOW DID YOU KNOW --}}
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                How did you get to know about us <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <select class="form-select" wire:model="how_did_know">
                                    <option value="">Select one</option>
                                    <option value="Google">Google</option>
                                    <option value="Adwords">Adwords</option>
                                    <option value="Blogs">Blogs</option>
                                    <option value="Facebook">Facebook</option>
                                    <option value="LinkedIn">LinkedIn</option>
                                    <option value="Banner Ads">Banner Ads</option>
                                    <option value="Flyer">Flyer</option>
                                    <option value="Bing">Bing</option>
                                    <option value="Review Sites">Review Sites</option>
                                    <option value="YouTube">YouTube</option>
                                    <option value="Yahoo">Yahoo</option>
                                    <option value="Word of Mouth">Word of Mouth</option>
                                    <option value="Other">Other</option>
                                </select>
                                @error('how_did_know') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>

                        {{-- NEWSLETTER --}}
                        <div class="row mb-4">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                Subscribe to Newsletter
                            </label>
                            <div class="col-lg-8 d-flex align-items-center gap-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" wire:model="newsletter" value="1">
                                    <label class="form-check-label">Yes</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" wire:model="newsletter" value="0">
                                    <label class="form-check-label">No</label>
                                </div>
                            </div>
                        </div>

                        {{-- ACTION BUTTON --}}
                        <div class="text-end">
                            <button wire:click="saveProfile"
                                wire:loading.attr="disabled"
                                class="btn btn-primary">

                                <span wire:loading.remove wire:target="saveProfile">
                                    Save & Next →
                                </span>

                                <span wire:loading wire:target="saveProfile">
                                    <span class="spinner-border spinner-border-sm"></span> Processing...
                                </span>
                            </button>
                        </div>
                        @endif


                        {{-- BILLING --}}
                        {{-- STEP 2: BILLING --}}
                        @if ($step === 'billing')
                        <h5 class="fw-bold mb-4">Billing & Shipping</h5>

                        {{-- STREET --}}
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                Street
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="street" type="text" class="form-control"
                                    placeholder="Street Address">
                            </div>
                        </div>

                        {{-- CITY --}}
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                City <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="city" type="text" class="form-control"
                                    placeholder="City">
                                @error('city')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- STATE --}}
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                State <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="state" type="text" class="form-control"
                                    placeholder="State">
                                @error('state')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- COUNTRY --}}
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                Country <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <select wire:model="country_id" class="form-select">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $country)
                                    <option value="{{ $country->id }}">
                                        {{ $country->country_name }}
                                    </option>
                                    @endforeach
                                </select>

                                @error('country')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        {{-- Pincode --}}
                        <div class="row mb-4">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                Pincode
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="pincode" type="text" class="form-control"
                                    placeholder="Pincode">
                            </div>
                        </div>

                        {{-- ACTION BUTTONS --}}
                        <div class="d-flex justify-content-between">
                            <button wire:click="goToStep('profile')"
                                wire:loading.attr="disabled"
                                class="btn btn-secondary">

                                <span wire:loading.remove wire:target="goToStep">
                                    ← Back
                                </span>
                                <span wire:loading wire:target="goToStep">
                                    <span class="spinner-border spinner-border-sm"></span>
                                </span>
                            </button>

                            <button wire:click="saveBilling"
                                wire:loading.attr="disabled"
                                class="btn btn-primary">

                                <span wire:loading.remove wire:target="saveBilling">
                                    Save & Next →
                                </span>
                                <span wire:loading wire:target="saveBilling">
                                    <span class="spinner-border spinner-border-sm"></span> Processing...
                                </span>
                            </button>
                        </div>
                        @endif


                        {{-- SUBSCRIPTION --}}
                        {{-- STEP 3 : SUBSCRIPTION --}}
                        @if ($step === 'subscription')
                        <h5 class="fw-bold mb-4">Step 3: Choose Your Current Plan</h5>

                        <div class="row g-4">

                            @forelse ($plans as $p)
                            <div class="col-md-4">
                                <input type="radio"
                                    class="btn-check"
                                    id="plan{{ $p->id }}"
                                    wire:model="plan"
                                    value="{{ $p->id }}">

                                <label class="card shadow-sm plan-card h-100 text-center p-4 border"
                                    for="plan{{ $p->id }}">

                                    <div class="plan-check-indicator">
                                        <i class="bi bi-check"></i>
                                    </div>

                                    <h5 class="fw-bold text-primary mb-2">{{ $p->plan_name }}</h5>

                                    <p class="text-muted small mb-3">
                                        {{ $p->plan_description ?? 'No description available.' }}
                                    </p>

                                    <h6 class="fw-bold text-success mb-0">
                                        ₹{{ $p->plan_sale_price ?? $p->plan_amount }}
                                        @if($p->plan_hour)
                                        / {{ $p->plan_hour }} hrs
                                        @endif
                                    </h6>

                                    @if($p->plan_discount > 0)
                                    <small class="text-danger d-block mt-1">
                                        {{ $p->plan_discount }}% OFF
                                    </small>
                                    @endif
                                </label>
                            </div>
                            @empty
                            <p class="text-muted text-center">No subscription plans available.</p>
                            @endforelse

                            @error('plan')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <hr class="my-4">

                        {{-- PLAN VALIDITY --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Plan Validity <span class="text-danger">*</span>
                            </label>
                            <select wire:model="plan_validity" class="form-select">
                                <option value="">Select Validity</option>
                                <option value="1 Month">1 Month</option>
                                <option value="3 Months">3 Months</option>
                                <option value="6 Months">6 Months</option>
                                <option value="12 Months">12 Months</option>
                            </select>

                            @error('plan_validity')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- ACTION BUTTONS --}}
                        <div class="d-flex justify-content-between">
                            <button
                                wire:click="goToStep('billing')"
                                wire:loading.attr="disabled"
                                class="btn btn-secondary">

                                <span wire:loading.remove wire:target="goToStep">
                                    ← Back
                                </span>
                                <span wire:loading wire:target="goToStep">
                                    <span class="spinner-border spinner-border-sm"></span>
                                </span>
                            </button>

                            <button
                                wire:click="saveSubscription"
                                wire:loading.attr="disabled"
                                class="btn btn-primary">

                                <span wire:loading.remove wire:target="saveSubscription">
                                    Save & Finish →
                                </span>
                                <span wire:loading wire:target="saveSubscription">
                                    <span class="spinner-border spinner-border-sm"></span> Processing...
                                </span>
                            </button>
                        </div>
                        @endif


                    </div>
                </div>
            </div>
        </div>
    </div>

</div>