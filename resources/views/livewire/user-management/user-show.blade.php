<div class="nxl-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Users</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="./">Home</a></li>
                <li class="breadcrumb-item">View</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <a href="{{ route('user.create') }}" wire:navigate class="btn btn-primary">
                <i class="feather-plus me-2"></i>Create User
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">

            <!-- LEFT PROFILE CARD -->
            <div class="col-xxl-4 col-xl-4">
                <div class="card stretch stretch-full">
                    <div class="card-body text-center">

                        <div class="wd-150 ht-150 mx-auto mb-3 position-relative">
                            <div class="avatar-image wd-150 ht-150 border border-5 border-gray-3">
                                <img src="/assets/images/avatar/1.png" class="img-fluid">
                            </div>
                            @if ($user->status === 'Y')
                            <div class="wd-10 ht-10 text-success rounded-circle position-absolute translate-middle"
                                style="top: 76%; right: 10px">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            @endif
                        </div>

                        <h6 class="fw-bold">{{ $user->full_name }}</h6>
                        <p class="text-muted">{{ $user->email }}</p>

                        <ul class="list-unstyled text-start mt-4">
                            <li class="mb-3">
                                <i class="feather-map-pin me-2"></i>
                                {{ $user->city ?? 'N/A' }}, {{ $user->state ?? '' }},{{ $user->country->country_name ?? '' }}
                            </li>
                            <li class="mb-3">
                                <i class="feather-phone me-2"></i>
                                {{ $user->mobile_no }}
                            </li>
                            <li>
                                <i class="feather-mail me-2"></i>
                                {{ $user->email }}
                            </li>
                        </ul>

                        <div class="d-flex gap-2 mt-4">
                            <a href="javascript:void(0)" class="btn btn-light w-50">Delete</a>
                            <a href="{{ route('user.edit',$user->id) }}" wire:navigate
                                class="btn btn-primary w-50">Edit Profile</a>
                        </div>

                    </div>
                </div>
            </div>

            <!-- RIGHT TABS CONTENT -->
            <div class="col-xxl-8 col-xl-8">
                <div class="card border-top-0">

                    <!-- Tabs -->
                    <div class="card-header p-0">
                        <ul class="nav nav-tabs flex-wrap w-100 text-center customers-nav-tabs" role="tablist">
                            <li class="nav-item flex-fill border-top">
                                <a class="nav-link active" style="cursor:pointer" data-bs-toggle="tab"
                                    data-bs-target="#profileTab">Profile</a>
                            </li>
                            <li class="nav-item flex-fill border-top">
                                <a class="nav-link" style="cursor:pointer" data-bs-toggle="tab"
                                    data-bs-target="#contactTab">Contact</a>
                            </li>
                            <li class="nav-item flex-fill border-top">
                                <a class="nav-link" style="cursor:pointer" data-bs-toggle="tab"
                                    data-bs-target="#workTab">Work</a>
                            </li>
                            <li class="nav-item flex-fill border-top">
                                <a class="nav-link" style="cursor:pointer" data-bs-toggle="tab"
                                    data-bs-target="#passwordTab">Password</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Tab Contents -->
                    <div class="tab-content">

                        <!-- PROFILE TAB -->
                        <div class="tab-pane fade show active p-4" id="profileTab">
                            <h5 class="fw-bold mb-4">Profile Details</h5>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Full Name</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->first_name }} {{ $user->last_name }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Alias Name</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->alias_name }}</div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Date of Birth</div>
                                <div class="col-sm-8 fw-semibold">
                                    {{ $user->dob ? \Carbon\Carbon::parse($user->dob)->format('d M, Y') : '—' }}
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Education</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->education }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Skill</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->skill }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Hobbies</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->hobbies }}</div>
                            </div>

                            <!-- <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Joining Date</div>
                                <div class="col-sm-8 fw-semibold">
                                    {{ $user->created_at?->format('d M, Y') }}
                                </div>
                            </div> -->
                        </div>

                        <!-- CONTACT TAB -->
                        <div class="tab-pane fade p-4" id="contactTab">
                            <h5 class="fw-bold mb-4">Contact Information</h5>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Email</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->email }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Corporate Email</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->corp_email }}</div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Mobile</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->mobile_no }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Alternative Mobile</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->alt_ph }}</div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Address</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->address ?? '—' }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">City</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->city ?? '—' }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">State</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->state ?? '—' }}</div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Country</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->country->country_name ?? '—' }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Pincode</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->pincode ?? '—' }}</div>
                            </div>
                        </div>

                        <!-- WORK TAB -->
                        <div class="tab-pane fade p-4" id="workTab">
                            <h5 class="fw-bold mb-4">Work & Activity</h5>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Department</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->department ?? '—' }}</div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Designation</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->designation ?? '—' }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Date of Joining</div>
                                <div class="col-sm-8 fw-semibold"> {{ $user->dob ? \Carbon\Carbon::parse($user->date_of_joining)->format('d M, Y') : '—' }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Shift</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->shift ?? '—' }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Strength</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->strength ?? '—' }}</div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-sm-4 text-muted">Warning</div>
                                <div class="col-sm-8 fw-semibold">{{ $user->warning ?? '—' }}</div>
                            </div>
                        </div>

                        <!-- PASSWORD TAB -->
                        <div class="tab-pane fade p-4" id="passwordTab">
                            <h5 class="fw-bold mb-4">Security</h5>

                            <div class="alert alert-warning">
                                Password changes can only be done from the edit profile page.
                            </div>

                            <div class="mt-4">
                                <a href="{{ route('user.edit',$user->id) }}" wire:navigate
                                    class="btn btn-warning">
                                    Change Password
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>