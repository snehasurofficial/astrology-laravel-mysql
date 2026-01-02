<div class="nxl-content">
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Add Donation</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" wire:navigate>Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('donations.index') }}" wire:navigate>Donations</a></li>
                <li class="breadcrumb-item">Create</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="content-area-body">
            <form wire:submit.prevent="save" class="card">
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">Select existing donor</label>
                            <select class="form-select" wire:model="donor_id">
                                <option value="">Create new donor</option>
                                @foreach($donors as $donor)
                                    <option value="{{ $donor->id }}">{{ $donor->name }} @if($donor->email) ({{ $donor->email }}) @endif</option>
                                @endforeach
                            </select>
                            @error('donor_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Campaign</label>
                            <select class="form-select" wire:model="campaign_id">
                                <option value="">General Fund</option>
                                @foreach($campaigns as $campaign)
                                    <option value="{{ $campaign->id }}">{{ $campaign->name }}</option>
                                @endforeach
                            </select>
                            @error('campaign_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Donor name</label>
                            <input type="text" class="form-control" wire:model.defer="donor_name" placeholder="Jane Doe">
                            @error('donor_name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Donor email</label>
                            <input type="email" class="form-control" wire:model.defer="donor_email" placeholder="jane@example.com">
                            @error('donor_email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Donor phone</label>
                            <input type="text" class="form-control" wire:model.defer="donor_phone" placeholder="+1 555 123 4567">
                            @error('donor_phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <input type="text" class="form-control" wire:model.defer="donor_country" placeholder="Country">
                            @error('donor_country') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" class="form-control" wire:model.defer="donor_city" placeholder="City">
                            @error('donor_city') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Amount</label>
                            <input type="number" step="0.01" class="form-control" wire:model.defer="amount" placeholder="0.00">
                            @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Currency</label>
                            <input type="text" class="form-control" wire:model.defer="currency" placeholder="USD">
                            @error('currency') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Payment method</label>
                            <input type="text" class="form-control" wire:model.defer="payment_method" placeholder="Card, Cash, Bank...">
                            @error('payment_method') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select class="form-select" wire:model.defer="status">
                                <option value="completed">Completed</option>
                                <option value="pending">Pending</option>
                                <option value="failed">Failed</option>
                                <option value="refunded">Refunded</option>
                            </select>
                            @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Reference</label>
                            <input type="text" class="form-control" wire:model.defer="reference" placeholder="Txn / Receipt #">
                            @error('reference') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Donated at</label>
                            <input type="datetime-local" class="form-control" wire:model.defer="donated_at">
                            @error('donated_at') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Note</label>
                            <textarea class="form-control" rows="3" wire:model.defer="note" placeholder="Internal note"></textarea>
                            @error('note') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end gap-2">
                    <a href="{{ route('donations.index') }}" wire:navigate class="btn btn-light">Cancel</a>
                    <button class="btn btn-primary" type="submit">Save Donation</button>
                </div>
            </form>
        </div>
    </div>
</div>
