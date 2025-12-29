<div class="nxl-content">

    <style>
        .plan-card {
            transition: all 0.25s ease;
            cursor: pointer;
            border-radius: 10px;
        }

        .plan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
            border-color: #0d6efd;
        }

        .btn-check:checked+.plan-card {
            border: 2px solid #0d6efd;
            background-color: #f0f8ff;
            box-shadow: 0 0 10px rgba(13, 110, 253, 0.3);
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

    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Customers</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                <li class="breadcrumb-item">Create</li>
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
    <!-- [ page-header ] end -->

    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card border-top-0">

                    <!-- TAB MENU -->
                    <div class="card-header p-0">
                        <ul class="nav nav-tabs flex-wrap w-100 text-center customers-nav-tabs">

                            <li class="nav-item flex-fill border-top">
                                <a wire:click.prevent="goToStep('profile')"
                                    class="nav-link {{ $step == 'profile' ? 'active' : '' }}">
                                    Profile
                                </a>
                            </li>

                            <li class="nav-item flex-fill border-top">
                                <a wire:click.prevent="goToStep('password')"
                                    class="nav-link {{ $step == 'password' ? 'active' : '' }}
                                         {{ empty($completed_steps['profile']) ? 'disabled text-muted' : '' }}"
                                    style="cursor: {{ empty($completed_steps['profile']) ? 'not-allowed' : 'pointer' }};">
                                    Password
                                </a>
                            </li>

                            <li class="nav-item flex-fill border-top">
                                <a wire:click.prevent="goToStep('billing')"
                                    class="nav-link {{ $step == 'billing' ? 'active' : '' }}
                                      {{ empty($completed_steps['password']) ? 'disabled text-muted' : '' }}"
                                    style="cursor: {{ empty($completed_steps['password']) ? 'not-allowed' : 'pointer' }};">
                                    Billing & Shipping
                                </a>
                            </li>

                            <li class="nav-item flex-fill border-top">
                                <a wire:click.prevent="goToStep('subscription')"
                                    class="nav-link {{ $step == 'subscription' ? 'active' : '' }}
                                         {{ empty($completed_steps['billing']) ? 'disabled text-muted' : '' }}"
                                    style="cursor: {{ empty($completed_steps['billing']) ? 'not-allowed' : 'pointer' }};">
                                    Subscription
                                </a>
                            </li>

                            <li class="nav-item flex-fill border-top">
                                <a wire:click.prevent="goToStep('confirm')"
                                    class="nav-link {{ $step == 'confirm' ? 'active' : '' }}
                                        {{ empty($completed_steps['subscription']) ? 'disabled text-muted' : '' }}"
                                    style="cursor: {{ empty($completed_steps['subscription']) ? 'not-allowed' : 'pointer' }};">
                                    Confirm
                                </a>
                            </li>

                        </ul>

                    </div>

                    @php
                    $flow = ['profile', 'password', 'billing', 'subscription', 'confirm'];
                    $current = array_search($step, $flow) + 1;
                    $total = count($flow);
                    $percentage = ($current / $total) * 100;
                    @endphp

                    <!-- PROGRESS BAR -->
                    <div class="p-4 pb-0">
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-primary" style="width: {{ $percentage }}%"></div>
                        </div>
                        <div class="text-end small mt-1 text-muted">Step {{ $current }} of {{ $total }}
                        </div>
                    </div>

                    <!-- CIRCLE STEPS -->
                    <div class="px-4 d-flex align-items-center justify-content-between my-4">
                        @foreach ($flow as $key => $name)
                        <div class="d-flex flex-column align-items-center" style="min-width: 60px;">
                            <div
                                class="step-circle
                                    {{ $step == $name ? 'active' : '' }}
                                    {{ array_search($step, $flow) > $key ? 'completed' : '' }}">
                                {{ $key + 1 }}
                            </div>
                            <small class="text-muted mt-1" style="font-size: 12px;">
                                {{ ucfirst($name) }}
                            </small>
                        </div>

                        @if (!$loop->last)
                        <div class="step-line mx-2"></div>
                        @endif
                        @endforeach
                    </div>

                    <!-- FORM CONTENT -->
                    <div class="tab-content p-4">

                        {{-- STEP 1: PROFILE --}}
                        @if ($step == 'profile')
                        <h5 class="fw-bold mb-4">Personal Information</h5>

                        <!-- NAME -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label fw-semibold">
                                Name <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <div class="input-group">
                                    <select wire:model="title" class="form-select" style="max-width:100px;">
                                        <option>Mr</option>
                                        <option>Mrs</option>
                                        <option>Ms</option>
                                    </select>
                                    <input wire:model="first_name" type="text" class="form-control"
                                        placeholder="First Name">
                                    <input wire:model="middle_name" type="text" class="form-control"
                                        placeholder="Middle Name">
                                    <input wire:model="last_name" type="text" class="form-control"
                                        placeholder="Last Name">
                                </div>
                                @error('first_name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                                @error('last_name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div>

                        <!-- EMAIL -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">
                                Primary Email <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="primary_email" type="email" class="form-control"
                                    placeholder="Primary Email">
                                @error('primary_email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- SECONDARY EMAIL -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">Secondary Email</label>
                            <div class="col-lg-8">
                                <input wire:model="secondary_email" type="email" class="form-control"
                                    placeholder="Secondary Email">
                            </div>
                        </div>

                        <!-- DOB -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">
                                Date of Birth <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="dob" type="date" class="form-control">
                                @error('dob')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- PHONE -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">
                                Cell Phone <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="cell_phone" type="text" class="form-control"
                                    placeholder="Cell Phone">
                                @error('cell_phone')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- KNOW ABOUT US -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">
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
                                @error('how_did_know')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- NEWSLETTER -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">Subscribe to Newsletter</label>
                            <div class="col-lg-8 d-flex align-items-center gap-3">
                                <div class="form-check">
                                    <input type="radio" class="form-check-input" wire:model="newsletter"
                                        value="1">
                                    <label class="form-check-label">Yes</label>
                                </div>

                                <div class="form-check">
                                    <input type="radio" class="form-check-input" wire:model="newsletter"
                                        value="0">
                                    <label class="form-check-label">No</label>
                                </div>
                            </div>
                        </div>

                        <!-- NEXT -->
                        <div class="text-end">
                            <button wire:click="saveProfile" wire:loading.attr="disabled"
                                class="btn btn-primary">

                                <span wire:loading.remove wire:target="saveProfile">Next →</span>
                                <span wire:loading wire:target="saveProfile">
                                    <span class="spinner-border spinner-border-sm"></span> Processing...
                                </span>
                            </button>
                        </div>
                        @endif


                        {{-- STEP 2: PASSWORD --}}
                        @if ($step == 'password')
                        <h5 class="fw-bold mb-4">Set Password</h5>

                        <!-- PASSWORD -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">
                                Password <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="password" type="password" class="form-control"
                                    placeholder="Enter Password">
                                @error('password')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- CONFIRM -->
                        <div class="row mb-4">
                            <label class="col-lg-4 col-form-label">
                                Confirm Password <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="password_confirmation" type="password" class="form-control"
                                    placeholder="Confirm Password">
                                @error('password_confirmation')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- BUTTONS -->
                        <div class="d-flex justify-content-between">
                            <button wire:click="goToStep('profile')" wire:loading.attr="disabled"
                                class="btn btn-secondary">

                                <span wire:loading.remove wire:target="goToStep">← Back</span>
                                <span wire:loading wire:target="goToStep">
                                    <span class="spinner-border spinner-border-sm"></span>
                                </span>
                            </button>

                            <button wire:click="savePassword" wire:loading.attr="disabled"
                                class="btn btn-primary">

                                <span wire:loading.remove wire:target="savePassword">Next →</span>
                                <span wire:loading wire:target="savePassword">
                                    <span class="spinner-border spinner-border-sm"></span> Processing...
                                </span>
                            </button>
                        </div>
                        @endif

                        {{-- STEP 3: BILLING --}}
                        @if ($step == 'billing')
                        <h5 class="fw-bold mb-4">Billing & Shipping</h5>

                        <!-- STREET -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">Street</label>
                            <div class="col-lg-8">
                                <input wire:model="street" type="text" class="form-control"
                                    placeholder="Street Address">
                            </div>
                        </div>

                        <!-- CITY -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">
                                City <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <input wire:model="city" type="text" class="form-control" placeholder="City">
                                @error('city')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- STATE -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">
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

                        <!-- COUNTRY -->
                        <div class="row mb-3">
                            <label class="col-lg-4 col-form-label">
                                Country <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-8">
                                <select wire:model="country" class="form-select">
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $country)
                                    <option value="{{ $country->id}}">{{ $country->country_name}}</option>
                                    @endforeach


                                </select>
                                @error('country')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- ZIPCODE -->
                        <div class="row mb-4">
                            <label class="col-lg-4 col-form-label">Zipcode</label>
                            <div class="col-lg-8">
                                <input wire:model="zipcode" type="text" class="form-control"
                                    placeholder="Zipcode">
                            </div>
                        </div>

                        <!-- BUTTONS -->
                        <div class="d-flex justify-content-between">
                            <button wire:click="goToStep('password')" wire:loading.attr="disabled"
                                class="btn btn-secondary">
                                <span wire:loading.remove wire:target="goToStep">← Back</span>
                                <span wire:loading wire:target="goToStep">
                                    <span class="spinner-border spinner-border-sm"></span>
                                </span>
                            </button>

                            <button wire:click="saveBilling" wire:loading.attr="disabled"
                                class="btn btn-primary">

                                <span wire:loading.remove wire:target="saveBilling">Next →</span>
                                <span wire:loading wire:target="saveBilling">
                                    <span class="spinner-border spinner-border-sm"></span> Processing...
                                </span>
                            </button>
                        </div>
                        @endif

                        {{-- STEP 4: SUBSCRIPTION --}}
                        @if ($step == 'subscription')
                        <h5 class="fw-bold mb-4">Step 2: Choose Your Current Plan</h5>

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

                        <!-- PLAN VALIDITY -->
                        <div class="mb-3">
                            <label class="form-label">
                                Plan Validity <span class="text-danger">*</span>
                            </label>
                            <select wire:model="plan_validity" class="form-select">
                                <option value="">Select Validity</option>
                                <option>1 Month</option>
                                <option>3 Months</option>
                                <option>6 Months</option>
                                <option>12 Months</option>
                            </select>
                            @error('plan_validity')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- BUTTONS -->
                        <div class="d-flex justify-content-between">
                            <button wire:click="goToStep('billing')" wire:loading.attr="disabled"
                                class="btn btn-secondary">

                                <span wire:loading.remove wire:target="goToStep">← Back</span>
                                <span wire:loading wire:target="goToStep">
                                    <span class="spinner-border spinner-border-sm"></span>
                                </span>
                            </button>

                            <button wire:click="saveSubscription" wire:loading.attr="disabled"
                                class="btn btn-primary">

                                <span wire:loading.remove wire:target="saveSubscription">Next →</span>
                                <span wire:loading wire:target="saveSubscription">
                                    <span class="spinner-border spinner-border-sm"></span> Processing...
                                </span>
                            </button>
                        </div>
                        @endif

                        {{-- STEP 5: CONFIRM --}}
                        @if ($step == 'confirm')
                        <h5 class="fw-bold mb-4">Confirm & Submit</h5>

                        <!-- ADMIN NOTE -->
                        <div class="mb-3">
                            <label>Admin Note</label>
                            <textarea wire:model="admin_note" class="form-control" rows="3" placeholder="Internal notes only"></textarea>
                        </div>

                        <!-- TERMS -->
                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input" id="termsCheck" wire:model="terms">
                            <label class="form-check-label" for="termsCheck">
                                I agree to the <a href="#">Terms & Conditions</a>.
                            </label>
                            @error('terms')
                            <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <!-- BUTTONS -->
                        <div class="d-flex justify-content-between">
                            <button wire:click="goToStep('subscription')" wire:loading.attr="disabled"
                                class="btn btn-secondary">

                                <span wire:loading.remove wire:target="goToStep">← Back</span>
                                <span wire:loading wire:target="goToStep">
                                    <span class="spinner-border spinner-border-sm"></span>
                                </span>
                            </button>

                            <button wire:click="submit" wire:loading.attr="disabled" class="btn btn-success">

                                <span wire:loading.remove wire:target="submit">Confirm</span>
                                <span wire:loading wire:target="submit">
                                    <span class="spinner-border spinner-border-sm"></span> Submitting...
                                </span>
                            </button>
                        </div>
                        @endif

                    </div><!-- tab-content end -->

                </div>
            </div>
        </div>
    </div>
    <!-- [ Main Content ] end -->

</div>
