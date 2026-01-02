<div class="nxl-container">
    <div class="nxl-card nxl-card-form">
        <div class="nxl-card-header">
            <h2 class="nxl-card-title">Edit Astrologer</h2>
        </div>
        <div class="nxl-card-body">
            <form wire:submit.prevent="save" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input type="text" value="{{ $astrologer->name }}" disabled class="form-control nxl-input" />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Experience (years)</label>
                    <input type="number" wire:model="experience" class="form-control nxl-input" />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Languages</label>
                    <input type="text" wire:model="languages" class="form-control nxl-input" />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Rate (per min)</label>
                    <input type="number" wire:model="rate" class="form-control nxl-input" />
                </div>
                <div class="col-md-6">
                    <label class="form-label">KYC Status</label>
                    <select wire:model="kyc_status" class="form-select nxl-select">
                        <option value="approved">Approved</option>
                        <option value="pending">Pending</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Online Status</label>
                    <select wire:model="online_status" class="form-select nxl-select">
                        <option value="online">Online</option>
                        <option value="offline">Offline</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

