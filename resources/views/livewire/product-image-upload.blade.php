<div
    x-data="{
        dragging: false,
        cropModalOpen: false,
        uploading: false,
        imageQueue: [],
        currentFile: null,
        cropper: null,
        queuePosition: 0,
        totalQueued: 0,
        init() {
            Livewire.on('image-upload-complete', () => {
                this.uploading = false;
                this.closeCropModal();
                this.processNextInQueue();
            });
            Livewire.on('image-upload-error', () => {
                this.uploading = false;
                this.closeCropModal();
                this.processNextInQueue();
            });
        },
        onDragOver() { this.dragging = true; },
        onDragLeave() { this.dragging = false; },
        onDrop(event) { this.dragging = false; this.enqueue(event.dataTransfer.files); },
        onFileInputChange(event) { this.enqueue(event.target.files); event.target.value = ''; },
        enqueue(files) {
            for (const file of files) this.imageQueue.push(file);
            this.totalQueued += files.length;
            if (!this.cropModalOpen) this.processNextInQueue();
        },
        processNextInQueue() {
            if (this.imageQueue.length === 0) { this.totalQueued = 0; this.queuePosition = 0; return; }
            this.currentFile = this.imageQueue.shift();
            this.queuePosition = this.totalQueued - this.imageQueue.length;
            this.openCropModal(this.currentFile);
        },
        openCropModal(file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                if (this.cropper) { this.cropper.destroy(); this.cropper = null; }
                this.cropModalOpen = true;
                this.$nextTick(() => {
                    const img = this.$refs.cropImg;
                    img.onload = null;
                    img.src = '';
                    setTimeout(() => {
                        img.onload = () => {
                            this.cropper = new Cropper(img, { aspectRatio: 960 / 600, viewMode: 1, autoCropArea: 0.9 });
                        };
                        img.src = e.target.result;
                        if (img.complete && img.naturalWidth > 0) img.onload();
                    }, 50);
                });
            };
            reader.readAsDataURL(file);
        },
        closeCropModal() {
            if (this.cropper) { this.cropper.destroy(); this.cropper = null; }
            const img = this.$refs.cropImg;
            if (img) { img.onload = null; img.src = ''; }
            this.currentFile = null;
            this.cropModalOpen = false;
        },
        skipCrop() { this.closeCropModal(); this.processNextInQueue(); },
        applyCrop() {
            if (this.uploading || !this.cropper) return;
            const canvas = this.cropper.getCroppedCanvas({ width: 960, height: 600 });
            if (!canvas) return;
            canvas.toBlob((blob) => {
                if (!blob) return;
                this.uploading = true;
                this.$wire.upload('newImage', new File([blob], 'cropped.webp', { type: 'image/webp' }));
            }, 'image/webp', 0.9);
        }
    }"
    wire:key="image-uploader-root"
    class="space-y-4"
>
    @if (session()->has('message'))
        <div class="alert alert-success d-flex align-items-center gap-2">
            <i class="fa fa-check-circle"></i> {{ session('message') }}
        </div>
    @endif

    @error('newImage')
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="fa fa-exclamation-triangle"></i> {{ $message }}
        </div>
    @enderror

    {{-- ✅ Existing saved images --}}
    @if (count($existingPreviews))
        <div>
            <p class="fw-semibold text-muted small mb-2">Saved images</p>
            <div class="row g-3">
                @foreach ($existingPreviews as $media)
                    <div class="col-6 col-md-3">
                        <div class="border rounded p-2 h-100 d-flex flex-column position-relative">
                            <div class="position-relative mb-2" style="padding-bottom:100%;">
                                <img src="{{ $media['url'] }}"
                                    alt="Saved image"
                                    class="position-absolute top-0 start-0 w-100 h-100 rounded"
                                    style="object-fit:cover;">
                                @if ($media['is_main'])
                                    <span class="badge bg-success position-absolute top-0 start-0 m-1" style="font-size:.7rem;">Main</span>
                                @endif
                            </div>
                            <div class="d-flex gap-1 mt-auto">
                                @unless ($media['is_main'])
                                    <button wire:click="setMainExisting({{ $media['id'] }})" wire:loading.attr="disabled"
                                        class="btn btn-sm btn-outline-primary flex-fill">
                                        <i class="fa fa-star me-1"></i>Main
                                    </button>
                                @endunless
                                <button wire:click="removeExistingImage({{ $media['id'] }})" wire:loading.attr="disabled"
                                    class="btn btn-sm btn-outline-danger {{ $media['is_main'] ? 'flex-fill' : '' }}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <hr class="my-2">
    @endif

    {{-- Drop zone --}}
    <div
        @dragover.prevent="onDragOver"
        @dragleave.prevent="onDragLeave"
        @drop.prevent="onDrop"
        @click="$refs.fileInput.click()"
        :class="dragging ? 'border-primary bg-white' : 'bg-light'"
        class="border border-2 border-dashed rounded p-5 text-center"
        style="cursor:pointer; min-height:140px;"
    >
        <input type="file" x-ref="fileInput" @change="onFileInputChange" multiple accept="image/jpeg,image/png,image/webp" class="d-none">
        <div class="d-flex flex-column align-items-center justify-content-center gap-2">
            <i class="fa fa-cloud-upload-alt fa-2x text-primary"></i>
            <span class="fw-semibold">Drag &amp; drop images here or <span class="text-primary text-decoration-underline">browse</span></span>
            <span class="text-muted small">JPG · PNG · WEBP &nbsp;·&nbsp; Max 5 MB &nbsp;·&nbsp; Output 960×600 px</span>
        </div>
    </div>

    {{-- Crop modal --}}
    <div
        x-show="cropModalOpen"
        x-transition.opacity
        x-cloak
        style="display:flex; align-items:center; justify-content:center; background:rgba(0,0,0,.65); min-height:480px; padding:24px; border-radius:8px;"
    >
        <div class="bg-white rounded shadow p-4" style="max-width:640px; width:100%;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-semibold">Crop image</h5>
                <span class="text-muted small" x-text="`${queuePosition} of ${totalQueued}`"></span>
            </div>
            <div style="max-height:360px; overflow:hidden;">
                <img x-ref="cropImg" src="" alt="Crop preview" style="display:block; max-width:100%; max-height:360px; margin:auto;">
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3">
                <button type="button" class="btn btn-outline-secondary" @click="skipCrop">Skip</button>
                <button type="button" class="btn btn-primary" @click="applyCrop" :disabled="uploading">
                    <span x-show="uploading" class="spinner-border spinner-border-sm me-1" role="status"></span>
                    <span x-text="uploading ? 'Uploading…' : 'Crop & add'"></span>
                </button>
            </div>
        </div>
    </div>

    {{-- Queue indicator --}}
    <div x-show="imageQueue.length > 0" x-cloak class="text-muted small">
        <i class="fa fa-clock me-1"></i>
        <span x-text="imageQueue.length + ' image(s) waiting to be cropped'"></span>
    </div>

    {{-- New (unsaved) preview grid --}}
    @if (count($previews))
        <div>
            <p class="fw-semibold text-muted small mb-2">Ready to save</p>
            <div class="row g-3">
                @foreach ($previews as $index => $preview)
                    <div class="col-6 col-md-3">
                        <div class="border border-warning rounded p-2 h-100 d-flex flex-column position-relative">
                            <div class="position-relative mb-2" style="padding-bottom:100%;">
                                <img src="{{ $preview['url'] }}" alt="Product image {{ $index + 1 }}"
                                    class="position-absolute top-0 start-0 w-100 h-100 rounded"
                                    style="object-fit:cover;" loading="lazy">
                                @if ($preview['is_main'])
                                    <span class="badge bg-success position-absolute top-0 start-0 m-1" style="font-size:.7rem;">Main</span>
                                @endif
                                <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-1" style="font-size:.7rem;">Unsaved</span>
                            </div>
                            <div class="d-flex gap-1 mt-auto">
                                @unless ($preview['is_main'])
                                    <button wire:click="setMain({{ $index }})" wire:loading.attr="disabled" class="btn btn-sm btn-outline-primary flex-fill">
                                        <i class="fa fa-star me-1"></i>Main
                                    </button>
                                @endunless
                                <button wire:click="removeImage({{ $index }})" wire:loading.attr="disabled"
                                    class="btn btn-sm btn-outline-danger {{ $preview['is_main'] ? 'flex-fill' : '' }}">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 mt-2">
            <button wire:click="save" wire:loading.attr="disabled" class="btn btn-success">
                <span wire:loading wire:target="save" class="spinner-border spinner-border-sm me-1" role="status"></span>
                Save {{ count($previews) }} image{{ count($previews) !== 1 ? 's' : '' }}
            </button>
            <span class="text-muted small">
                {{ count($existingPreviews) + count($previews) }} / {{ $maxImages }}
            </span>
        </div>
    @endif

</div>

@push('scripts')
@include('livewire.product-image-upload-scripts')
@endpush
