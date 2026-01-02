<div class="nxl-container">
    <div class="nxl-card nxl-card-form">
        <div class="nxl-card-header">
            <h2 class="nxl-card-title">Edit Slot</h2>
        </div>
        <div class="nxl-card-body">
            <form wire:submit.prevent="save" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Astrologer ID</label>
                    <input type="number" wire:model="astrologer_id" class="form-control nxl-input" />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Start Time</label>
                    <input type="datetime-local" wire:model="start_time" class="form-control nxl-input" />
                </div>
                <div class="col-md-6">
                    <label class="form-label">End Time</label>
                    <input type="datetime-local" wire:model="end_time" class="form-control nxl-input" />
                </div>
                <div class="col-md-6">
                    <label class="form-label">Booked</label>
                    <select wire:model="is_booked" class="form-select nxl-select">
                        <option value="0">No</option>
                        <option value="1">Yes</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

