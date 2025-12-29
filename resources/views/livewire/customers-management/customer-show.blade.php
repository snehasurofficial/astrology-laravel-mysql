    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Customers</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item">View</li>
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

                        <a href="{{ route('customer.create') }}" wire:navigate class="btn btn-primary">
                            <i class="feather-plus me-2"></i>
                            <span>Create Customer</span>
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
                <div class="col-xxl-4 col-xl-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="mb-4 text-center">
                                <div class="wd-150 ht-150 mx-auto mb-3 position-relative">
                                    <div class="avatar-image wd-150 ht-150 border border-5 border-gray-3">
                                        <img src="/assets/images/avatar/1.png" alt="" class="img-fluid">
                                    </div>
                                    @if ($user->status === 'Y')
                                    <div class="wd-10 ht-10 text-success rounded-circle position-absolute translate-middle"
                                        style="top: 76%; right: 10px">
                                        <i class="bi bi-patch-check-fill"></i>
                                    </div>
                                    @endif
                                </div>
                                <div class="mb-4">
                                    <a href="javascript:void(0);" class="fs-14 fw-bold d-block">
                                        {{ $user->full_name }}</a>
                                    <a href="javascript:void(0);"
                                        class="fs-12 fw-normal text-muted d-block">{{ $user->email }}</a>
                                </div>
                                <div class="fs-12 fw-normal text-muted text-center d-flex flex-wrap gap-3 mb-4">
                                    <div
                                        class="flex-fill py-3 px-4 rounded-1 d-none d-sm-block border border-dashed border-gray-5">
                                        <h6 class="fs-15 fw-bolder">28</h6>
                                        <p class="fs-12 text-muted mb-0">Total Task</p>
                                    </div>
                                    <div
                                        class="flex-fill py-3 px-4 rounded-1 d-none d-sm-block border border-dashed border-gray-5">
                                        <h6 class="fs-15 fw-bolder">38</h6>
                                        <p class="fs-12 text-muted mb-0">Completed Task</p>
                                    </div>
                                    <div
                                        class="flex-fill py-3 px-4 rounded-1 d-none d-sm-block border border-dashed border-gray-5">
                                        <h6 class="fs-15 fw-bolder">4</h6>
                                        <p class="fs-12 text-muted mb-0">Pending Task</p>
                                    </div>
                                </div>
                            </div>
                            <ul class="list-unstyled mb-4">
                                <li class="hstack justify-content-between mb-4">
                                    <span class="text-muted fw-medium hstack gap-3"><i
                                            class="feather-map-pin"></i>Location</span>
                                    <a href="javascript:void(0);"
                                        class="float-end">{{ ucfirst(strtolower($user->city)) ?? 'N/A' }},
                                        {{ ucfirst(strtolower($user->state)) ?? '' }}</a>
                                </li>
                                <li class="hstack justify-content-between mb-4">
                                    <span class="text-muted fw-medium hstack gap-3"><i
                                            class="feather-phone"></i>Phone</span>
                                    <a href="tel:{{ $user->mobile_no }}" class="float-end">{{ $user->mobile_no }}</a>
                                </li>
                                <li class="hstack justify-content-between mb-0">
                                    <span class="text-muted fw-medium hstack gap-3"><i
                                            class="feather-mail"></i>Email</span>
                                    <a href="javascript:void(0);" class="float-end">{{ $user->email }}</a>
                                </li>
                            </ul>
                            <div class="d-flex gap-2 text-center pt-4">
                                <a href="javascript:void(0);" wire:click="$dispatch('open-delete-modal')"
                                    class="w-50 btn btn-light-brand">
                                    <i class="feather-trash-2 me-2"></i>
                                    <span>Delete</span>
                                </a>
                                <a href="{{ route('customer.edit', $user->id) }}" wire:navigate
                                    class="w-50 btn btn-primary">
                                    <i class="feather-edit me-2"></i>
                                    <span>Edit Profile</span>
                                </a>
                            </div>
                        </div>
                    </div>


                </div>
                <div class="col-xxl-8 col-xl-8">
                    <div class="card border-top-0">
                        <div class="card-header p-0">
                            <ul class="nav nav-tabs flex-wrap w-100 text-center customers-nav-tabs" id="myTab"
                                role="tablist">
                                <li class="nav-item flex-fill border-top" role="presentation">
                                    <a class="nav-link active" style="cursor:pointer" data-bs-toggle="tab" data-bs-target="#overviewTab"
                                        role="tab">Overview</a>
                                </li>
                                <li class="nav-item flex-fill border-top" role="presentation">
                                    <a class="nav-link" style="cursor:pointer" data-bs-toggle="tab" data-bs-target="#billingTab"
                                        role="tab">Billing</a>
                                </li>
                                <li class="nav-item flex-fill border-top" role="presentation">
                                    <a class="nav-link" style="cursor:pointer" data-bs-toggle="tab" data-bs-target="#activityTab"
                                        role="tab">Activity</a>
                                </li>
                                <li class="nav-item flex-fill border-top" role="presentation">
                                    <a class="nav-link" style="cursor:pointer" data-bs-toggle="tab" data-bs-target="#subscriptionTab"
                                        role="tab">Subscription</a>
                                </li>
                                <li class="nav-item flex-fill border-top" role="presentation">
                                    <a class="nav-link" style="cursor:pointer" data-bs-toggle="tab" data-bs-target="#securityTab"
                                        role="tab">Security</a>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content">

                            <!-- OVERVIEW -->
                            <div class="tab-pane fade show active p-4" id="overviewTab" role="tabpanel">
                                {{-- <div class="about-section mb-5">
                    <div class="mb-4 d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold mb-0">Profile About:</h5>
                        <a href="{{ route('customer.edit', $user->id) }}" wire:navigate class="btn btn-sm btn-light-brand">Edit</a>
                            </div>

                            <p>{{ $user->about ?? 'No profile summary available.' }}</p>
                        </div> --}}

                        <div class="profile-details mb-5">
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0">Profile Details:</h5>
                                <a href="{{ route('customer.edit', $user->id) }}" wire:navigate
                                    class="btn btn-sm btn-light-brand">Edit Profile</a>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Full Name:</div>
                                <div class="col-sm-6 fw-semibold">{{ $user->first_name }}
                                    {{ $user->last_name }}
                                </div>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Surname:</div>
                                <div class="col-sm-6 fw-semibold">{{ $user->last_name ?? '—' }}</div>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Company:</div>
                                <div class="col-sm-6 fw-semibold">{{ $user->customer->business_name ?? '—' }}
                                </div>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Date of Birth:</div>
                                <div class="col-sm-6 fw-semibold">
                                    {{ isset($user->dob) && $user->dob instanceof \Carbon\Carbon ? $user->dob->format('d M, Y') : $user->dob ?? '—' }}
                                </div>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Mobile Number:</div>
                                <div class="col-sm-6 fw-semibold">{{ $user->mobile_no ?? '—' }}</div>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Email Address:</div>
                                <div class="col-sm-6 fw-semibold">{{ $user->email ?? '—' }}</div>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Location:</div>
                                <div class="col-sm-6 fw-semibold">{{ $user->city ?? '—' }},
                                    {{ $user->country->name ?? ($user->state ?? '—') }}
                                </div>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Joining Date:</div>
                                <div class="col-sm-6 fw-semibold">
                                    {{ $user->created_at ? $user->created_at->format('d M, Y') : '—' }}
                                </div>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Country:</div>
                                <div class="col-sm-6 fw-semibold">{{ $user->country->country_name ?? '—' }}
                                </div>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Communication:</div>
                                <div class="col-sm-6 fw-semibold">
                                    {{ implode(', ', array_filter([$user->email ? 'Email' : null, $user->mobile_no ? 'Phone' : null])) ?: '—' }}
                                </div>
                            </div>

                            <div class="row g-0 mb-4">
                                <div class="col-sm-6 text-muted">Allow Changes:</div>
                                <div class="col-sm-6 fw-semibold">
                                    {{ $user->customer->terms ?? false ? 'YES' : 'NO' }}
                                </div>
                            </div>

                            <div class="row g-0">
                                <div class="col-sm-6 text-muted">Website:</div>
                                <div class="col-sm-6 fw-semibold">
                                    @if (!empty($user->customer->business_website))
                                    <a href="{{ $user->customer->business_website }}"
                                        target="_blank">{{ $user->customer->business_website }}</a>
                                    @else
                                    —
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Personal / Business / Other / Internal -->
                        <div class="mb-4">
                            <h5 class="fw-bold">Business Information</h5>
                            <div class="row g-0 mb-2">
                                <div class="col-sm-4 text-muted">Business Name</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->customer->business_name ?? '—' }}
                                </div>
                            </div>
                            <div class="row g-0 mb-2">
                                <div class="col-sm-4 text-muted">Business Phone</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->customer->business_phone ?? '—' }}
                                </div>
                            </div>
                            <div class="row g-0">
                                <div class="col-sm-4 text-muted">Corporate Email IDs</div>
                                <div class="col-sm-8 fw-semibold">
                                    {{ $user->customer->corporate_email ?? '—' }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-bold">Other Information</h5>
                            <div class="row g-0 mb-2">
                                <div class="col-sm-4 text-muted">How did you get to know about us</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->customer->how_heard ?? '—' }}
                                </div>
                            </div>
                            <div class="row g-0 mb-2">
                                <div class="col-sm-4 text-muted">Preferences</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->customer->preferences ?? '—' }}
                                </div>
                            </div>
                            <div class="row g-0">
                                <div class="col-sm-4 text-muted">Newsletter</div>
                                <div class="col-sm-8 fw-semibold">
                                    {{ $user->customer->newsletter ?? false ? 'Yes' : 'No' }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <h5 class="fw-bold">For Internal Use Only</h5>
                            <div class="row g-0 mb-2">
                                <div class="col-sm-4 text-muted">Last Modified On</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->last_modified_date ?? 'N/A' }}
                                </div>
                            </div>
                            <div class="row g-0 mb-2">
                                <div class="col-sm-4 text-muted">Last Modified By</div>
                                <div class="col-sm-8 fw-semibold">
                                    {{ $user->last_modified_by ? App\Models\User::find($user->last_modified_by)->first_name . ' ' . App\Models\User::find($user->last_modified_by)->last_name : 'N/A' }}
                                </div>
                            </div>
                            <div class="row g-0 mb-2">
                                <div class="col-sm-4 text-muted">Manager</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->manager ?? 'N/A' }}</div>
                            </div>
                            <div class="row g-0">
                                <div class="col-sm-4 text-muted">Note</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->customer->admin_note ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- BILLING -->
                    <div class="tab-pane fade" id="billingTab" role="tabpanel">
                        <div class="p-4">
                            <div class="mb-4 d-flex align-items-center justify-content-between">
                                <h5 class="fw-bold mb-0">Account Information</h5>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-sm btn-danger">Additional Hour Credit History</a>
                                    <a class="btn btn-sm btn-warning">Usage History</a>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="row g-0 mb-2">
                                        <div class="col-6 text-muted">Last Payment Date</div>
                                        <div class="col-6 fw-semibold">
                                            {{ optional($user->customer)->last_payment_date ? \Carbon\Carbon::parse($user->customer->last_payment_date)->format('d M, Y H:i:s') : '—' }}
                                        </div>
                                    </div>
                                    <div class="row g-0 mb-2">
                                        <div class="col-6 text-muted">Current Plan</div>
                                        <div class="col-6 fw-semibold">
                                            {{ $user->customer->plan->plan_name ?? ($user->customer->plan_id ?? '—') }}
                                        </div>
                                    </div>
                                    <div class="row g-0 mb-2">
                                        <div class="col-6 text-muted">Plan Hours</div>
                                        <div class="col-6 fw-semibold">
                                            {{ $user->customer->plan_hours ?? ($user->customer->plan->plan_hour ?? '—') }}
                                        </div>
                                    </div>
                                    <div class="row g-0 mb-2">
                                        <div class="col-6 text-muted">Additional Hours</div>
                                        <div class="col-6 fw-semibold">
                                            {{ $user->customer->additional_hours ?? 0 }} Hours
                                        </div>
                                    </div>
                                    <div class="row g-0 mb-2">
                                        <div class="col-6 text-muted">Total Hours</div>
                                        <div class="col-6 fw-semibold">
                                            {{ ($user->customer->plan_hours ?? 0) + ($user->customer->additional_hours ?? 0) }}
                                        </div>
                                    </div>
                                    <div class="row g-0">
                                        <div class="col-6 text-muted">Remaining Hours</div>
                                        <div class="col-6 fw-semibold">
                                            {{ $user->customer->remaining_hours ?? ($user->customer->plan_hours ?? '—') }}
                                        </div>
                                    </div>
                                </div>

                                <div class="col-sm-6">
                                    <div class="row g-0 mb-2">
                                        <div class="col-6 text-muted">Next Payment Date</div>
                                        <div class="col-6 fw-semibold">
                                            {{ optional($user->customer)->next_payment_date ? \Carbon\Carbon::parse($user->customer->next_payment_date)->format('d M, Y H:i:s') : '—' }}
                                        </div>
                                    </div>
                                    <div class="row g-0 mb-2">
                                        <div class="col-6 text-muted">Next Plan</div>
                                        <div class="col-6 fw-semibold">{{ $user->customer->next_plan ?? '—' }}
                                        </div>
                                    </div>
                                    <div class="row g-0 mb-2">
                                        <div class="col-6 text-muted">Plan Points</div>
                                        <div class="col-6 fw-semibold">
                                            {{ $user->customer->plan_points ?? '—' }}
                                        </div>
                                    </div>
                                    <div class="row g-0 mb-2">
                                        <div class="col-6 text-muted">Additional Points</div>
                                        <div class="col-6 fw-semibold">
                                            {{ $user->customer->additional_points ?? 0 }}
                                        </div>
                                    </div>
                                    <div class="row g-0 mb-2">
                                        <div class="col-6 text-muted">Total Points</div>
                                        <div class="col-6 fw-semibold">
                                            {{ $user->customer->total_points ?? ($user->customer->plan_points ?? '—') }}
                                        </div>
                                    </div>
                                    <div class="row g-0">
                                        <div class="col-6 text-muted">Remaining Points</div>
                                        <div class="col-6 fw-semibold">
                                            {{ $user->customer->remaining_points ?? '—' }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-3">

                            <div class="subscription-plan px-4 pt-4">
                                <div class="mb-4 d-flex align-items-center justify-content-between">
                                    <h5 class="fw-bold mb-0">Subscription & Plan:</h5>
                                    <a
                                        class="btn btn-sm btn-light-brand">{{ $user->customer->plan_validity ?? '—' }}</a>
                                </div>

                                <div
                                    class="p-4 mb-4 d-xxl-flex d-xl-block d-md-flex align-items-center justify-content-between gap-4 border border-dashed border-gray-5 rounded-1">
                                    <div>
                                        <div class="fs-14 fw-bold text-dark mb-1">
                                            Your current plan is
                                            <a href="javascript:void(0);"
                                                class="badge bg-primary text-white ms-2">
                                                {{ $user->customer->plan->plan_name ?? 'No Plan' }}
                                            </a>
                                        </div>
                                        <div class="fs-12 text-muted">
                                            {{ $user->customer->plan->plan_description ?? '' }}
                                        </div>
                                    </div>

                                    <div class="my-3 my-xxl-0 my-md-3 my-md-0">
                                        <div class="fs-20 text-dark">
                                            <span class="fw-bold">
                                                {{ isset($user->customer->plan->plan_sale_price) ? '₹' . $user->customer->plan->plan_sale_price : '—' }}
                                            </span>
                                            <em class="fs-11 fw-medium"> / Month</em>
                                        </div>
                                        <div class="fs-12 text-muted mt-1">
                                            Billed {{ $user->customer->billing_cycle ?? 'Monthly' }}
                                        </div>
                                    </div>

                                    <div class="hstack gap-3">
                                        <a href="javascript:void(0);" class="text-danger">Cancel Plan</a>
                                        <a href="javascript:void(0);" class="btn btn-light-brand">Update
                                            Plan</a>
                                    </div>
                                </div>

                                <div class="row">
                                    @php
                                    $plans = \App\Models\Plan::take(3)->get();
                                    @endphp

                                    @foreach ($plans as $plan)
                                    <div class="col-xxl-4 col-xl-12 col-lg-4">
                                        <a href="javascript:void(0);"
                                            class="p-4 mb-4 d-block bg-soft-100 border border-dashed border-gray-5 rounded-1 @if (optional($user->customer->plan)->id === $plan->id) position-relative bg-soft-200 @endif">
                                            <h6 class="fs-13 fw-bold">{{ strtoupper($plan->plan_name) }}
                                            </h6>
                                            <p class="fs-12 fw-normal text-muted">
                                                {{ Str::limit($plan->plan_description, 120) }}
                                            </p>
                                            <div class="mt-4"><span
                                                    class="fs-16 fw-bold text-dark">₹{{ $plan->plan_sale_price }}</span>
                                                / <em class="fs-11 fw-medium">Month</em></div>

                                            @if (optional($user->customer->plan)->id === $plan->id)
                                            <div
                                                class="position-absolute top-0 start-50 translate-middle">
                                                <i
                                                    class="feather-check fs-12 bg-primary text-white p-1 rounded-circle"></i>
                                            </div>
                                            @endif
                                        </a>
                                    </div>
                                    @endforeach
                                </div>
                            </div>

                            <hr class="mt-2">

                            <!-- Payment Methods (if you have a table, put real data) -->
                            <div class="payment-methord px-4">
                                <div class="mb-4 d-flex align-items-center justify-content-between">
                                    <h5 class="fw-bold mb-0">Payment Methods:</h5>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-light-brand">Add
                                        Method</a>
                                </div>

                                @if (isset($user->customer->payment_methods) && is_array($user->customer->payment_methods))
                                <div class="row">
                                    @foreach ($user->customer->payment_methods as $method)
                                    <div class="col-xxl-6 col-xl-12 col-lg-6">
                                        <div
                                            class="px-4 py-2 mb-4 d-sm-flex justify-content-between border border-dashed border-gray-3 rounded-1">
                                            <div class="d-sm-flex align-items-center">
                                                <div class="wd-100">
                                                    <img src="{{ $method['brand_image'] ?? '/assets/images/payment/card-placeholder.svg' }}"
                                                        class="img-fluid" alt="">
                                                </div>
                                                <div class="ms-0 ms-sm-3">
                                                    <div class="text-dark fw-bold mb-2">
                                                        {{ $method['name'] ?? $user->first_name }}
                                                    </div>
                                                    <div class="mb-0 text-truncate-1-line">
                                                        {{ $method['masked'] ?? '**** **** **** ****' }}
                                                    </div>
                                                    <small
                                                        class="fs-10 fw-medium text-uppercase text-muted">Card
                                                        expires at {{ $method['exp'] ?? '—' }}</small>
                                                </div>
                                            </div>
                                            <div class="hstack gap-3 mt-3 mt-sm-0">
                                                <a href="javascript:void(0);"
                                                    class="text-danger">Delete</a>
                                                <a href="javascript:void(0);"
                                                    class="btn btn-sm btn-light">Edit</a>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                @else
                                <p class="text-muted px-4">No payment methods saved.</p>
                                @endif
                            </div>

                            <hr class="mt-2">

                            <!-- Billing History -->
                            <div class="payment-history">
                                <div class="mb-4 px-4 d-flex align-items-center justify-content-between">
                                    <h5 class="fw-bold mb-0">Billing History:</h5>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-light-brand">All
                                        History</a>
                                </div>

                                <div class="table-responsive">
                                    <table class="table mb-0">
                                        <thead>
                                            <tr class="border-top">
                                                <th>ID</th>
                                                <th>Date</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($billingHistory as $bill)
                                            <tr>
                                                <td><a
                                                        href="javascript:void(0);">#{{ $bill->id ?? ($bill->invoice_number ?? '—') }}</a>
                                                </td>
                                                <td>{{ isset($bill->created_at) ? \Carbon\Carbon::parse($bill->created_at)->format('d M, Y') : $bill->date ?? '—' }}
                                                </td>
                                                <td>{{ isset($bill->amount) ? '₹' . $bill->amount : (isset($bill->total) ? '₹' . $bill->total : '—') }}
                                                </td>
                                                <td>
                                                    @php $status = strtolower($bill->status ?? ($bill->payment_status ?? 'completed')); @endphp
                                                    @if (str_contains($status, 'pend'))
                                                    <span
                                                        class="badge bg-soft-warning text-warning">Pending</span>
                                                    @elseif(str_contains($status, 'fail') || str_contains($status, 'rej') || str_contains($status, 'decl'))
                                                    <span
                                                        class="badge bg-soft-danger text-danger">Rejected</span>
                                                    @else
                                                    <span
                                                        class="badge bg-soft-success text-success">Completed</span>
                                                    @endif
                                                </td>
                                                <td class="hstack justify-content-end gap-4 text-end">
                                                    <a href="javascript:void(0);" data-bs-toggle="tooltip"
                                                        title="Sent Mail"><i
                                                            class="feather feather-send fs-12"></i></a>
                                                    <a href="javascript:void(0);" data-bs-toggle="tooltip"
                                                        title="Invoice Details"><i
                                                            class="feather feather-eye fs-12"></i></a>
                                                    <a href="javascript:void(0);" data-bs-toggle="tooltip"
                                                        title="More Options"><i
                                                            class="feather feather-more-vertical fs-12"></i></a>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">No
                                                    billing history available.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- ACTIVITY -->
                    <div class="tab-pane fade" id="activityTab" role="tabpanel">
                        <div class="recent-activity p-4 pb-0">
                            <div class="mb-4 pb-2 d-flex justify-content-between">
                                <h5 class="fw-bold">Recent Activity:</h5>
                                <a href="javascript:void(0);" class="btn btn-sm btn-light-brand">View All</a>
                            </div>

                            <ul class="list-unstyled activity-feed">
                                @forelse($activities as $log)
                                <li class="d-flex justify-content-between feed-item feed-item-primary">
                                    <div>
                                        <span
                                            class="text-truncate-1-line lead_date">{{ $log->title ?? ($log->type ?? 'Activity') }}
                                            <span
                                                class="date">[{{ isset($log->created_at) ? \Carbon\Carbon::parse($log->created_at)->format('M d, Y') : $log->date ?? '' }}]</span>
                                        </span>
                                        <div class="text">{{ $log->description ?? ($log->notes ?? '') }}
                                        </div>
                                    </div>

                                    <div class="ms-3 d-flex gap-2 align-items-center">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            title="Make Read"><i
                                                class="feather feather-check fs-12"></i></a>
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            title="View Activity"><i
                                                class="feather feather-eye fs-12"></i></a>
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            title="More Options"><i
                                                class="feather feather-more-vertical fs-12"></i></a>
                                    </div>
                                </li>
                                @empty
                                <li class="text-muted">No recent activity.</li>
                                @endforelse
                            </ul>

                            <hr>
                            <div class="logs-history mb-0">
                                <div class="px-4 mb-4 d-flex justify-content-between">
                                    <h5 class="fw-bold">Logs History</h5>
                                    <a href="javascript:void(0);" class="btn btn-sm btn-light-brand">View
                                        All</a>
                                </div>

                                <div class="table-responsive">
                                    <table class="table">
                                        <thead class="text-dark text-center border-top">
                                            <tr>
                                                <th class="text-start ps-4">Browser</th>
                                                <th>IP</th>
                                                <th>Time</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody class="text-center">
                                            @forelse($loginLogs as $log)
                                            <tr>
                                                <td class="fw-medium text-dark text-start ps-4">
                                                    {{ $log->user_agent ?? ($log->browser ?? '—') }}
                                                </td>
                                                <td><span
                                                        class="text-muted">{{ $log->ip_address ?? ($log->ip ?? '—') }}</span>
                                                </td>
                                                <td><span
                                                        class="text-muted">{{ isset($log->created_at) ? \Carbon\Carbon::parse($log->created_at)->format('M d, Y H:i') : (isset($log->last_activity) ? date('M d, Y H:i', $log->last_activity) : '—') }}</span>
                                                </td>
                                                <td>
                                                    @if (isset($log->is_valid) && $log->is_valid)
                                                    <i
                                                        class="feather feather-check-circle text-success"></i>
                                                    @else
                                                    <a href="javascript:void(0);"><i
                                                            class="feather feather-x text-danger"></i></a>
                                                    @endif
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No login
                                                    history found.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SUBSCRIPTION -->
                    <div class="tab-pane fade" id="subscriptionTab" role="tabpanel">
                        <div class="p-4">
                            <h5 class="fw-bold">Subscription Details</h5>
                            <p class="text-muted">Plan:
                                <strong>{{ $user->customer->plan->plan_name ?? 'No Plan' }}</strong>
                            </p>
                            <p class="text-muted">Validity:
                                <strong>{{ $user->customer->plan_validity ?? '—' }}</strong>
                            </p>
                            <p class="text-muted">Next Billing:
                                <strong>{{ $user->customer->next_payment_date ?? '—' }}</strong>
                            </p>
                        </div>
                    </div>

                    <!-- SECURITY -->
                    <div class="tab-pane fade p-4" id="securityTab" role="tabpanel">
                        {{-- <div class="p-4 mb-4 border border-dashed border-gray-3 rounded-1">
                                    <h6 class="fw-bolder">Two-factor Authentication</h6>
                                    <div class="fs-12 text-muted mt-2 mb-4">Two-factor authentication adds additional
                                        security to a user account.</div>
                                    <div class="form-check form-switch form-switch-sm">
                                        <label class="form-check-label fw-500 text-dark c-pointer"
                                            for="2faVerification">Enable 2FA Verification</label>
                                        <input wire:click="toggleTwoFactor" class="form-check-input c-pointer"
                                            type="checkbox" id="2faVerification"
                                            @if ($twoFactorEnabled) checked @endif>
                                    </div>
                                </div> --}}

                        {{-- <div class="p-4 mb-4 border border-dashed border-gray-3 rounded-1">
                                    <h6 class="fw-bolder">Secondary Verification</h6>
                                    <div class="fs-12 text-muted mt-2 mb-4">Secondary verification methods such as SMS
                                        or authenticator apps.</div>
                                    <div class="form-check form-switch form-switch-sm">
                                        <label class="form-check-label fw-500 text-dark c-pointer"
                                            for="secondaryVerification">Set up secondary method</label>
                                        <input class="form-check-input c-pointer" type="checkbox"
                                            id="secondaryVerification"
                                            @if ($secondaryVerification) checked @endif>
                                    </div>
                                </div> --}}
                        {{--
                                <div class="p-4 mb-4 border border-dashed border-gray-3 rounded-1">
                                    <h6 class="fw-bolder">Backup Codes</h6>
                                    <div class="fs-12 text-muted mt-2 mb-4">Generate backup codes for 2FA recovery.
                                    </div>
                                    <div class="form-check form-switch form-switch-sm">
                                        <label class="form-check-label fw-500 text-dark c-pointer"
                                            for="generateBackup">Generate backup codes</label>
                                        <input class="form-check-input c-pointer" type="checkbox" id="generateBackup"
                                            @if ($generateBackup) checked @endif>
                                    </div>
                                </div> --}}
                        {{--
                                <div class="p-4 border border-dashed border-gray-3 rounded-1">
                                    <h6 class="fw-bolder">Login Verification</h6>
                                    <div class="fs-12 text-muted mt-2 mb-4">Login verification options and device
                                        approvals.</div>
                                    <div class="form-check form-switch form-switch-sm">
                                        <label class="form-check-label fw-500 text-dark c-pointer"
                                            for="loginVerification">Enable Login Verification</label>
                                        <input class="form-check-input c-pointer" type="checkbox"
                                            id="loginVerification" @if ($loginVerification) checked @endif>
                                    </div>
                                </div> --}}

                        <hr class="my-5">

                        <div class="alert alert-dismissible mb-4 p-4 d-flex alert-soft-danger-message">
                            <div class="me-4 d-none d-md-block">
                                <i class="feather feather-alert-triangle text-danger fs-1"></i>
                            </div>
                            <div>
                                <p class="fw-bold mb-0">You Are Deleting or Deactivating Your Account</p>
                                <p class="text-truncate-3-line mt-2 mb-4">Deleting your account will remove
                                    your data. Please confirm before you proceed.</p>
                                <a href="javascript:void(0);" class="btn btn-sm btn-danger">Learn more</a>
                            </div>
                        </div>

                        <div class="card mt-3">
                            <div class="card-body">
                                <h6 class="fw-bold">Delete Account</h6>
                                <p class="fs-11 text-muted">Follow the instructions to delete your account.</p>

                                <div class="my-4 py-2">
                                    <input type="password" class="form-control"
                                        placeholder="Enter your password">
                                    <div class="mt-3">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input"
                                                id="acDeleteDeactive">
                                            <label class="custom-control-label c-pointer"
                                                for="acDeleteDeactive">I confirm my account deletion or
                                                deactivation.</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-sm-flex gap-2">
                                    <a href="javascript:void(0);" class="btn btn-danger">Delete Account</a>
                                    <a href="javascript:void(0);"
                                        class="btn btn-warning mt-2 mt-sm-0">Deactivate Account</a>
                                </div>
                            </div>
                        </div>
                    </div>

                </div><!-- /.tab-content -->
            </div><!-- /.card -->
        </div>


    </div>
    </div>
    <!-- [ Main Content ] end -->
    </div>