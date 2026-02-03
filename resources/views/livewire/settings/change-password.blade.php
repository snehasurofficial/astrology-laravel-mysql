<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Change Password</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Settings</li>
                <li class="breadcrumb-item active">Change Password</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card stretch stretch-full shadow-sm border-0">
                    <div class="card-body p-4 p-lg-5">
                        <div class="mb-4">
                            <h6 class="fw-bold text-uppercase small text-muted mb-2">Security Reminder</h6>
                            <p class="text-muted mb-0">Use a phrase that mixes lowercase, uppercase, numbers, and symbols. Avoid passwords you have used elsewhere.</p>
                        </div>
                        <form wire:submit.prevent="updatePassword" class="space-y-4">
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Current Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" wire:model.defer="current_password" autocomplete="current-password">
                                @error('current_password')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">New Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" wire:model.defer="password" autocomplete="new-password" minlength="8">
                                    <div class="form-text">Minimum 8 characters. Mix letters, numbers, and a symbol for extra strength.</div>
                                    @error('password')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Confirm New Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" wire:model.defer="password_confirmation" autocomplete="new-password">
                                    @error('password_confirmation')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="alert alert-secondary d-flex align-items-start mt-3" role="alert">
                                <i class="bi bi-shield-lock text-primary fs-4 me-3"></i>
                                <div>
                                    <div class="fw-semibold">Pro tip</div>
                                    <small>We will log out any other active sessions once your password is updated.</small>
                                </div>
                            </div>
                            <div class="mt-4 d-flex align-items-center gap-3">
                                <button type="submit" class="btn btn-primary px-4" wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="updatePassword">Update Password</span>
                                    <span wire:loading wire:target="updatePassword">
                                        <span class="spinner-border spinner-border-sm"></span> Saving...
                                    </span>
                                </button>
                                <button type="button" class="btn btn-link text-muted" wire:click="$reset">Reset form</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
