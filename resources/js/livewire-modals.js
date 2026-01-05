// Handles Livewire modal close and toast events for Bootstrap modals and SweetAlert toasts

document.addEventListener('DOMContentLoaded', function () {
    // Close Topic Modal
    window.addEventListener('close-topic-modal', function () {
        const modal = document.getElementById('addTopicModal');
        if (modal && window.bootstrap) {
            const bsModal = window.bootstrap.Modal.getInstance(modal) || new window.bootstrap.Modal(modal);
            bsModal.hide();
        } else if (modal) {
            // fallback for Bootstrap 4
            $(modal).modal('hide');
        }
    });

    // Close Lesson Modal (dynamic IDs)
    window.addEventListener('close-lesson-modal', function (e) {
        const topicId = e.detail && e.detail.topicId;
        if (!topicId) return;
        const modal = document.getElementById('addLessonModal-' + topicId);
        if (modal && window.bootstrap) {
            const bsModal = window.bootstrap.Modal.getInstance(modal) || new window.bootstrap.Modal(modal);
            bsModal.hide();
        } else if (modal) {
            // fallback for Bootstrap 4
            $(modal).modal('hide');
        }
    });

    // Show SweetAlert toast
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
