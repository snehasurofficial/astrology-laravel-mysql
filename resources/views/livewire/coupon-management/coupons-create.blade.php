<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center justify-content-between w-100">
            <div>
                <div class="page-header-title">
                    <h5 class="m-b-10">Manage Coupons</h5>
                    <small class="text-muted d-block">Add or Modify Coupon Details</small>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('coupons.index') }}" wire:navigate>Coupon List</a>
                    </li>
                    <li class="breadcrumb-item active">Add / Update</li>
                </ul>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('coupons.index') }}" wire:navigate class="btn btn-light btn-sm border">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back
                </a>
                <button form="couponForm" type="submit" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Save Coupon
                </button>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        .card.stretch {
            border-radius: 14px;
            border: 1px solid #eef0f3;
        }

        .form-section {
            background: #fafbff;
            border: 1px dashed #e6e9f2;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-bottom: 1rem;
        }

        .form-section-title {
            font-weight: 600;
            color: #334155;
            margin-bottom: 1rem;
        }

        .input-icon {
            position: relative;
        }

        .input-icon .icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.9rem;
            color: #6b7280;
            pointer-events: none;
        }

        .input-icon input,
        .input-icon textarea {
            padding-left: 2rem !important;
        }

        .helper {
            font-size: 0.8rem;
            color: #6b7280;
        }

        .switcher {
            display: inline-flex;
            border: 1px solid #e5e7eb;
            border-radius: 999px;
            overflow: hidden;
        }

        .switcher input {
            display: none;
        }

        .switcher label {
            padding: .45rem .9rem;
            cursor: pointer;
            font-size: .9rem;
            color: #64748b;
            user-select: none;
        }

        .switcher input:checked+label {
            background: #0ea5e9;
            color: #fff;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, #fff, #eef0f3, #fff);
            margin: 1rem 0;
        }

        .required::after {
            content: " *";
            color: #ef4444;
        }

        .invalid-feedback {
            font-size: 0.8rem;
            color: #ef4444;
            margin-top: 0.25rem;
        }

        .is-invalid {
            border-color: #ef4444 !important;
            background-color: #fff5f5;
        }

        .plans-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }

        .plan-pill {
            display: inline-flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 30px;
            padding: 0.4rem 0.85rem;
            font-size: 0.875rem;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            user-select: none;
        }

        .plan-pill:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .plan-pill input {
            display: none;
        }

        .plan-pill input:checked+span {
            color: #0ea5e9;
            font-weight: 600;
        }

        .plan-pill input:checked+span::before {
            content: "✔ ";
            font-size: 0.8rem;
            color: #0d6efd;
        }

        .plan-pill i {
            color: #64748b;
            font-size: 0.8rem;
        }
    </style>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-4">
                        <form id="couponForm" wire:submit.prevent="saveCoupon">

                            <!-- Coupon Info -->
                            <div class="form-section">
                                <div class="form-section-title">Coupon Information</div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label required">Coupon Name</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-ticket icon"></i>
                                            <input type="text" class="form-control @error('coupon_name') is-invalid @enderror"
                                                wire:model.defer="coupon_name" placeholder="Coupon Name">
                                        </div>
                                        @error('coupon_name')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label required">Coupon Code</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-hashtag icon"></i>
                                            <input type="text" class="form-control @error('coupon_code') is-invalid @enderror"
                                                wire:model.defer="coupon_code" placeholder="Coupon Code">
                                        </div>
                                        @error('coupon_code')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label required">Discount (%)</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-percent icon"></i>
                                            <input type="number" class="form-control @error('discount') is-invalid @enderror"
                                                wire:model.defer="discount" placeholder="e.g., 10">
                                        </div>
                                        @error('discount')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Valid From</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-calendar-days icon"></i>
                                            <input type="date" class="form-control @error('valid_from') is-invalid @enderror"
                                                wire:model.defer="valid_from">
                                        </div>
                                        @error('valid_from')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        <div class="helper">Leave empty for no restriction</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Valid To</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-calendar-check icon"></i>
                                            <input type="date" class="form-control @error('valid_to') is-invalid @enderror"
                                                wire:model.defer="valid_to">
                                        </div>
                                        @error('valid_to')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Usage Details -->
                            <div class="form-section">
                                <div class="form-section-title">
                                    <i class="fa-solid fa-clipboard-check text-primary me-1"></i> Usage Details
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">No. of Uses (optional)</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-repeat icon"></i>
                                            <input type="number" class="form-control @error('usage_limit') is-invalid @enderror"
                                                wire:model.defer="usage_limit" placeholder="e.g., 10">
                                        </div>
                                        @error('usage_limit')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        <div class="helper">Maximum number of times this coupon can be used</div>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label mb-2">Applicable Plans</label>
                                        @if (count($plans))
                                            <div class="plans-wrap">
                                                @foreach ($plans as $plan)
                                                    <label class="plan-pill">
                                                        <input type="checkbox" wire:model="selected_plans"
                                                            value="{{ $plan->id }}">
                                                        <span><i
                                                                class="fa-solid fa-cube me-1"></i>{{ $plan->plan_name }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-muted small fst-italic">
                                                <i class="fa-solid fa-info-circle me-1"></i> No plans found.
                                            </div>
                                        @endif
                                        @error('selected_plans')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="form-section">
                                <div class="form-section-title">Status</div>
                                <div class="switcher">
                                    <input type="radio" id="active" name="status" value="1" wire:model.defer="status">
                                    <label for="active">Active</label>
                                    <input type="radio" id="inactive" name="status" value="0" wire:model.defer="status">
                                    <label for="inactive">Inactive</label>
                                </div>
                                @error('status')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Note -->
                            <div class="form-section">
                                <div class="form-section-title">Note (optional)</div>
                                <div class="input-icon">
                                    <i class="fa-solid fa-align-left icon"></i>
                                    <textarea class="form-control @error('note') is-invalid @enderror"
                                        rows="3" wire:model.defer="note"
                                        placeholder="Additional details about the coupon"></textarea>
                                </div>
                                @error('note')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="button" wire:click="cancel" class="btn btn-soft">Cancel</button>
                                <button type="submit" class="btn btn-primary">
                                    {{ $isEdit ? 'Update Coupon' : 'Save Coupon' }}
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
