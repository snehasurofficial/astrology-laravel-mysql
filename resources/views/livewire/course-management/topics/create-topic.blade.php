<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">

        <form wire:submit.prevent="save" class="row g-3">

            {{-- Topic Title --}}
            <div class="col-12">
                <label class="form-label fw-semibold">
                    Topic Title <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    class="form-control"
                    wire:model.defer="title"
                    placeholder="Enter topic title">

                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- Description --}}
            <div class="col-12">
                <label class="form-label fw-semibold">
                    Description
                    <span class="text-muted small">(optional)</span>
                </label>

                <textarea
                    class="form-control"
                    wire:model.defer="description"
                    rows="2"
                    placeholder="Short description (optional)"></textarea>
            </div>

            {{-- Action --}}
            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="feather-plus me-1"></i>
                    Add Topic
                </button>
            </div>

        </form>

    </div>
</div>
