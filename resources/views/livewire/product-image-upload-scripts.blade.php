    <!-- ✅ 1. Cropper FIRST -->
    <script src="https://unpkg.com/cropperjs@1.5.13/dist/cropper.min.js"></script>

    <!-- ✅ 2. Alpine (ONLY ONCE) -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
// document.addEventListener('alpine:init', () => {
//     Alpine.data('imageUploader', () => ({
//         dragging:      false,
//         cropModalOpen: false,
//         uploading:     false,
//         imageQueue:    [],
//         currentFile:   null,
//         cropper:       null,
//         queuePosition: 0,
//         totalQueued:   0,

//         init() {
//             // ✅ Livewire v3: events fire on window, not this.$el
//             Livewire.on('image-upload-complete', () => {
//                 this.uploading = false;
//                 this.closeCropModal();
//                 this.processNextInQueue();
//             });
//             Livewire.on('image-upload-error', () => {
//                 this.uploading = false;
//                 this.closeCropModal();
//                 this.processNextInQueue();
//             });
//         },

//         onDragOver()  { this.dragging = true; },
//         onDragLeave() { this.dragging = false; },
//         onDrop(event) {
//             this.dragging = false;
//             this.enqueue(event.dataTransfer.files);
//         },
//         onFileInputChange(event) {
//             this.enqueue(event.target.files);
//             event.target.value = '';
//         },

//         enqueue(files) {
//             for (const file of files) this.imageQueue.push(file);
//             this.totalQueued += files.length;
//             if (!this.cropModalOpen) this.processNextInQueue();
//         },

//         processNextInQueue() {
//             if (this.imageQueue.length === 0) {
//                 this.totalQueued = 0;
//                 this.queuePosition = 0;
//                 return;
//             }
//             this.currentFile   = this.imageQueue.shift();
//             this.queuePosition = this.totalQueued - this.imageQueue.length;
//             this.openCropModal(this.currentFile);
//         },

//         openCropModal(file) {
//             const reader = new FileReader();
//             reader.onload = (e) => {
//                 if (this.cropper) {
//                     this.cropper.destroy();
//                     this.cropper = null;
//                 }
//                 this.cropModalOpen = true;

//                 this.$nextTick(() => {
//                     const img = this.$refs.cropImg;
//                     img.onload = null;
//                     img.src = '';

//                     setTimeout(() => {
//                         img.onload = () => {
//                             this.cropper = new Cropper(img, {
//                                 aspectRatio:  1,
//                                 viewMode:     1,
//                                 autoCropArea: 0.9,
//                             });
//                         };
//                         img.src = e.target.result;
//                         if (img.complete && img.naturalWidth > 0) img.onload();
//                     }, 50);
//                 });
//             };
//             reader.readAsDataURL(file);
//         },

//         closeCropModal() {
//             if (this.cropper) {
//                 this.cropper.destroy();
//                 this.cropper = null;
//             }
//             const img = this.$refs.cropImg;
//             if (img) { img.onload = null; img.src = ''; }
//             this.currentFile   = null;
//             this.cropModalOpen = false;
//         },

//         skipCrop() {
//             this.closeCropModal();
//             this.processNextInQueue();
//         },

//         applyCrop() {
//             if (this.uploading || !this.cropper) return;

//             const canvas = this.cropper.getCroppedCanvas({ width: 800, height: 800 });
//             if (!canvas) return;

//             canvas.toBlob((blob) => {
//                 if (!blob) return;
//                 const file = new File([blob], 'cropped.webp', { type: 'image/webp' });
//                 this.uploading = true;
//                 // ✅ Fire and forget — Livewire.on handles the response
//                 this.$wire.upload('newImage', file);
//             }, 'image/webp', 0.9);
//         },
//     }));
// });
</script>
