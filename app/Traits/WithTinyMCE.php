<?php

namespace App\Traits;

trait WithTinyMCE
{
    /**
     * Include once per page where you use TinyMCE.
     * In Blade: {!! $this->tinyMceHelpers() !!}
     * Usage in markup:
     * <textarea id="editor" data-editor="editor" data-wire-prop="content"></textarea>
     */
    public function tinyMceHelpers(): string
    {
        $tinymceSrc = asset('assets/vendors/tinymce/tinymce.min.js');

        return <<<HTML
<script>
// Load TinyMCE script dynamically and cache it
window.loadTinyMCE = window.loadTinyMCE || function(callback) {
    // If already loaded, just callback
    if (window.tinymce) {
        callback();
        return;
    }

    // Check if script is already being loaded
    if (window.tinyMCELoading) {
        // Wait for it to finish
        const check = setInterval(() => {
            if (window.tinymce) {
                clearInterval(check);
                callback();
            }
        }, 100);
        return;
    }

    // Mark as loading
    window.tinyMCELoading = true;

    // Load the script
    const script = document.createElement('script');
    script.src = '{$tinymceSrc}';
    script.referrerPolicy = 'origin';
    script.onload = () => {
        window.tinyMCELoading = false;
        callback();
    };
    script.onerror = () => {
        window.tinyMCELoading = false;
        console.error('Failed to load TinyMCE');
    };
    document.head.appendChild(script);
};

function initTinyMCE(lw, editorId, wireProp) {
    window.loadTinyMCE(() => {
        const el = document.getElementById(editorId);
        if (!el) return;

        // Remove old instance
        const existingEditor = tinymce.get(editorId);
        if (existingEditor) {
            existingEditor.remove();
        }

        tinymce.init({
            selector: '#' + editorId,
            height: 400,
            menubar: false,
            plugins: 'code link lists table image media',
            toolbar: 'undo redo | bold italic underline | bullist numlist | alignleft aligncenter alignright | link image media | code',
            setup(editor) {
                editor.on('init', function () {
                    try {
                        const content = lw.get(wireProp) ?? '';
                        editor.setContent(content);
                    } catch (e) {
                        console.error('TinyMCE init error:', e);
                    }
                });

                editor.on('change keyup paste ExecCommand', function () {
                    try {
                        lw.set(wireProp, editor.getContent());
                    } catch (e) {
                        console.error('TinyMCE update error:', e);
                    }
                });
            }
        });
    });
}

// Re-initialize TinyMCE for all editors on the page
function reInitAllTinyMCE() {
    window.loadTinyMCE(() => {
        setTimeout(() => {
            document.querySelectorAll('[data-editor]').forEach(el => {
                const editorId = el.getAttribute('data-editor');
                const wireProp = el.getAttribute('data-wire-prop');

                if (!editorId || !wireProp) return;

                // Find closest Livewire component
                const wireEl = el.closest('[wire\\:id]');
                if (!wireEl) return;

                const wireId = wireEl.getAttribute('wire:id');
                if (!wireId) return;

                // Get Livewire component instance
                try {
                    const lwComponent = window.Livewire?.find(wireId);
                    if (lwComponent) {
                        // Remove existing editor first
                        const existingEditor = tinymce.get(editorId);
                        if (existingEditor) {
                            existingEditor.remove();
                        }

                        // Initialize new editor
                        initTinyMCE(lwComponent, editorId, wireProp);
                    }
                } catch (e) {
                    console.error('Error finding Livewire component:', e);
                }
            });
        }, 500);
    });
}

// Expose globally
window.initTinyMCE = initTinyMCE;
window.reInitAllTinyMCE = reInitAllTinyMCE;

// Livewire lifecycle hooks
// Livewire lifecycle hooks

document.addEventListener('livewire:navigated', reInitAllTinyMCE);
document.addEventListener('livewire:initialized', reInitAllTinyMCE);

</script>
HTML;
    }
}
