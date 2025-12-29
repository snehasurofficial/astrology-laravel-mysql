<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">{{ $templateId ? 'Edit Email Template' : 'Create Email Template' }}</h5>
            </div>
            <ul class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('mail-templates.index') }}">Email Templates</a></li>
                <li class="breadcrumb-item active">{{ $templateId ? 'Edit' : 'Create' }}</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto">
            <a href="{{ route('mail-templates.index') }}" class="btn btn-light-brand">
                <i class="feather-arrow-left me-2"></i> Back
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row justify-content-center">
            <div class="col-lg-12">

                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">

                        <form wire:submit.prevent="save" class="gy-3">

                            <div class="row">

                                <!-- TEMPLATE NAME -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Template Name *</label>
                                    <input type="text"
                                           wire:model.defer="name"
                                           class="form-control"
                                           placeholder="welcome-email"
                                           required>
                                </div>

                                <!-- SUBJECT -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email Subject</label>
                                    <input type="text"
                                           wire:model.defer="subject"
                                           class="form-control"
                                           placeholder="Welcome @{{ name }}">
                                </div>

                                <!-- AVAILABLE VARIABLES -->
                                <div class="col-12 mt-4">
                                    <label class="form-label fw-semibold">Available Variables</label>

                                    @foreach($available_variables as $index => $var)
                                        <div class="d-flex align-items-center mb-2">
                                            <input type="text"
                                                   wire:model.defer="available_variables.{{ $index }}"
                                                   class="form-control"
                                                   placeholder="e.g. name">

                                            <button type="button"
                                                    wire:click="removeVariable({{ $index }})"
                                                    class="btn btn-outline-danger ms-2"
                                                    @if(count($available_variables) === 1) disabled @endif>
                                                <i class="feather-trash"></i>
                                            </button>
                                        </div>
                                    @endforeach

                                    <button type="button"
                                            wire:click="addVariable"
                                            class="btn btn-light-brand mt-2">
                                        <i class="feather-plus me-1"></i> Add Variable
                                    </button>

                                    <small class="text-muted d-block mt-2">
                                        Use variables like: <code>@{{ name }}</code>, <code>@{{ email }}</code>, <code>@{{ company }}</code>
                                    </small>
                                </div>

                                <!--  HTML TEMPLATE WITH WORKING TINYMCE -->
                                <div class="col-12 mt-4"
                                     x-data
                                     x-init="initTinyMCE($wire, 'editor', 'html_template')"
                                     wire:ignore>
                                    <label class="form-label fw-semibold">HTML Template</label>
                                    <textarea id="editor" class="form-control">{{ $html_template }}</textarea>

                                      
                                </div>

                                <!-- TEXT TEMPLATE -->
                                <div class="col-12 mt-4">
                                    <label class="form-label fw-semibold">Plain Text Template (Optional)</label>
                                    <textarea wire:model.defer="text_template"
                                              rows="4"
                                              class="form-control"
                                              placeholder="Text-only fallback content..."></textarea>
                                </div>

                                <!-- ACTIONS -->
                                <div class="col-12 mt-4 d-flex justify-content-end gap-2">
                                    <a href="{{ route('mail-templates.index') }}" class="btn btn-secondary">
                                        Cancel
                                    </a>

                                    <button class="btn btn-primary">
                                        <i class="feather-save me-2"></i> Save Template
                                    </button>
                                </div>

                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>


{{-- Include once per page/component --}}
{!! $this->tinyMceHelpers() !!}
