@php
$flow = ['profile','password','billing','subscription'];
$current = array_search($step,$flow)+1;
$total = count($flow);
$percent = ($current/$total)*100;
@endphp

<div class="card shadow-sm">

    {{-- TABS --}}
    <ul class="nav nav-tabs text-center">
        @foreach($flow as $f)
        <li class="nav-item flex-fill">
            <a
                wire:click.prevent="goToStep('{{ $f }}')"
                class="nav-link {{ $step==$f?'active':'' }}
                {{ empty($completed_steps[$f]) && $step!=$f ? 'disabled text-muted' : '' }}"
                style="cursor: {{ empty($completed_steps[$f]) && $step!=$f ? 'not-allowed' : 'pointer' }}">
                {{ ucfirst($f) }}
            </a>
        </li>
        @endforeach
    </ul>

    {{-- PROGRESS --}}
    <div class="p-4">
        <div class="progress" style="height:8px;">
            <div class="progress-bar bg-primary" style="width:{{ $percent }}%"></div>
        </div>
        <div class="text-end small text-muted mt-1">
            Step {{ $current }} of {{ $total }}
        </div>
    </div>

    <div class="card-body p-4">

        {{-- ================= PROFILE ================= --}}
        @if($step=='profile')
        <h5 class="fw-bold mb-4">Personal Information</h5>

        {{-- NAME --}}
        <div class="row g-3 mb-3">
            <div class="col-md-2">
                <select wire:model="title" class="form-select">
                    <option>Mr</option><option>Mrs</option><option>Ms</option>
                </select>
            </div>
            <div class="col-md-4">
                <input wire:model="first_name" class="form-control" placeholder="First Name">
                @error('first_name')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="col-md-3">
                <input wire:model="middle_name" class="form-control" placeholder="Middle Name">
            </div>
            <div class="col-md-3">
                <input wire:model="last_name" class="form-control" placeholder="Last Name">
                @error('last_name')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
        </div>

        {{-- EMAIL --}}
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <input wire:model="primary_email" type="email" class="form-control" placeholder="Primary Email">
                @error('primary_email')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="col-md-6">
                <input wire:model="alt_email" type="email" class="form-control" placeholder="Secondary Email">
            </div>
        </div>

        {{-- DOB + PHONE --}}
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <input wire:model="dob" type="date" class="form-control">
                @error('dob')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="col-md-6">
                <input wire:model="cell_phone" class="form-control" placeholder="Mobile Number">
                @error('cell_phone')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
        </div>

        {{-- HOW DID YOU KNOW --}}
        <div class="mb-3">
            <select wire:model="how_did_know" class="form-select">
                <option value="">How did you hear about us?</option>
                <option>Google</option>
                <option>Facebook</option>
                <option>LinkedIn</option>
                <option>YouTube</option>
                <option>Word of Mouth</option>
                <option>Other</option>
            </select>
            @error('how_did_know')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        {{-- NEWSLETTER --}}
        <div class="mb-4">
            <label class="fw-semibold">Subscribe to Newsletter</label>
            <div class="d-flex gap-4">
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

        <div class="text-end">
            <button wire:click="saveProfile"
                    wire:loading.attr="disabled"
                    class="btn btn-primary">

                <span wire:loading.remove wire:target="saveProfile">Next →</span>
                <span wire:loading wire:target="saveProfile">
                    <span class="spinner-border spinner-border-sm"></span> Processing...
                </span>
            </button>
        </div>
        @endif

        {{-- ================= PASSWORD ================= --}}
        @if($step=='password')
        <h5 class="fw-bold mb-4">Account Security</h5>

        <div class="mb-3">
            <input wire:model="password" type="password" class="form-control" placeholder="Password">
            @error('password')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="mb-4">
            <input wire:model="password_confirmation" type="password" class="form-control" placeholder="Confirm Password">
            @error('password_confirmation')<small class="text-danger">{{ $message }}</small>@enderror
        </div>

        <div class="d-flex justify-content-between">
            <button wire:click="goToStep('profile')"
                    wire:loading.attr="disabled"
                    class="btn btn-secondary">← Back</button>

            <button wire:click="savePassword"
                    wire:loading.attr="disabled"
                    class="btn btn-primary">

                <span wire:loading.remove wire:target="savePassword">Next →</span>
                <span wire:loading wire:target="savePassword">
                    <span class="spinner-border spinner-border-sm"></span> Processing...
                </span>
            </button>
        </div>
        @endif

        {{-- ================= BILLING ================= --}}
        @if($step=='billing')
        <h5 class="fw-bold mb-4">Billing Details</h5>

        <input wire:model="street" class="form-control mb-3" placeholder="Street Address">

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <input wire:model="city" class="form-control" placeholder="City">
                @error('city')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="col-md-6">
                <input wire:model="state" class="form-control" placeholder="State">
                @error('state')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <select wire:model="country" class="form-select">
                    <option value="">Select Country</option>
                    @foreach($countries as $c)
                        <option value="{{ $c->id }}">{{ $c->country_name }}</option>
                    @endforeach
                </select>
                @error('country')<small class="text-danger">{{ $message }}</small>@enderror
            </div>
            <div class="col-md-6">
                <input wire:model="zipcode" class="form-control" placeholder="Zip Code">
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <button wire:click="goToStep('password')" class="btn btn-secondary">← Back</button>

            <button wire:click="saveBilling"
                    wire:loading.attr="disabled"
                    class="btn btn-primary">

                <span wire:loading.remove wire:target="saveBilling">Next →</span>
                <span wire:loading wire:target="saveBilling">
                    <span class="spinner-border spinner-border-sm"></span> Processing...
                </span>
            </button>
        </div>
        @endif

        {{-- ================= SUBSCRIPTION ================= --}}
        @if($step=='subscription')
        <h5 class="fw-bold mb-4">Choose Your Plan</h5>

        <div class="row g-3">
            @foreach($plans as $p)
            <div class="col-md-4">
                <input type="radio"
                       wire:model="plan"
                       value="{{ $p->id }}"
                       class="btn-check"
                       id="p{{ $p->id }}">

                <label for="p{{ $p->id }}" class="card p-3 h-100 text-center">
                    <h6 class="fw-bold">{{ $p->plan_name }}</h6>
                    <p class="small text-muted">{{ $p->plan_description }}</p>
                    <h5 class="text-primary">₹{{ $p->plan_sale_price }}</h5>
                </label>
            </div>
            @endforeach
        </div>
        @error('plan')<small class="text-danger">{{ $message }}</small>@enderror

        <select wire:model="plan_validity" class="form-select mt-3">
            <option value="">Plan Validity</option>
            <option>1 Month</option>
            <option>3 Months</option>
            <option>6 Months</option>
            <option>12 Months</option>
        </select>
        @error('plan_validity')<small class="text-danger">{{ $message }}</small>@enderror

        <div class="d-flex justify-content-between mt-4">
            <button wire:click="goToStep('billing')" class="btn btn-secondary">← Back</button>

            <button wire:click="saveSubscription"
                    wire:loading.attr="disabled"
                    class="btn btn-success">

                <span wire:loading.remove wire:target="saveSubscription">
                    Subscribe via PayPal →
                </span>
                <span wire:loading wire:target="saveSubscription">
                    <span class="spinner-border spinner-border-sm"></span> Redirecting…
                </span>
            </button>
        </div>
        @endif

    </div>
</div>
