<div class="nxl-content">
    <!-- [ page-header ] start -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">General Settings</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Settings</li>
                <li class="breadcrumb-item active">General</li>
            </ul>
        </div>
    </div>
    <!-- [ page-header ] end -->
    <!-- [ Main Content ] start -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12 mx-auto">
                <div class="card stretch stretch-full">
                    <div class="card-body">
                        {{-- Success toast handled by WithSweetAlert trait --}}
                        <form wire:submit.prevent="save" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-3 border-end">
                                    <ul class="nav flex-column nav-pills sticky-top bg-white py-3 enhanced-tabs tab-divider-list" id="settings-tabs" role="tablist" aria-orientation="vertical" style="top: 80px; z-index: 1;">
                                        <li class="nav-item mb-2 tab-divider" role="presentation">
                                            <button class="nav-link w-100 text-start d-flex align-items-center gap-2 {{ $activeTab === 'contact' ? 'active' : '' }}" type="button" wire:click="setActiveTab('contact')">
                                                <i class="bi bi-envelope text-primary"></i> <span>Contact</span>
                                            </button>
                                        </li>
                                        <li class="nav-item mb-2 tab-divider" role="presentation">
                                            <button class="nav-link w-100 text-start d-flex align-items-center gap-2 {{ $activeTab === 'company' ? 'active' : '' }}" type="button" wire:click="setActiveTab('company')">
                                                <i class="bi bi-building text-info"></i> <span>Company</span>
                                            </button>
                                        </li>
                                        <li class="nav-item mb-2 tab-divider" role="presentation">
                                            <button class="nav-link w-100 text-start d-flex align-items-center gap-2 {{ $activeTab === 'social' ? 'active' : '' }}" type="button" wire:click="setActiveTab('social')">
                                                <i class="bi bi-share text-success"></i> <span>Social</span>
                                            </button>
                                        </li>
                                        <li class="nav-item tab-divider" role="presentation">
                                            <button class="nav-link w-100 text-start d-flex align-items-center gap-2 {{ $activeTab === 'seo' ? 'active' : '' }}" type="button" wire:click="setActiveTab('seo')">
                                                <i class="bi bi-graph-up-arrow text-warning"></i> <span>SEO & Meta</span>
                                            </button>
                                        </li>
                                    </ul>
                                    <style>
                                        .enhanced-tabs .nav-link {
                                            border-radius: 0;
                                            font-weight: 500;
                                            transition: background 0.2s, color 0.2s, box-shadow 0.2s;
                                        }
                                        .enhanced-tabs .nav-link.active {
                                            background: linear-gradient(90deg, #f8fafc 60%, #e0e7ef 100%);
                                            color: #0d6efd;
                                            box-shadow: 0 2px 8px 0 rgba(13,110,253,0.08);
                                        }
                                        .enhanced-tabs .nav-link:not(.active):hover {
                                            background: #f1f3f7;
                                            color: #0d6efd;
                                        }
                                        .tab-divider-list .tab-divider {
                                            border-bottom: 1px solid #e6e9ef;
                                        }
                                        .tab-divider-list .tab-divider:last-child {
                                            border-bottom: none;
                                        }
                                    </style>
                                </div>
                                <div class="col-md-9">
                                    <div class="tab-content" id="settings-tabs-content">
                                        <div class="tab-pane fade {{ $activeTab === 'contact' ? 'show active' : '' }}" id="tab-contact-pane" role="tabpanel">
                                            <h6 class="fw-bold mb-3 mt-2">Contact Information</h6>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                                <input type="email" wire:model.defer="email" class="form-control @error('email') is-invalid @enderror" />
                                                <div class="form-text">Main contact email for the website.</div>
                                                @error('email') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Phone</label>
                                                <input type="text" wire:model.defer="phone" class="form-control @error('phone') is-invalid @enderror" />
                                                <div class="form-text">Primary phone number for contact.</div>
                                                @error('phone') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Support Email</label>
                                                <input type="email" wire:model.defer="support_email" class="form-control @error('support_email') is-invalid @enderror" />
                                                <div class="form-text">Support contact email.</div>
                                                @error('support_email') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Support Phone</label>
                                                <input type="text" wire:model.defer="support_phone" class="form-control @error('support_phone') is-invalid @enderror" />
                                                <div class="form-text">Support contact phone number.</div>
                                                @error('support_phone') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Address</label>
                                                <textarea wire:model.defer="address" class="form-control @error('address') is-invalid @enderror"></textarea>
                                                <div class="form-text">Physical or mailing address.</div>
                                                @error('address') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="tab-pane fade {{ $activeTab === 'company' ? 'show active' : '' }}" id="tab-company-pane" role="tabpanel">
                                            <h6 class="fw-bold mb-3 mt-2">Company Details</h6>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Company Name</label>
                                                <input type="text" wire:model.defer="company_name" class="form-control @error('company_name') is-invalid @enderror" />
                                                <div class="form-text">Legal or display name of your company.</div>
                                                @error('company_name') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Website URL</label>
                                                <input type="text" wire:model.defer="website_url" class="form-control @error('website_url') is-invalid @enderror" />
                                                <div class="form-text">Main website URL (e.g. https://example.com).</div>
                                                @error('website_url') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Company Logo</label>
                                                @if ($company_logo && is_string($company_logo))
                                                    <div class="mb-2 d-flex align-items-center gap-3">
                                                        @php
                                                            $settings = \App\Models\GeneralSettings::first();
                                                            $mediaUrl = null;
                                                            if ($settings && method_exists($settings, 'getFirstMediaUrl')) {
                                                                $mediaUrl = $settings->getFirstMediaUrl('company_logo');
                                                            }
                                                        @endphp
                                                        <div class="position-relative d-inline-block" style="min-width: 120px; max-width: 100%;">
                                                            @if ($mediaUrl)
                                                                <img src="{{ $mediaUrl }}" class="img-thumbnail border border-2 border-primary shadow-sm" style="max-height: 120px; min-width: 120px; background: #fff;" alt="Company Logo Preview">
                                                            @elseif ($company_logo)
                                                                <img src="{{ $company_logo }}" class="img-thumbnail border border-2 border-secondary shadow-sm" style="max-height: 120px; min-width: 120px; background: #fff;" alt="Uploaded Logo Preview">
                                                            @else
                                                                <img src="{{ asset('assets/images/logo-full.png') }}" class="img-thumbnail border border-2 border-light" style="max-height: 120px; min-width: 120px; opacity: 0.5; background: #f8f9fa;" alt="No Logo Available">
                                                            @endif
                                                            @if ($mediaUrl || $company_logo)
                                                                <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-1 p-1 rounded-circle shadow" style="z-index:2;" wire:click="removeLogo" wire:loading.attr="disabled" title="Remove Logo">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            @endif
                                                            <span class="small text-muted position-absolute bottom-0 start-0 m-1 bg-white px-2 rounded-pill" style="opacity:0.85;">Current Logo</span>
                                                        </div>
                                                    </div>
                                                    <div class="small text-muted">Current Logo</div>
                                                @endif
                                                <div
                                                    class="border border-dashed rounded-3 p-3 bg-light position-relative"
                                                    style="cursor: pointer;"
                                                    x-data="{
                                                        isDropping: false,
                                                        handleDrop(e) {
                                                            e.preventDefault();
                                                            this.isDropping = false;
                                                            const files = e.dataTransfer.files;
                                                            if (files && files.length) {
                                                                this.$refs.logoInput.files = files;
                                                                this.$refs.logoInput.dispatchEvent(new Event('change'));
                                                            }
                                                        }
                                                    }"
                                                    x-on:dragover.prevent="isDropping = true"
                                                    x-on:dragleave.prevent="isDropping = false"
                                                    x-on:drop="handleDrop"
                                                    x-on:click="$refs.logoInput.click()"
                                                    :class="{ 'border-primary': isDropping }"
                                                >
                                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                                        <div>
                                                            <div class="fw-semibold">Drag & drop logo</div>
                                                            <div class="text-muted small">JPG, PNG, SVG up to 5MB</div>
                                                        </div>
                                                        <input type="file" class="d-none" x-ref="logoInput" wire:model="company_logo" accept="image/*" id="companyLogoInput">
                                                    </div>
                                                    @error('company_logo')
                                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                                    @enderror
                                                    <div class="mt-3 text-center">
                                                        <div wire:loading.delay wire:target="company_logo" class="w-100">
                                                            <div class="placeholder-glow">
                                                                <div class="placeholder" style="height: 120px; width: 100%;"></div>
                                                            </div>
                                                        </div>
                                                        <div wire:loading.remove wire:target="company_logo">
                                                            @if($company_logo && is_object($company_logo) && method_exists($company_logo, 'temporaryUrl'))
                                                                @php
                                                                    $preview = null;
                                                                    try {
                                                                        $preview = $company_logo->temporaryUrl();
                                                                    } catch (\Exception $e) {
                                                                        $preview = null;
                                                                    }
                                                                @endphp
                                                                @if($preview)
                                                                    <img src="{{ $preview }}" alt="Preview" class="img-thumbnail rounded-3" style="max-height: 120px;">
                                                                @endif
                                                            @elseif(isset($mediaUrl) && $mediaUrl)
                                                                <img src="{{ $mediaUrl }}" alt="Current Logo" class="img-thumbnail rounded-3" style="max-height: 120px;">
                                                            @elseif($company_logo && is_string($company_logo))
                                                                <img src="{{ $company_logo }}" alt="Current Logo" class="img-thumbnail rounded-3" style="max-height: 120px;">
                                                            @else
                                                                <!-- <img src="{{ asset('assets/images/logo-full.png') }}" alt="Placeholder logo" class="img-thumbnail rounded-3 border" style="max-height: 120px; opacity: 0.6;"> -->
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                @if ($company_logo && is_object($company_logo) && method_exists($company_logo, 'temporaryUrl'))
                                                    @php
                                                        $preview2 = null;
                                                        try {
                                                            $preview2 = $company_logo->temporaryUrl();
                                                        } catch (\Exception $e) {
                                                            $preview2 = null;
                                                        }
                                                    @endphp
                                                    @if($preview2)
                                                        <div class="mt-2">
                                                            <img src="{{ $preview2 }}" class="img-thumbnail" style="max-height: 120px;" alt="Logo Preview">
                                                        </div>
                                                    @endif
                                                @endif
                                                <div class="form-text">Upload your company logo (JPG, PNG, SVG).</div>
                                                @error('company_logo') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Footer Text</label>
                                                <input type="text" wire:model.defer="footer_text" class="form-control @error('footer_text') is-invalid @enderror" />
                                                <div class="form-text">Text shown in the website footer.</div>
                                                @error('footer_text') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="tab-pane fade {{ $activeTab === 'social' ? 'show active' : '' }}" id="tab-social-pane" role="tabpanel">
                                            <h6 class="fw-bold mb-3 mt-2">Social Media & Channels</h6>
                                            <div class="row g-2 mb-4">
                                                @foreach ([
                                                    ['facebook', 'Facebook', 'facebook text-primary'],
                                                    ['twitter', 'Twitter', 'twitter text-info'],
                                                    ['instagram', 'Instagram', 'instagram text-danger'],
                                                    ['linkedin', 'LinkedIn', 'linkedin text-primary'],
                                                    ['whatsapp', 'WhatsApp', 'whatsapp text-success'],
                                                    ['telegram', 'Telegram', 'telegram text-info'],
                                                    ['youtube', 'YouTube', 'youtube text-danger'],
                                                    ['tiktok', 'TikTok', 'tiktok'],
                                                    ['snapchat', 'Snapchat', 'snapchat'],
                                                    ['pinterest', 'Pinterest', 'pinterest'],
                                                    ['skype', 'Skype', 'skype'],
                                                    ['map_embed_url', 'Map Embed URL', 'geo-alt'],
                                                    ['fax', 'Fax', 'printer'],
                                                ] as [$key, $label, $icon])
                                                    <div class="col-md-6 mt-2">
                                                        <div class="input-group">
                                                            <span class="input-group-text"><i class="bi bi-{{ $icon }}"></i></span>
                                                            <input type="text" placeholder="{{ $label }}" wire:model.defer="{{ in_array($key, ['facebook','twitter','instagram','linkedin']) ? 'social_links.' . $key : $key }}" class="form-control @error($key) is-invalid @enderror" />
                                                        </div>
                                                        @error($key) <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="tab-pane fade {{ $activeTab === 'seo' ? 'show active' : '' }}" id="tab-seo-pane" role="tabpanel">
                                            <h6 class="fw-bold mb-3 mt-2">SEO & Meta</h6>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Meta Title</label>
                                                <input type="text" wire:model.defer="meta_title" class="form-control @error('meta_title') is-invalid @enderror" />
                                                <div class="form-text">SEO meta title for the homepage.</div>
                                                @error('meta_title') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Meta Description</label>
                                                <textarea wire:model.defer="meta_description" class="form-control @error('meta_description') is-invalid @enderror"></textarea>
                                                <div class="form-text">SEO meta description for the homepage.</div>
                                                @error('meta_description') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Meta Keywords</label>
                                                <input type="text" wire:model.defer="meta_keywords" class="form-control @error('meta_keywords') is-invalid @enderror" />
                                                <div class="form-text">Comma-separated keywords for SEO.</div>
                                                @error('meta_keywords') <span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                                    <span wire:loading.remove>Save Settings</span>
                                    <span wire:loading><span class="spinner-border spinner-border-sm"></span> Saving...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Alpine.js for drag & drop (required for x-data, x-show, etc.) -->

</div>
