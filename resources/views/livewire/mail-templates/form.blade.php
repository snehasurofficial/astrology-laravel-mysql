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

                                <div class="col-12 mt-4">
                                    <div class="card border-0 bg-light">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3">
                                                <div>
                                                    <h6 class="mb-1">Shared Wrapper Settings</h6>
                                                    <p class="text-muted small mb-0">These fields control the common themed header and footer applied to non-full HTML templates.</p>
                                                </div>
                                                <span class="badge bg-primary-subtle text-primary border">Reusable Theme Wrapper</span>
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <div class="form-check form-switch mt-1">
                                                        <input class="form-check-input"
                                                               type="checkbox"
                                                               id="useWrapper"
                                                               wire:model.defer="use_wrapper">
                                                        <label class="form-check-label fw-semibold" for="useWrapper">
                                                            Use Master Layout Wrapper
                                                        </label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Tracking Pixel URL</label>
                                                    <input type="text"
                                                           wire:model.defer="tracking_pixel_url"
                                                           class="form-control"
                                                           placeholder="https://example.com/pixel/open?id=123">
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Header Title</label>
                                                    <input type="text"
                                                           wire:model.defer="email_title"
                                                           class="form-control"
                                                           placeholder="Welcome, @{{ name }}">
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-semibold">Header Badge</label>
                                                    <input type="text"
                                                           wire:model.defer="email_badge"
                                                           class="form-control"
                                                           placeholder="Account Created">
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">Header Intro</label>
                                                    <textarea wire:model.defer="email_intro"
                                                              rows="3"
                                                              class="form-control"
                                                              placeholder="Short introduction shown in the themed email header."></textarea>
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">Footer Text</label>
                                                    <textarea wire:model.defer="email_footer"
                                                              rows="2"
                                                              class="form-control"
                                                              placeholder="This is an automated message from @{{ app_name }}."></textarea>
                                                </div>
                                            </div>

                                            <small class="text-muted d-block mt-3">
                                                Wrapper fields also support template variables like <code>@{{ name }}</code>, <code>@{{ company }}</code>, <code>@{{ app_name }}</code>.
                                            </small>

                                            <small class="text-muted d-block mt-1">
                                                Logo, address, footer socials, and default tracking pixel can be loaded globally from <code>.env</code> via <code>EMAIL_LOGO_URL</code>, <code>EMAIL_SOCIAL_*</code>, and <code>EMAIL_TRACKING_PIXEL_URL</code>.
                                            </small>

                                            <div class="card border mt-4 shadow-none">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mb-3">
                                                        <div>
                                                            <h6 class="mb-1">Master Layout Brand Preview</h6>
                                                            <p class="text-muted small mb-0">This reflects the global branding used by wrapper-based email templates.</p>
                                                        </div>
                                                        <span class="badge bg-light text-dark border">Global Config</span>
                                                    </div>

                                                    <div class="rounded-4 overflow-hidden border" style="background:#fff7f0; border-color:#ffe0cc !important;">
                                                        <div style="background:linear-gradient(135deg, #ff9800 0%, #f57c00 62%, #d96b00 100%); padding:0; color:#fff; position:relative;">
                                                            <div style="padding:16px 22px; color:#ffffff; background:linear-gradient(180deg, rgba(255,255,255,0.10) 0%, rgba(255,255,255,0.02) 100%);">
                                                                <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                                                                    <div class="d-flex align-items-center gap-3 flex-grow-1" style="min-width:0;">
                                                                        @if(config('app.email_logo_url'))
                                                                            <img src="{{ config('app.email_logo_url') }}"
                                                                                 alt="{{ config('app.email_logo_alt', config('app.company', config('app.name'))) }}"
                                                                                 style="max-height:40px; max-width:40px; width:auto; display:block; border-radius:14px; background:rgba(255,255,255,0.14); padding:8px; box-sizing:content-box; flex-shrink:0;">
                                                                        @else
                                                                            <div class="d-inline-flex align-items-center justify-content-center"
                                                                                 style="width:40px; height:40px; border-radius:14px; background:rgba(255,255,255,0.14); color:#ffffff; font-size:18px; font-weight:700; flex-shrink:0;">
                                                                                {{ strtoupper(substr(config('app.name'), 0, 1)) }}
                                                                            </div>
                                                                        @endif

                                                                        <div style="min-width:0;">
                                                                            <div style="font-size:20px; line-height:1.2; font-weight:700; margin:0; color:#ffffff;">
                                                                                Profile Update Required
                                                                            </div>
                                                                            <div style="font-size:12px; line-height:1.55; max-width:420px; opacity:0.92; margin-top:4px;">
                                                                                Action required to complete verification
                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="text-md-end" style="white-space:nowrap;">
                                                                        <span class="badge rounded-pill border-0"
                                                                              style="display:inline-block; padding:6px 10px; border-radius:999px; background:rgba(255,255,255,0.16); color:#ffffff; font-size:10px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase;">
                                                                            Attention Required
                                                                        </span>
                                                                        <div style="font-size:10px; letter-spacing:0.08em; text-transform:uppercase; opacity:0.82; margin-top:6px;">
                                                                            {{ config('app.name') }}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="bg-white p-4" style="background:linear-gradient(180deg, #ffffff 0%, #fffdfa 100%);">
                                                            <div class="row g-3 mb-3">
                                                                <div class="col-md-6">
                                                                    <div class="border rounded-3 p-3 h-100 bg-light-subtle">
                                                                        <div class="small text-muted text-uppercase fw-semibold mb-2">Company</div>
                                                                        <div class="fw-semibold">{{ config('app.company', config('app.name')) }}</div>
                                                                        <div class="small text-muted mt-1">{{ config('app.address') ?: 'No address configured' }}</div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <div class="border rounded-3 p-3 h-100 bg-light-subtle">
                                                                        <div class="small text-muted text-uppercase fw-semibold mb-2">Tracking Pixel</div>
                                                                        @if(config('app.email_tracking_pixel_url'))
                                                                            <div class="fw-semibold text-success">Enabled</div>
                                                                            <div class="small text-muted mt-1 text-break">{{ config('app.email_tracking_pixel_url') }}</div>
                                                                        @else
                                                                            <div class="fw-semibold text-secondary">Disabled</div>
                                                                            <div class="small text-muted mt-1">No global tracking pixel configured</div>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="d-flex align-items-center flex-wrap gap-2 mb-3">
                                                                @if(config('app.email_social_facebook'))
                                                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle border" style="width:40px; height:40px; background:#fff3e0; color:#f57c00; border-color:#ffe0cc !important; box-shadow:0 6px 14px rgba(245, 124, 0, 0.12);">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M13.5 21V13.5H16L16.5 10.5H13.5V8.7C13.5 7.83 13.74 7.23 15 7.23H16.6V4.53C15.82 4.45 15.04 4.41 14.25 4.41C11.91 4.41 10.5 5.82 10.5 8.4V10.5H8V13.5H10.5V21H13.5Z" fill="currentColor"/></svg>
                                                                    </span>
                                                                @endif
                                                                @if(config('app.email_social_instagram'))
                                                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle border" style="width:40px; height:40px; background:#fff3e0; color:#f57c00; border-color:#ffe0cc !important; box-shadow:0 6px 14px rgba(245, 124, 0, 0.12);">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor"/></svg>
                                                                    </span>
                                                                @endif
                                                                @if(config('app.email_social_linkedin'))
                                                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle border" style="width:40px; height:40px; background:#fff3e0; color:#f57c00; border-color:#ffe0cc !important; box-shadow:0 6px 14px rgba(245, 124, 0, 0.12);">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6.75 8.25C7.78553 8.25 8.625 7.41053 8.625 6.375C8.625 5.33947 7.78553 4.5 6.75 4.5C5.71447 4.5 4.875 5.33947 4.875 6.375C4.875 7.41053 5.71447 8.25 6.75 8.25Z" fill="currentColor"/><path d="M5.25 9.75H8.25V19.5H5.25V9.75Z" fill="currentColor"/><path d="M10.5 9.75H13.38V11.08H13.42C13.82 10.32 14.8 9.52 16.26 9.52C19.29 9.52 19.85 11.51 19.85 14.1V19.5H16.85V14.72C16.85 13.58 16.83 12.11 15.26 12.11C13.67 12.11 13.42 13.35 13.42 14.64V19.5H10.5V9.75Z" fill="currentColor"/></svg>
                                                                    </span>
                                                                @endif
                                                                @if(config('app.email_social_youtube'))
                                                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle border" style="width:40px; height:40px; background:#fff3e0; color:#f57c00; border-color:#ffe0cc !important; box-shadow:0 6px 14px rgba(245, 124, 0, 0.12);">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 8.2C20.8 7.45 20.22 6.87 19.47 6.67C18.08 6.3 12 6.3 12 6.3C12 6.3 5.92 6.3 4.53 6.67C3.78 6.87 3.2 7.45 3 8.2C2.63 9.59 2.63 12.5 2.63 12.5C2.63 12.5 2.63 15.41 3 16.8C3.2 17.55 3.78 18.13 4.53 18.33C5.92 18.7 12 18.7 12 18.7C12 18.7 18.08 18.7 19.47 18.33C20.22 18.13 20.8 17.55 21 16.8C21.37 15.41 21.37 12.5 21.37 12.5C21.37 12.5 21.37 9.59 21 8.2Z" stroke="currentColor" stroke-width="1.8" fill="none"/><path d="M10.25 15.33V9.67L15.25 12.5L10.25 15.33Z" fill="currentColor"/></svg>
                                                                    </span>
                                                                @endif
                                                                @if(! config('app.email_social_facebook') && ! config('app.email_social_instagram') && ! config('app.email_social_linkedin') && ! config('app.email_social_youtube'))
                                                                    <span class="small text-muted">No footer social links configured</span>
                                                                @endif
                                                            </div>

                                                            <div class="small text-muted">
                                                                Set these in <code>.env</code>: <code>EMAIL_LOGO_URL</code>, <code>EMAIL_LOGO_ALT</code>, <code>EMAIL_SOCIAL_FACEBOOK</code>, <code>EMAIL_SOCIAL_INSTAGRAM</code>, <code>EMAIL_SOCIAL_LINKEDIN</code>, <code>EMAIL_SOCIAL_YOUTUBE</code>, <code>EMAIL_TRACKING_PIXEL_URL</code>.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
                                    <label class="form-label fw-semibold">HTML Template Body</label>
                                    <textarea id="editor" class="form-control">{{ $html_template }}</textarea>

                                    <small class="text-muted d-block mt-2">
                                        Add only the email body content here. The common themed wrapper is applied automatically unless you store a full standalone HTML document.
                                    </small>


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
