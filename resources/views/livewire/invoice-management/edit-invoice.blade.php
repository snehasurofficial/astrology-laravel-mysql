<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Edit Invoice</h5>
            </div>
            <ul class="breadcrumb ms-3">
                <li class="breadcrumb-item"><a href="/invoice/list" wire:navigate>Invoice List</a></li>
                <li class="breadcrumb-item">Edit</li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">

                <div class="card stretch stretch-full">
                    <div class="card-body p-4">

                        <!-- GLOBAL ERRORS -->
                        @if ($errors->any())
                            <div class="alert alert-danger mb-3">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Company Info -->
                        <div class="border rounded p-4 bg-light mb-4">
                            <h6 class="fw-bold mb-2">CRAFTYEDGE SOLUTIONS</h6>
                            <p class="mb-1"><strong>Address:</strong> P83 Srirly G.S. Scheme, P. B. Road, Kolkata - 700041</p>
                            <p class="mb-1"><strong>Email:</strong> info@craftyedge.com</p>
                            <p class="mb-0"><strong>Phone:</strong> +1(315) 791-7417</p>
                        </div>

                        <!-- Invoice Details -->
                        <div class="border rounded p-4 mb-4">
                            <h6 class="fw-semibold mb-3">Invoice Details</h6>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Invoice Date *</label>
                                    <input type="date" wire:model="invoice_date" class="form-control">
                                    @error('invoice_date') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Payment Terms *</label>
                                    <select wire:model="payment_term_id" class="form-control">
                                        <option value="">Select Payment Term</option>
                                        <option value="1">Due on Receipt</option>
                                        <option value="2">Net 7</option>
                                        <option value="3">Net 30</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Due Date *</label>
                                    <input type="date" wire:model="due_date" class="form-control">
                                    @error('due_date') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Recipient Name *</label>
                                    <input type="text" wire:model="recipient_name" class="form-control">
                                    @error('recipient_name') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Recipient Email *</label>
                                    <input type="email" wire:model="recipient_email" class="form-control">
                                    @error('recipient_email') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Recipient Address *</label>
                                    <input type="text" wire:model="recipient_address" class="form-control">
                                    @error('recipient_address') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Item Details -->
                        <div class="border rounded p-4 mb-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="fw-semibold">Item Details</h6>
                                <button wire:click="addItem" class="btn btn-primary btn-sm">+ Add More</button>
                            </div>

                            @foreach ($items as $index => $item)
                                <div class="row g-3 align-items-end mt-3 border-bottom pb-3">

                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold">Description *</label>
                                        <input type="text"
                                            wire:model="items.{{ $index }}.description"
                                            class="form-control"
                                            placeholder="Description">
                                        @error("items.$index.description")
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold">Quantity *</label>
                                        <input type="number"
                                            wire:model="items.{{ $index }}.quantity"
                                            class="form-control">
                                        @error("items.$index.quantity")
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold">Unit Price *</label>
                                        <input type="number"
                                            wire:model="items.{{ $index }}.unit_price"
                                            class="form-control">
                                        @error("items.$index.unit_price")
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold">Total</label>
                                        <input type="number"
                                            wire:model="items.{{ $index }}.total_price"
                                            class="form-control"
                                            disabled>
                                    </div>

                                    <div class="col-md-12 text-end mt-2">
                                        @if ($index > 0)
                                            <button class="btn btn-danger btn-sm" wire:click="removeItem({{ $index }})">
                                                Remove
                                            </button>
                                        @endif
                                    </div>

                                </div>
                            @endforeach

                        </div>

                        <!-- Summary Section -->
                        <div class="border rounded p-4 mb-4">
                            <h6 class="fw-semibold mb-3">Summary & Calculations</h6>

                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Total Amount</label>
                                    <input type="number" class="form-control" wire:model="total_amount" disabled>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Discount (%)</label>
                                    <input type="number" class="form-control" wire:model="discount_percent">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Total Discount</label>
                                    <input type="number" class="form-control" wire:model="total_discount" disabled>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Tax (%)</label>
                                    <input type="number" class="form-control" wire:model="tax_percent">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Total Tax</label>
                                    <input type="number" class="form-control" wire:model="total_tax" disabled>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Net Payable</label>
                                    <input type="number" class="form-control" wire:model="net_payable" disabled>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="border rounded p-4 mb-4">
                            <h6 class="fw-semibold mb-3">Notes</h6>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Invoice Note (For Customer)</label>
                                <textarea class="form-control" rows="3" wire:model="customer_note"></textarea>
                            </div>

                            <div>
                                <label class="form-label fw-semibold">Internal Note</label>
                                <textarea class="form-control" rows="3" wire:model="internal_note"></textarea>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-3 d-flex justify-content-end align-items-center">
                            <button wire:click="save" class="btn btn-primary me-2">Update Invoice</button>
                            <a href="/invoice/list" wire:navigate class="btn btn-danger">Cancel</a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
