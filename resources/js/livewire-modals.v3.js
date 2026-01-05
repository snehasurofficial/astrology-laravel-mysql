// Handles Livewire v3 modal close and toast events for Bootstrap modals and SweetAlert toasts

document.addEventListener('DOMContentLoaded', function () {
    // Listen for Livewire v3 'close-modal' event
    window.addEventListener('close-modal', function (e) {
        const modalId = e.detail && e.detail.modalId;
        if (!modalId) return;
        const modal = document.getElementById(modalId);
        if (modal && window.bootstrap) {
            const bsModal = window.bootstrap.Modal.getInstance(modal) || new window.bootstrap.Modal(modal);
            bsModal.hide();
        } else if (modal && window.$) {
            // fallback for Bootstrap 4
            $(modal).modal('hide');
        }
    });

    // Show SweetAlert toast (optional, for custom events)
    window.addEventListener('swal-toast', function (e) {
        if (window.Swal && e.detail && e.detail.message) {
            window.Swal.fire({
                toast: true,
                position: 'top-end',
                icon: e.detail.type || 'success',
                title: e.detail.message,
                showConfirmButton: false,
                timer: 2000
            });
        }
    });
});
