<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Create New Task</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('tasks.list') }}" wire:navigate>Task List</a>
                </li>
                <li class="breadcrumb-item">Create</li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="card stretch stretch-full">
                    <div class="card-body p-4">

                        <form wire:submit.prevent="submit">

                            <div class="row g-3">

                                <!-- Customer Email -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        Customer Primary Email <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control"
                                        wire:model="customer_email"
                                        placeholder="Primary Email">
                                    @error('customer_email') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                <!-- Delivered Through -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Task Delivered Through <span class="text-danger">*</span></label>
                                    <select class="form-select" wire:model="delivered_through">
                                        <option value="">Select</option>
                                        <option>Email</option>
                                        <option>Phone</option>
                                        <option>WhatsApp</option>
                                    </select>
                                    @error('delivered_through') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                <!-- Subject -->
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Task Subject <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" wire:model="subject" placeholder="Task Subject">
                                    @error('subject') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                <!-- Priority -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Task Priority</label>
                                    <select class="form-select" wire:model="priority">
                                        <option>Normal</option>
                                        <option>Low</option>
                                        <option>High</option>
                                        <option>Urgent</option>
                                    </select>
                                </div>

                                <!-- Task Description (TinyMCE) -->
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Task Description <span class="text-danger">*</span></label>
                                    <div x-data
                                        wire:ignore
                                        x-init="initTinyMCE($wire, 'editor', 'html_template')">
                                        <textarea id="editor">{!! $html_template !!}</textarea>
                                    </div>
                                    @error('html_template') <p class="text-danger small">{{ $message }}</p> @enderror
                                </div>

                                <!-- Internal Note -->
                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Task Note (Internal)</label>
                                    <textarea class="form-control" wire:model="internal_note" rows="3"></textarea>
                                </div>

                            </div>

                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4">Submit</button>
                                <a href="{{ route('tasks.list') }}" wire:navigate class="btn btn-danger px-4">Cancel</a>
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
