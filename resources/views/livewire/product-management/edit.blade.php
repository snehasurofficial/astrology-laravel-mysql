<div class="nxl-content">
    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Product Edit</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('product')}}" wire:navigate>All Products</a></li>
                <li class="breadcrumb-item">Edit</li>
            </ul>
        </div>
    </div>

    <style>
        .plans-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6rem;
        }

        .plan-pill {
            display: inline-flex;
            align-items: center;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 30px;
            padding: 0.4rem 0.85rem;
            font-size: 0.875rem;
            color: #334155;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            user-select: none;
        }

        .plan-pill:hover {
            background: #f1f5f9;
            border-color: #cbd5e1;
        }

        .plan-pill input {
            display: none;
        }

        .plan-pill input:checked+span {
            color: #0ea5e9;
            font-weight: 600;
        }

        .plan-pill input:checked+span::before {
            content: "✔ ";
            font-size: 0.8rem;
            color: #0d6efd;
        }

        .plan-pill i {
            color: #64748b;
            font-size: 0.8rem;
        }

        /* Category tree - professional, clean look (mirrors create page) */
        .category-tree {
            font-size: 0.875rem;
        }

        .category-row {
            padding: 3px 6px;
            border-radius: 4px;
            transition: background-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .category-row:hover {
            background-color: #f8fafc;
        }

        .category-row .form-check-input:checked ~ .form-check-label span {
            font-weight: 600;
        }

        .category-row .form-check-input:checked ~ .form-check-label i {
            color: #2563eb !important;
        }

        .category-tree .form-check-input {
            margin-top: 6px;
            cursor: pointer;
        }

        .category-tree .form-check-label {
            cursor: pointer;
            color: #0f172a;
        }

        .category-tree .form-check-label span {
            max-width: 240px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .category-tree i.fa-folder,
        .category-tree i.fa-file {
            font-size: 0.8rem;
        }

        .category-tree .text-muted {
            font-size: 0.75rem;
        }

        .category-tree .category-toggle {
            width: 1.25rem;
            height: 1.25rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <form wire:submit.prevent="saveStep">
                    <div class="card border-top-0">

                        <!-- Tabs -->
                        <div class="card-header p-0">
                            <ul class="nav nav-tabs flex-wrap w-100 text-center customers-nav-tabs">
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 1 ? 'active' : '' }}" style="cursor:pointer" wire:click="goToStep(1)">Basic Information</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 2 ? 'active' : '' }}" style="cursor:pointer" wire:click="goToStep(2)">Price Details</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 3 ? 'active' : '' }}" style="cursor:pointer" wire:click="goToStep(3)">Specifications</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 4 ? 'active' : '' }}" style="cursor:pointer" wire:click="goToStep(4)">Video</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 5 ? 'active' : '' }}" style="cursor:pointer" wire:click="goToStep(5)">Inventory</span>
                                </li>
                                <li class="nav-item flex-fill">
                                    <span class="nav-link {{ $currentStep == 6 ? 'active' : '' }}" style="cursor:pointer" wire:click="goToStep(6)">Product Images</span>
                                </li>
                            </ul>
                        </div>

                        <div class="tab-content">

                            {{-- ================= PROFILE ================= --}}
                            @if ($currentStep == 1)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">
                                        <div class="row mb-4">
                                            <!-- LEFT SIDE -->
                                            <div class="col-lg-6">
                                                <!-- Name -->
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Name <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" wire:model="name" class="form-control">
                                                    @error('name')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <!-- Brand -->
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        {{-- Brand <span class="text-danger">*</span> --}}
                                                    </label>
                                                    <select class="form-select" wire:model="brand_id">
                                                        <option value="">Select Brand</option>
                                                        @foreach($brands as $row)
                                                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('brand_id')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>

                                                <!-- Product Grade -->
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Product Grade
                                                    </label>
                                                    <select class="form-select" wire:model="product_grade_id">
                                                        <option value="">Select Grade</option>
                                                        @foreach($product_grades as $grade)
                                                            <option value="{{ $grade->id }}" @if($grade->id == $product_grade_id) selected @endif>{{ $grade->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @error('product_grade_id')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- RIGHT SIDE -->
                                            <div class="col-lg-6">
                                                <label class="form-label mb-2">Choose Category</label>

                                                @if (count($categorys))
                                                    <div class="border rounded p-2" style="max-height: 320px; overflow:auto;">
                                                        <div class="category-tree" style="font-size: 0.9rem;" >
                                                            @foreach ($categorys as $parent)
                                                                <div class="mb-1" x-data="{ open: false }">
                                                                    <div class="d-flex align-items-center gap-1 category-row">
                                                                        @if ($parent->children->count())
                                                                            <button type="button"
                                                                                class="btn btn-sm btn-link text-decoration-none p-0 border-0 text-muted category-toggle"
                                                                                style="font-size: 0.8rem;"
                                                                                @click="open = !open">
                                                                                <i class="fa-solid fa-chevron-right" x-show="!open"></i>
                                                                                <i class="fa-solid fa-chevron-down" x-show="open"></i>
                                                                            </button>
                                                                        @else
                                                                            <span style="width:1.4rem;"></span>
                                                                        @endif

                                                                        <div class="form-check m-0">
                                                                            <input class="form-check-input me-2" type="checkbox"
                                                                                value="{{ $parent->id }}"
                                                                                wire:click="toggleCategory({{ $parent->id }})"
                                                                                @checked(in_array($parent->id, $selected_category))>
                                                                            <label class="form-check-label d-flex align-items-center">
                                                                                <span>{{ $parent->name }}</span>
                                                                                @if ($parent->children->count())
                                                                                    <span class="text-muted ms-1">({{ $parent->children->count() }})</span>
                                                                                @endif
                                                                            </label>
                                                                        </div>
                                                                    </div>

                                                                    @if ($parent->children->count())
                                                                        <div class="ms-4 mt-1" x-show="open" x-cloak>
                                                                            @foreach ($parent->children as $child)
                                                                                <div class="mb-1" x-data="{ open: false }">
                                                                                    <div class="d-flex align-items-center gap-1 category-row">
                                                                                        @if ($child->children->count())
                                                                                            <button type="button"
                                                                                                class="btn btn-sm btn-link text-decoration-none p-0 border-0 text-muted category-toggle"
                                                                                                style="font-size: 0.8rem;"
                                                                                                @click="open = !open">
                                                                                                <i class="fa-solid fa-chevron-right" x-show="!open"></i>
                                                                                                <i class="fa-solid fa-chevron-down" x-show="open"></i>
                                                                                            </button>
                                                                                        @else
                                                                                            <span style="width:1.4rem;"></span>
                                                                                        @endif

                                                                                        <div class="form-check m-0">
                                                                                            <input class="form-check-input me-2" type="checkbox"
                                                                                                value="{{ $child->id }}"
                                                                                                wire:click="toggleCategory({{ $child->id }})"
                                                                                                @checked(in_array($child->id, $selected_category))>
                                                                                            <label class="form-check-label d-flex align-items-center">
                                                                                                <span>{{ $child->name }}</span>
                                                                                                @if ($child->children->count())
                                                                                                    <span class="text-muted ms-1">({{ $child->children->count() }})</span>
                                                                                                @endif
                                                                                            </label>
                                                                                        </div>
                                                                                    </div>

                                                                                    @if ($child->children->count())
                                                                                        <div class="ms-4 mt-1" x-show="open" x-cloak>
                                                                                            @foreach ($child->children as $grandchild)
                                                                                                <div class="mb-1 d-flex align-items-center gap-1 category-row">
                                                                                                    <span style="width:1.4rem;"></span>
                                                                                                    <div class="form-check m-0">
                                                                                                        <input class="form-check-input me-2" type="checkbox"
                                                                                                            value="{{ $grandchild->id }}"
                                                                                                            wire:click="toggleCategory({{ $grandchild->id }})"
                                                                                                            @checked(in_array($grandchild->id, $selected_category))>
                                                                                                        <label class="form-check-label d-flex align-items-center">
                                                                                                            <span>{{ $grandchild->name }}</span>
                                                                                                        </label>
                                                                                                    </div>
                                                                                                </div>
                                                                                            @endforeach
                                                                                        </div>
                                                                                    @endif
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="text-muted small fst-italic">
                                                        <i class="fa-solid fa-info-circle me-1"></i>
                                                        No categories found.
                                                    </div>
                                                @endif

                                                @error('selected_category')
                                                    <div class="invalid-feedback d-block">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mb-4">
                                            <div class="col-lg-6 col-md-12 mb-3">
                                                <label class="form-label fw-semibold">
                                                    Short Description <span class="text-danger">*</span>
                                                </label>
                                                <div class="tinymce-sm" x-data wire:ignore
                                                    x-init="initTinyMCE($wire, 'short_editor', 'sort_description', 180)">
                                                    <textarea id="short_editor">
                                                        {!! $sort_description !!}
                                                    </textarea>
                                                </div>
                                                @error('sort_description')
                                                    <p class="text-danger small">{{ $message }}</p>
                                                @enderror
                                            </div>
                                            <div class="col-lg-6 col-md-12 mb-3">
                                                <label class="form-label fw-semibold">
                                                    Long Description <span class="text-danger">*</span>
                                                </label>
                                                <div class="tinymce-sm" x-data wire:ignore
                                                    x-init="initTinyMCE($wire, 'long_editor', 'long_description', 180)">
                                                    <textarea id="long_editor">
                                                        {!! $long_description !!}
                                                    </textarea>
                                                </div>

                                                @error('long_description')
                                                    <p class="text-danger small">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Status -->
                                        <div class="row mb-4">
                                            <div class="form-section col-md-3">
                                                <div class="form-section-title">Product Type</div>
                                                <div class="btn-group" role="group" aria-label="Product Type">
                                                    <input type="radio" class="btn-check" id="ProductTypeSimple" name="product_type" value="simple" wire:model.defer="product_type" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="ProductTypeSimple">Simple</label>
                                                    <input type="radio" class="btn-check" id="ProductTypeAttribute" name="product_type" value="attribute" wire:model.defer="product_type" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="ProductTypeAttribute">Attribute</label>
                                                    <input type="radio" class="btn-check" id="ProductTypeGems" name="product_type" value="gems" wire:model.defer="product_type" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="ProductTypeGems">Gems</label>
                                                </div>
                                            </div>
                                            <div class="form-section col-md-2">
                                                <div class="form-section-title">Special Product</div>
                                                <div class="btn-group w-100" role="group" aria-label="Special Product">
                                                    <input type="radio" class="btn-check" id="specialYes" name="is_special" value="1" wire:model.defer="is_special" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="specialYes">Yes</label>
                                                    <input type="radio" class="btn-check" id="specialNo" name="is_special" value="0" wire:model.defer="is_special" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="specialNo">No</label>
                                                </div>
                                            </div>
                                            <div class="form-section col-md-2">
                                                <div class="form-section-title">Featured Product</div>
                                                <div class="btn-group w-100" role="group" aria-label="Featured Product">
                                                    <input type="radio" class="btn-check" id="featuredYes" name="is_featured" value="1" wire:model.defer="is_featured" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="featuredYes">Yes</label>
                                                    <input type="radio" class="btn-check" id="featuredNo" name="is_featured" value="0" wire:model.defer="is_featured" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="featuredNo">No</label>
                                                </div>
                                            </div>
                                            <div class="form-section col-md-2">
                                                <div class="form-section-title">Show on Home Page</div>
                                                <div class="btn-group w-100" role="group" aria-label="Show on Home Page">
                                                    <input type="radio" class="btn-check" id="homeShow" name="is_home" value="1" wire:model.defer="is_home" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="homeShow">Show</label>
                                                    <input type="radio" class="btn-check" id="homeHide" name="is_home" value="0" wire:model.defer="is_home" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="homeHide">Hide</label>
                                                </div>
                                            </div>
                                            <div class="form-section col-md-2">
                                                <div class="form-section-title">Visibility</div>
                                                <div class="btn-group w-100" role="group" aria-label="Visibility">
                                                    <input type="radio" class="btn-check" id="visibleShow" name="is_visible" value="1" wire:model.defer="is_visible" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="visibleShow">Show</label>
                                                    <input type="radio" class="btn-check" id="visibleHide" name="is_visible" value="0" wire:model.defer="is_visible" autocomplete="off">
                                                    <label class="btn btn-outline-primary" for="visibleHide">Hide</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- ================= CONTACT ================= --}}
                            @if ($currentStep == 2)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">
                                        @if($product_type == 'simple')
                                        <div class="row mb-4">
                                            <div class="col-md-3">
                                                <!-- Name -->
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Price <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number" wire:model.live="price" class="form-control">
                                                    @error('price')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <!-- Name -->
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Discount Rate %<span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number"  wire:model.live="discount_rate" class="form-control">
                                                    @error('discount_rate')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <!-- Name -->
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        GST (Goods & Services Tax) <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number" wire:model.live="gst_rate" class="form-control">
                                                    @error('gst_rate')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <!-- Name -->
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Total Price <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" wire:model="total_price" class="form-control" readonly>
                                                    @error('total_price')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="card border-0 shadow-sm">
                                                <div class="card-body p-4">

                                                    <h6 class="fw-semibold mb-3">Price Details</h6>

                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Product Price :</span>
                                                        <span>₹ {{ number_format($price ?? 0, 2) }}</span>
                                                    </div>

                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>CGST ({{ $gst_rate / 2 }}%) :</span>
                                                        <span>₹ {{ number_format($cgst ?? 0, 2) }}</span>
                                                    </div>

                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>SGST ({{ $gst_rate / 2 }}%) :</span>
                                                        <span>₹ {{ number_format($sgst ?? 0, 2) }}</span>
                                                    </div>

                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>GST ({{ $gst_rate }}%) :</span>
                                                        <span>₹ {{ number_format($gst_amount ?? 0, 2) }}</span>
                                                    </div>
                                                    <hr>
                                                    <div class="d-flex justify-content-between text-danger">
                                                        <span>Discount Price :</span>
                                                        <strong>₹ {{ number_format($discount_price ?? 0, 2) }}</strong>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        @endif

                                        @if($product_type == 'attribute')
                                            <!-- Create Variation Button -->
                                            <button class="btn btn-info mb-3"
                                                    type="button"
                                                    wire:click="showVariationForm">
                                                Create Variation
                                            </button>

                                            <!-- Variation Input -->
                                            @if($showVariationInput)
                                                <div class="mb-3">
                                                    <label>Variation Name</label>
                                                    <input type="text" wire:model="newVariationName" class="form-control">
                                                    <button class="btn btn-success mt-2"
                                                            type="button"
                                                            wire:click="saveVariation">
                                                        Save Variation
                                                    </button>
                                                </div>
                                            @endif

                                            <!-- Variations -->
                                            @foreach($variations as $vIndex => $variation)
                                                <div wire:key="variation-{{ $variation['id'] ?? 'new-' . $vIndex }}" class="card mb-4">

                                                <div class="d-flex align-items-center gap-2 mb-2">

                                                    <h6 class="mb-0">{{ $variation['name'] }}</h6>
                                                    <button class="btn btn-sm btn-danger"
                                                            type="button"
                                                            wire:click="removeVariation({{ $vIndex }})">
                                                        🗑 Delete Variation
                                                    </button>
                                                </div>

                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            <th>Type</th>
                                                            <th>Value</th>
                                                            <th>Name</th>
                                                            <th>Price</th>
                                                            <th>Stock</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody>
                                                        @foreach($variation['options'] as $oIndex => $option)
                                                            <tr wire:key="option-{{ $option['id'] ?? 'new-' . $vIndex . '-' . $oIndex }}">
                                                                <td>{{ ucfirst($option['type']) }}</td>
                                                                <td>
                                                                    @if($option['type'] == 'color')
                                                                        <span style="background:{{ $option['value'] }};
                                                                            width:20px;height:20px;display:inline-block"></span>
                                                                    @elseif($option['type'] == 'image')
                                                                        @if($option['value'] instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                                                                            <img src="{{ $option['value']->temporaryUrl() }}" width="40">
                                                                        @else
                                                                            <img src="{{ $option['value'] }}" width="40">
                                                                        @endif
                                                                    @else
                                                                        {{ $option['value'] }}
                                                                    @endif
                                                                </td>
                                                                <td>{{ $option['name'] }}</td>
                                                                <td>{{ $option['price'] }}</td>
                                                                <td>{{ $option['stock'] }}</td>
                                                                <td>
                                                                    <button class="btn btn-sm btn-danger"
                                                                            type="button"
                                                                            wire:click="removeOption({{ $vIndex }}, {{ $oIndex }})">
                                                                        🗑
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>

                                                <!-- Add Option -->
                                                <button class="btn btn-success btn-sm w-auto"
                                                        style="width: 150px !important;"
                                                        type="button"
                                                        wire:click="showOptionForm({{ $vIndex }})">
                                                    + Add Option
                                                </button>

                                                <!-- Option Form -->
                                                @if($variation['show_option_form'])
                                                    <div class="row mt-3">

                                                        <div class="col-md-2">
                                                            <select class="form-control"
                                                                    wire:model.live="variations.{{ $vIndex }}.new_option.type">
                                                                <option value="text">Text</option>
                                                                <option value="color">Color</option>
                                                                <option value="image">Image</option>
                                                            </select>
                                                        </div>

                                                        <div class="col-md-2">
                                                            @if($variation['new_option']['type'] == 'color')
                                                                <input type="color"
                                                                    wire:model.live="variations.{{ $vIndex }}.new_option.value"
                                                                    class="form-control">
                                                            @elseif($variation['new_option']['type'] == 'image')
                                                                <input type="file"
                                                                wire:model="optionImage"
                                                                class="form-control">
                                                            @else
                                                                <input type="text"
                                                                    wire:model.live="variations.{{ $vIndex }}.new_option.value"
                                                                    class="form-control">
                                                            @endif
                                                        </div>

                                                        <div class="col-md-2">
                                                            <input type="text"
                                                                wire:model="variations.{{ $vIndex }}.new_option.name"
                                                                placeholder="Name"
                                                                class="form-control">
                                                        </div>

                                                        <div class="col-md-2">
                                                            <input type="number"
                                                                wire:model="variations.{{ $vIndex }}.new_option.price"
                                                                placeholder="Price"
                                                                class="form-control">
                                                        </div>

                                                        <div class="col-md-2">
                                                            <input type="number"
                                                                wire:model="variations.{{ $vIndex }}.new_option.stock"
                                                                placeholder="Stock"
                                                                class="form-control">
                                                        </div>

                                                        <div class="col-md-2">
                                                            <button class="btn btn-primary w-100"
                                                                    type="button"
                                                                    wire:click="saveOption({{ $vIndex }})">
                                                                Save
                                                            </button>
                                                        </div>
                                                    </div>
                                                @endif
                                                </div>
                                            @endforeach
                                        @endif

                                        @if($product_type == 'gems')
                                            @php
                                                $rattiPrice = null;
                                                $caratPrice = null;
                                                if ($product_grade_id && !empty($selected_category)) {
                                                    $rattiPrice = getFirstRattiPriceFromCategories($selected_category, (int) $product_grade_id);
                                                    $caratPrice = getFirstCaratPriceFromCategories($selected_category, (int) $product_grade_id);
                                                }
                                            @endphp
                                            <div class="row g-3">
                                                <div class="mb-2">
                                                    @if($product_grade_id && !empty($selected_category))
                                                        @if($rattiPrice || $caratPrice)
                                                            @if($rattiPrice)
                                                                <span class="badge bg-primary me-2">1 Ratti Price: ₹ {{ number_format($rattiPrice, 2) }}</span>
                                                            @endif
                                                            @if($caratPrice)
                                                                <span class="badge bg-success">1 Carat Price: ₹ {{ number_format($caratPrice, 2) }}</span>
                                                            @endif
                                                        @else
                                                            <span class="badge bg-warning text-dark">No price found for selected category/grade</span>
                                                            <div class="mt-2">
                                                                <label class="form-label fw-semibold">Enter Price Manually <span class="text-danger">*</span></label>
                                                                <input type="number" class="form-control w-auto d-inline-block" wire:model.live="price" placeholder="Enter Price" min="0" step="0.01">
                                                                @error('price') <p class="text-danger small">{{ $message }}</p> @enderror
                                                            </div>
                                                        @endif
                                                    @else
                                                        <span class="text-muted small">Select category and grade to see price</span>
                                                    @endif
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fw-semibold">
                                                        Enter Ratti <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number" class="form-control" wire:model.live="ratti" placeholder="Enter Ratti" step="0.01" min="0">
                                                    @error('ratti') <p class="text-danger small">{{ $message }}</p> @enderror
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fw-semibold">
                                                        Enter Carat <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number" class="form-control" wire:model.live="carat" placeholder="Enter Carat" step="0.01" min="0">
                                                    @error('carat') <p class="text-danger small">{{ $message }}</p> @enderror
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fw-semibold">
                                                        Discount Rate %<span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number" min="0" wire:model.live="discount_rate" class="form-control" placeholder="e.g. 5">
                                                    @error('discount_rate') <small class="text-danger">{{ $message }}</small> @enderror
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label fw-semibold">
                                                        GST (Goods & Services Tax) <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="number" min="0" wire:model.live="gst_rate" class="form-control" placeholder="e.g. 18">
                                                    @error('gst_rate') <small class="text-danger">{{ $message }}</small> @enderror
                                                </div>
                                                <div class="col-12">
                                                    <div class="alert alert-info mt-2">
                                                        <strong>Tip:</strong> You can enter either <b>Ratti</b> or <b>Carat</b>. The other field will auto-update
                                                        based on the conversion (from RattiCarat table).
                                                    </div>
                                                </div>
                                                <div class="card border-0 shadow-sm mt-3">
                                                    <div class="card-body p-4">
                                                        <h6 class="fw-semibold mb-3">Gem Price Breakdown</h6>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Base Price
                                                                @if($rattiPrice || $caratPrice)
                                                                    @if($price > 0)
                                                                        (Auto-calculated)
                                                                    @elseif($ratti && $rattiPrice)
                                                                        (Ratti × Ratti Rate)
                                                                    @elseif($carat && $caratPrice)
                                                                        (Carat × Carat Rate)
                                                                    @endif
                                                                @else
                                                                    (Manual Entry)
                                                                @endif
                                                            </span>
                                                            <span>
                                                                ₹ {{ number_format($price ?? 0, 2) }}
                                                            </span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>CGST ({{ $gst_rate / 2 }}%)</span>
                                                            <span>₹ {{ number_format($cgst ?? 0, 2) }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>SGST ({{ $gst_rate / 2 }}%)</span>
                                                            <span>₹ {{ number_format($sgst ?? 0, 2) }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2">
                                                            <span>Total GST ({{ $gst_rate }}%)</span>
                                                            <span>₹ {{ number_format($gst_amount ?? 0, 2) }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-2 text-danger">
                                                            <span>Discount Amount</span>
                                                            <strong>₹ {{ number_format($discount_price ?? 0, 2) }}</strong>
                                                        </div>
                                                        <hr>
                                                        <div class="d-flex justify-content-between fw-semibold">
                                                            <span>Net Payable</span>
                                                            <span>₹ {{ number_format($total_price ?? 0, 2) }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            @endif

                            {{-- ================= WORK ================= --}}
                            @if ($currentStep == 3)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">

                                        <!-- AVAILABLE VARIABLES -->
                                        <div class="col-12 mt-4">
                                            <label class="form-label fw-semibold">Available Variables</label>

                                            @foreach($available_variables as $index => $var)
                                                <div class="row align-items-center mb-2">

                                                    <!-- Title -->
                                                    <div class="col-md-4">
                                                        <input type="text"
                                                            wire:model.defer="available_variables.{{ $index }}.title"
                                                            class="form-control"
                                                            placeholder="Title">
                                                    </div>

                                                    <!-- Description -->
                                                    <div class="col-md-6">
                                                        <input type="text"
                                                            wire:model.defer="available_variables.{{ $index }}.description"
                                                            class="form-control"
                                                            placeholder="Description">
                                                    </div>

                                                    <!-- Delete -->
                                                    <div class="col-md-2">
                                                        <button type="button"
                                                                wire:click="removeVariable({{ $index }})"
                                                                class="btn btn-outline-danger w-100"
                                                                @if(count($available_variables) === 1) disabled @endif>
                                                            <i class="feather-trash"></i>
                                                        </button>
                                                    </div>

                                                </div>
                                            @endforeach

                                            <button type="button"
                                                    wire:click="addVariable"
                                                    class="btn btn-light-brand mt-2">
                                                <i class="feather-plus me-1"></i> Add More
                                            </button>
                                        </div>


                                    </div>
                                </div>
                            @endif

                            {{-- ================= PASSWORD ================= --}}
                            @if ($currentStep == 4)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">

                                        <!-- AVAILABLE VARIABLES -->
                                        <div class="col-12 mt-4">
                                            <label class="form-label fw-semibold">Video Link</label>

                                            @foreach($video_links as $index => $var)
                                                <div class="d-flex align-items-center mb-2">
                                                    <input type="text"
                                                        wire:model.defer="video_links.{{ $index }}"
                                                        class="form-control"
                                                        placeholder="Enetr Link">

                                                    <button type="button"
                                                            wire:click="removeVideolinks({{ $index }})"
                                                            class="btn btn-outline-danger ms-2"
                                                            @if(count($video_links) === 1) disabled @endif>
                                                        <i class="feather-trash"></i>
                                                    </button>
                                                </div>
                                            @endforeach

                                            <button type="button"
                                                    wire:click="addVideolinks"
                                                    class="btn btn-light-brand mt-2">
                                                <i class="feather-plus me-1"></i> Add Variable
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            @endif

                            @if ($currentStep == 5)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">

                                        <div class="row mb-4">
                                            <!-- LEFT SIDE -->
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        SKU <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" wire:model="sku" class="form-control" placeholder="Enter Products SKU">
                                                    @error('sku')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Stock <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text" wire:model="stock" class="form-control">
                                                    @error('stock')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            @if ($currentStep == 6)
                                <div class="tab-pane fade show active">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Upload Images
                                                <small class="text-muted d-block fw-normal">
                                                    JPG / PNG / WEBP · Max 5 MB · 960 × 600 px · Aspect ratio 339:275
                                                </small>
                                            </label>
                                            <div
                                                x-data="{
                                                    isDragging: false,
                                                    handleDrop(e) {
                                                        this.isDragging = false;
                                                        let files = e.dataTransfer.files;
                                                        $refs.input.files = files;
                                                        $refs.input.dispatchEvent(new Event('change', { bubbles: true }));
                                                    }
                                                }"
                                                x-on:dragover.prevent="isDragging = true"
                                                x-on:dragleave.prevent="isDragging = false"
                                                x-on:drop.prevent="handleDrop($event)"
                                                class="border rounded p-4 text-center bg-light position-relative"
                                                :class="{ 'border-primary': isDragging, 'bg-white': isDragging }"
                                                style="cursor:pointer; min-height: 120px;"
                                            >
                                                <input type="file" wire:model="images" x-ref="input" class="d-none" multiple>
                                                <div class="d-flex flex-column align-items-center justify-content-center h-100">
                                                    <i class="fa fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                                    <span class="fw-semibold">Drag & Drop images here</span>
                                                    <span class="text-muted small">or click to browse</span>
                                                </div>
                                                <div x-on:click="$refs.input.click()" style="position:absolute;top:0;left:0;width:100%;height:100%;cursor:pointer;"></div>
                                            </div>

                                            @error('images') <small class="text-danger">{{ $message }}</small> @enderror
                                            @error('images.*') <small class="text-danger">{{ $message }}</small> @enderror
                                            @error('previews.*') <small class="text-danger">{{ $message }}</small> @enderror

                                            <div wire:loading wire:target="images" class="mt-2 text-primary">
                                                <div class="spinner-border spinner-border-sm" role="status"></div>
                                                Uploading images...
                                            </div>
                                        </div>

                                        @if(count($existingImages))
                                            <h6 class="mb-2">Existing Images</h6>

                                            <div class="row g-3 mb-4">
                                                @foreach($existingImages as $index => $img)
                                                    <div class="col-md-3">
                                                        <div class="border rounded p-2 position-relative">

                                                            <img src="{{ $img['url'] }}"
                                                                class="img-fluid rounded mb-2"
                                                                style="height:150px; object-fit:cover; width:100%;">

                                                            @if($img['is_main'] || $main_id == $img['id'])
                                                                <span class="badge bg-success position-absolute top-0 start-0 m-2">
                                                                    Main
                                                                </span>
                                                            @endif

                                                            <div class="d-flex justify-content-between mt-2">
                                                                <button type="button"
                                                                        wire:click="setMainExisting({{ $img['id'] }})"
                                                                        class="btn btn-sm btn-outline-primary">
                                                                    Make Main
                                                                </button>

                                                                <button type="button"
                                                                        wire:click="removeExistingImage({{ $img['id'] }})"
                                                                        class="btn btn-sm btn-outline-danger">
                                                                    Delete
                                                                </button>
                                                            </div>

                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if(count($previews))
                                            <div class="row g-3 mt-3">
                                                @foreach($previews as $index => $preview)
                                                    <div class="col-md-3">
                                                        <div class="border rounded p-2 position-relative">

                                                            @if($preview['file'] instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                                                            <img src="{{ $preview['url'] }}"
                                                                class="img-fluid rounded mb-2"
                                                                style="height:150px; object-fit:cover; width:100%;">
                                                            @endif

                                                            @if($preview['is_main'])
                                                                <span class="badge bg-success position-absolute top-0 start-0 m-2">
                                                                    Main
                                                                </span>
                                                            @endif

                                                            <div class="d-flex justify-content-between mt-2">

                                                                <button type="button"
                                                                        wire:click="setMain({{ $index }})"
                                                                        class="btn btn-sm btn-outline-primary">
                                                                    Make Main
                                                                </button>

                                                                <button type="button"
                                                                        wire:click="removeImage({{ $index }})"
                                                                        class="btn btn-sm btn-outline-danger">
                                                                    Delete
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif



                        </div>

                        <!-- Footer Buttons -->
                        <div class="card-footer d-flex justify-content-between">

                        <button type="button" wire:click="previousStep" class="btn btn-light"
                            @if ($currentStep == 1) disabled @endif>
                            Previous
                        </button>

                        <div class="d-flex gap-2">
                            <button type="button" wire:click="saveStep" class="btn btn-outline-primary" wire:loading.attr="disabled" wire:target="saveStep,saveAndNext">
                                <span wire:loading wire:target="saveStep,saveAndNext" class="spinner-border spinner-border-sm me-1"></span>
                                Save
                            </button>

                            @if ($currentStep < 6)
                                <button type="button" wire:click="saveAndNext" class="btn btn-primary" wire:loading.attr="disabled" wire:target="saveStep,saveAndNext">
                                    <span wire:loading wire:target="saveStep,saveAndNext" class="spinner-border spinner-border-sm me-1"></span>
                                    Save & Next
                                </button>
                            @else
                                {{-- <button type="button" wire:click="saveStep" class="btn btn-success" wire:loading.attr="disabled" wire:target="saveStep,saveAndNext">
                                    <span wire:loading wire:target="saveStep,saveAndNext" class="spinner-border spinner-border-sm me-1"></span>
                                    Save Changes
                                </button> --}}
                            @endif
                        </div>

                    </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Include once per page/component --}}
{!! $this->tinyMceHelpers() !!}

