<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Edit Category</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('category') }}" wire:navigate>Category List</a>
                </li>
                <li class="breadcrumb-item">Edit Category</li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-4">

                        <form wire:submit.prevent="save">

                            <div class="row g-3">

                                <!-- Customer Email -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control"
                                        wire:model="name"
                                        placeholder="Enter Category Name">
                                    @error('name') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                <!-- Parent Category (any level, hierarchical) -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Parent Category</label>
                                    <select class="form-select" wire:model="parent_id">
                                        <option value="">None (Top Level)</option>
                                        @foreach($allCategories as $cat)
                                            <option value="{{$cat['id']}}">{!! $cat['indent'] !!}{{$cat['name']}}</option>
                                        @endforeach
                                    </select>
                                    @error('parent_id') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                <!-- Task Description (TinyMCE) -->
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                                    <div x-data
                                        wire:ignore
                                        x-init="initTinyMCE($wire, 'editor', 'description')">
                                        <textarea id="editor">{!! $description !!}</textarea>
                                    </div>
                                    @error('description') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-section col-md-2">
                                    <div class="form-section-title">Visibility</div>
                                    <div class="btn-group w-100" role="group" aria-label="Visibility">
                                        <button type="button" class="btn btn-sm btn-outline-success {{ $is_visible == 1 ? 'active' : '' }}" wire:click="$set('is_visible', 1)">Show</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary {{ $is_visible == 0 ? 'active' : '' }}" wire:click="$set('is_visible', 0)">Hide</button>
                                    </div>
                                </div>
                                <div class="form-section col-md-2">
                                    <div class="form-section-title">Popular Category</div>
                                    <div class="btn-group w-100" role="group" aria-label="Popular">
                                        <button type="button" class="btn btn-sm btn-outline-success {{ $is_popular == 1 ? 'active' : '' }}" wire:click="$set('is_popular', 1)">Yes</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary {{ $is_popular == 0 ? 'active' : '' }}" wire:click="$set('is_popular', 0)">No</button>
                                    </div>
                                </div>
                                <div class="form-section col-md-2">
                                    <div class="form-section-title">Special Category</div>
                                    <div class="btn-group w-100" role="group" aria-label="Special">
                                        <button type="button" class="btn btn-sm btn-outline-success {{ $is_special == 1 ? 'active' : '' }}" wire:click="$set('is_special', 1)">Yes</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary {{ $is_special == 0 ? 'active' : '' }}" wire:click="$set('is_special', 0)">No</button>
                                    </div>
                                </div>
                                <div class="form-section col-md-2">
                                    <div class="form-section-title">Show on Home Page</div>
                                    <div class="btn-group w-100" role="group" aria-label="Home">
                                        <button type="button" class="btn btn-sm btn-outline-success {{ $is_home == 1 ? 'active' : '' }}" wire:click="$set('is_home', 1)">Yes</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary {{ $is_home == 0 ? 'active' : '' }}" wire:click="$set('is_home', 0)">No</button>
                                    </div>
                                </div>
                                <div class="form-section col-md-2">
                                    <div class="form-section-title">Show on Menu</div>
                                    <div class="btn-group w-100" role="group" aria-label="Menu">
                                        <button type="button" class="btn btn-sm btn-outline-success {{ $is_menu == 1 ? 'active' : '' }}" wire:click="$set('is_menu', 1)">Yes</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary {{ $is_menu == 0 ? 'active' : '' }}" wire:click="$set('is_menu', 0)">No</button>
                                    </div>
                                </div>
                                <div class="wd-100 ht-100 position-relative overflow-hidden border border-gray-2 rounded">
                                    @if ($image)
                                        <img src="{{ $image->temporaryUrl() }}" class="img-fluid rounded h-100 w-100">
                                    @elseif ($existingImage)
                                        <img src="{{ $existingImage }}" class="img-fluid rounded h-100 w-100">
                                    @else
                                        <img src="https://duncanlock.net/images/posts/better-figures-images-plugin-for-pelican/dummy-200x200.png" class="img-fluid rounded h-100 w-100">
                                    @endif
                                    <label class="position-absolute start-50 top-50 translate-middle h-100 w-100 d-flex align-items-center justify-content-center c-pointer upload-button">
                                        <i class="feather feather-camera fs-3 text-white"></i>
                                        <input type="file" class="d-none" wire:model="image" accept="image/png,image/jpeg,image/jpg">
                                    </label>
                                </div>
                            </div>

                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Update</button>
                                <a href="{{ route('category') }}" wire:navigate class="btn btn-danger px-4">Cancel</a>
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
