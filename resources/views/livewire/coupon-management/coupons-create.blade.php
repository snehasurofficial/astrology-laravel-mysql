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

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            margin-top: 0.5rem;
        }

        .tag-item {
            background: #eff6ff;
            border-radius: 999px;
            padding: 0.15rem 0.6rem;
            font-size: 0.75rem;
            color: #1d4ed8;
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

                                    <div class="col-md-6">
                                        <label class="form-label required">Discount Type</label>
                                        <div class="switcher">
                                            <input type="radio" id="discount_percentage" value="percentage"
                                                wire:model.defer="discount_type">
                                            <label for="discount_percentage">Percentage</label>
                                            <input type="radio" id="discount_fixed" value="fixed"
                                                wire:model.defer="discount_type">
                                            <label for="discount_fixed">Fixed Amount</label>
                                        </div>
                                        @error('discount_type')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label required">Discount Value</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-percent icon"></i>
                                            <input type="number" step="0.01" min="0" class="form-control @error('discount_value') is-invalid @enderror"
                                                wire:model.defer="discount_value" placeholder="e.g., 10 or 500">
                                        </div>
                                        @error('discount_value')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Max Discount Amount</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-indian-rupee-sign icon"></i>
                                            <input type="number" step="0.01" min="0" class="form-control @error('maximum_discount_amount') is-invalid @enderror"
                                                wire:model.defer="maximum_discount_amount" placeholder="Optional cap">
                                        </div>
                                        @error('maximum_discount_amount')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        <div class="helper">Used mainly with percentage discounts</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Value & Usage Details -->
                            <div class="form-section">
                                <div class="form-section-title">
                                    <i class="fa-solid fa-clipboard-check text-primary me-1"></i> Order & Usage Conditions
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Minimum Order Value</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-indian-rupee-sign icon"></i>
                                            <input type="number" step="0.01" min="0" class="form-control @error('minimum_order_value') is-invalid @enderror"
                                                wire:model.defer="minimum_order_value" placeholder="e.g., 1000">
                                        </div>
                                        @error('minimum_order_value')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Maximum Order Value</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-indian-rupee-sign icon"></i>
                                            <input type="number" step="0.01" min="0" class="form-control @error('maximum_order_value') is-invalid @enderror"
                                                wire:model.defer="maximum_order_value" placeholder="Optional upper cap">
                                        </div>
                                        @error('maximum_order_value')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Total Usage Limit</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-repeat icon"></i>
                                            <input type="number" min="1" class="form-control @error('total_usage_limit') is-invalid @enderror"
                                                wire:model.defer="total_usage_limit" placeholder="Global limit">
                                        </div>
                                        @error('total_usage_limit')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Per User Limit</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-user-check icon"></i>
                                            <input type="number" min="1" class="form-control @error('per_user_limit') is-invalid @enderror"
                                                wire:model.defer="per_user_limit" placeholder="Per customer">
                                        </div>
                                        @error('per_user_limit')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label mb-2">Applicable Products</label>
                                        <div wire:ignore>
                                            <select id="coupon-products-select" multiple
                                                class="form-control @error('selected_products') is-invalid @enderror">
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('selected_products')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        <div class="helper">Leave empty to apply based on categories or globally.</div>

                                        @if (count($selected_products))
                                            <div class="tag-list">
                                                @foreach ($products->whereIn('id', $selected_products) as $product)
                                                    <span class="tag-item">{{ $product->name }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label mb-2">Applicable Categories</label>
                                        <div wire:ignore>
                                            <select id="coupon-categories-select" multiple
                                                class="form-control @error('selected_categories') is-invalid @enderror">
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('selected_categories')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        <div class="helper">Leave both products and categories empty for a global coupon.</div>

                                        @if (count($selected_categories))
                                            <div class="tag-list">
                                                @foreach ($categories->whereIn('id', $selected_categories) as $category)
                                                    <span class="tag-item">{{ $category->name }}</span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Status & Active Window -->
                            <div class="form-section">
                                <div class="form-section-title">Status & Active Window</div>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Coupon Status</label>
                                        <div class="switcher">
                                            <input type="radio" id="active" name="is_active" value="1" wire:model.defer="is_active">
                                            <label for="active">Active</label>
                                            <input type="radio" id="inactive" name="is_active" value="0" wire:model.defer="is_active">
                                            <label for="inactive">Inactive</label>
                                        </div>
                                        @error('is_active')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Start Date &amp; Time</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-calendar-days icon"></i>
                                            <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror"
                                                wire:model.defer="start_date">
                                        </div>
                                        @error('start_date')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Expiry Date &amp; Time</label>
                                        <div class="input-icon">
                                            <i class="fa-solid fa-calendar-check icon"></i>
                                            <input type="datetime-local" class="form-control @error('expiry_date') is-invalid @enderror"
                                                wire:model.defer="expiry_date">
                                        </div>
                                        @error('expiry_date')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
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
    </div>
</div>

@push('scripts')
    <script src="{{ asset('assets/vendors/js/select2.min.js') }}"></script>
    <script>
        document.addEventListener('livewire:init', initCouponSelect2);
        document.addEventListener('livewire:navigated', initCouponSelect2);

        function initCouponSelect2() {
            if (!window.jQuery || !jQuery.fn.select2) {
                return;
            }

            const productsSelect = jQuery('#coupon-products-select');
            const categoriesSelect = jQuery('#coupon-categories-select');

            // Destroy previous instances to avoid duplicates on navigation
            if (productsSelect.hasClass('select2-hidden-accessible')) {
                productsSelect.select2('destroy');
            }
            if (categoriesSelect.hasClass('select2-hidden-accessible')) {
                categoriesSelect.select2('destroy');
            }

            productsSelect.select2({
                width: '100%',
                placeholder: 'Select products',
            }).off('change').on('change', function () {
                const selected = jQuery(this).val() || [];
                $wire.set('selected_products', selected.map(Number));
            });

            categoriesSelect.select2({
                width: '100%',
                placeholder: 'Select categories',
            }).off('change').on('change', function () {
                const selected = jQuery(this).val() || [];
                $wire.set('selected_categories', selected.map(Number));
            });

            // Set initial values from Livewire state
            const initialProducts = @json($selected_products ?? []);
            const initialCategories = @json($selected_categories ?? []);

            productsSelect.val(initialProducts).trigger('change', {silent: true});
            categoriesSelect.val(initialCategories).trigger('change', {silent: true});
        }
    </script>
@endpush
