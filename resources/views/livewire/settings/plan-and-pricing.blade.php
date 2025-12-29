<div class="nxl-content">

    <!-- Page Header -->
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center justify-content-between w-100">
            <div>
                <div class="page-header-title">
                    <h5 class="m-b-10">Manage Plans & Pricing</h5>
                    <small class="text-muted d-block">Add / Update Plan & Pricing</small>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('plans') }}" wire:navigate>Plan List</a>
                    </li>
                    <li class="breadcrumb-item">Add / Update</li>
                </ul>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('plans') }}" wire:navigate class="btn btn-light btn-sm border">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back
                </a>
                <button form="planForm" type="submit" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Save Plan
                </button>
            </div>
        </div>
    </div>



    <!-- Custom polish -->
    <style>
        .card.stretch {
            border: 1px solid #eef0f3;
            border-radius: 14px;
        }

        .card-body {
            padding: 1.25rem 1.25rem 1.5rem;
        }

        .form-section-title {
            font-size: .95rem;
            font-weight: 600;
            letter-spacing: .2px;
            margin: .75rem 0 1rem;
            color: #334155;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .form-section {
            background: #fafbff;
            border: 1px dashed #e6e9f2;
            border-radius: 12px;
            padding: 1rem;
        }

        .input-icon {
            position: relative;
        }

        .input-icon>.icon {
            position: absolute;
            left: .75rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: .9rem;
            opacity: .6;
        }

        .input-icon>input,
        .input-icon>textarea {
            padding-left: 2rem !important;
        }

        .helper {
            font-size: .8rem;
            color: #6b7280;
        }

        .chip {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .35rem .6rem;
            background: #eef6ff;
            border: 1px solid #dbeafe;
            color: #1d4ed8;
            border-radius: 999px;
            font-size: .8rem;
            transition: all .2s ease-in-out;
        }

        .chip strong {
            transition: all .3s ease-in-out;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, #fff, #eef0f3, #fff);
            margin: 1rem 0;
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

        .btn-soft {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
        }

        .required::after {
            content: " *";
            color: #ef4444;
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
    </style>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body">

                        <!-- Top summary bar -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                            <div class="chip">
                                <span>Sale Price Preview:</span>
                                <strong wire:transition.fade>${{ $plan_sale_price ?: '0.00' }}</strong>
                            </div>
                            <div class="text-muted helper">
                                Fields marked with <span class="text-danger">*</span> are required
                            </div>
                        </div>

                        <!-- Livewire Form -->
                        <form id="planForm" wire:submit.prevent="savePlan">

                            <!-- Pricing -->
                            <div class="form-section">
                                <div class="form-section-title">Pricing</div>
                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <label class="form-label required">Plan Hour</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-hourglass-start icon"></i>
                                            <input type="text" class="form-control" wire:model.defer="plan_hour"
                                                placeholder="e.g., 1, 2, 3...">
                                        </div>
                                        @error('plan_hour')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label required">Plan Amount</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-dollar-sign icon"></i>

                                            <!-- live model binding -->
                                            <input type="number" step="0.01" class="form-control"
                                                wire:model.live="plan_amount" placeholder="Base amount">
                                        </div>
                                        <div class="helper">Original price before discount</div>
                                        @error('plan_amount')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label required">Plan Discount (%)</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-percent icon"></i>
                                            <!-- live model binding -->
                                            <input type="number" step="0.01" class="form-control"
                                                wire:model.live="plan_discount" placeholder="0 - 100">
                                        </div>
                                        @error('plan_discount')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Plan Sale Price</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-tag icon"></i>
                                            <input type="number" step="0.01" class="form-control bg-light"
                                                wire:model="plan_sale_price" readonly>
                                        </div>
                                        <div class="helper">Auto-calculated: Amount − (Amount × Discount%)</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label required">Extra Hour Charges</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-plus icon"></i>
                                            <input type="number" step="0.01" class="form-control"
                                                wire:model.defer="extra_hour_charges" placeholder="e.g., 150">
                                        </div>
                                        @error('extra_hour_charges')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>
                            </div>

                            <div class="divider"></div>

                            <!-- Details -->
                            <div class="form-section">
                                <div class="form-section-title">Details</div>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label required">Plan Validity (in days)</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-calendar-days icon"></i>
                                            <input type="number" class="form-control" wire:model.defer="plan_validity"
                                                placeholder="e.g., 30">
                                        </div>
                                        @error('plan_validity')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Plan Name (optional)</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-pen-nib icon"></i>
                                            <input type="text" class="form-control" wire:model.defer="plan_name"
                                                placeholder="e.g., Silver / Gold">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <label class="form-label">Plan Description</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-align-left icon"></i>
                                            <textarea class="form-control" rows="3" wire:model.defer="plan_description"
                                                placeholder="Short description of the plan"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="divider"></div>

                            <!-- Status -->
                            <div class="form-section">
                                <div class="form-section-title">Status</div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="switcher">
                                        <input type="radio" id="statusActive" name="status" value="1"
                                            wire:model.defer="status">
                                        <label for="statusActive">Active</label>
                                        <input type="radio" id="statusInactive" name="status" value="0"
                                            wire:model.defer="status">
                                        <label for="statusInactive">Inactive</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="button" class="btn btn-soft" wire:click="cancel">Cancel</button>
                                <button type="submit" class="btn btn-primary">Save Plan</button>
                            </div>
                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
