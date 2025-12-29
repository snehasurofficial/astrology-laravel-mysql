<div class="nxl-content">

    <!-- Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Invoice Details</h5>
            </div>
            <ul class="breadcrumb ms-3">
                <li class="breadcrumb-item"><a href="/invoice/list" wire:navigate>Invoice List</a></li>
                <li class="breadcrumb-item">View Invoice</li>
            </ul>
        </div>

        <div>
            <a href="/invoice/list" wire:navigate class="btn btn-secondary me-2">Back</a>
            <button onclick="window.print()" class="btn btn-primary">Print</button>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">

        <div class="card stretch stretch-full">
            <div class="card-body p-4">

                <!-- Invoice Heading -->
                <div class="d-flex justify-content-between mb-4">
                    <div>
                        <h4 class="fw-bold">Invoice #{{ $invoice->invoice_no }}</h4>
                        <p class="text-muted mb-0">Invoice Date:
                            <strong>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</strong>
                        </p>
                        <p class="text-muted mb-0">Due Date:
                            <strong>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</strong>
                        </p>
                    </div>

                    <div>
                        @if($invoice->status == 'Paid')
                            <span class="badge bg-success px-3 py-2 rounded-pill fs-6">Paid</span>
                        @elseif($invoice->status == 'Overdue')
                            <span class="badge bg-danger px-3 py-2 rounded-pill fs-6">Overdue</span>
                        @else
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fs-6">Pending</span>
                        @endif
                    </div>
                </div>

                <!-- Company & Client Info -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold">From:</h6>
                        <p class="mb-1">CRAFTYEDGE SOLUTIONS</p>
                        <p class="mb-1">P83 Srirly G.S. Scheme, P. B. Road, Kolkata - 700041</p>
                        <p class="mb-1">info@craftyedge.com</p>
                        <p>+1(315) 791-7417</p>
                    </div>

                    <div class="col-md-6">
                        <h6 class="fw-bold">Bill To:</h6>
                        <p class="mb-1">{{ $invoice->recipient_name }}</p>
                        <p class="mb-1">{{ $invoice->recipient_email }}</p>
                        <p>{{ $invoice->recipient_address }}</p>
                    </div>
                </div>

                <!-- Items Table -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Description</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($invoice->items as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->description }}</td>
                                    <td class="text-end">{{ $item->quantity }}</td>
                                    <td class="text-end">₹ {{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end">₹ {{ number_format($item->total_price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Summary -->
                <div class="row justify-content-end">
                    <div class="col-md-4">

                        <ul class="list-group">

                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total Amount:</span>
                                <strong>₹ {{ number_format($invoice->total_amount, 2) }}</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                <span>Discount ({{ $invoice->discount_percent }}%):</span>
                                <strong>₹ {{ number_format($invoice->total_discount, 2) }}</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between">
                                <span>Tax ({{ $invoice->tax_percent }}%):</span>
                                <strong>₹ {{ number_format($invoice->total_tax, 2) }}</strong>
                            </li>

                            <li class="list-group-item d-flex justify-content-between bg-light">
                                <span><strong>Net Payable:</strong></span>
                                <strong class="text-success">₹ {{ number_format($invoice->net_payable, 2) }}</strong>
                            </li>

                        </ul>

                    </div>
                </div>

                <!-- Notes -->
                @if ($invoice->customer_note || $invoice->internal_note)
                    <div class="mt-4 border rounded p-4">
                        <h6 class="fw-bold mb-3">Notes</h6>

                        @if ($invoice->customer_note)
                            <p><strong>Customer Note:</strong> {{ $invoice->customer_note }}</p>
                        @endif

                        @if ($invoice->internal_note)
                            <p><strong>Internal Note:</strong> {{ $invoice->internal_note }}</p>
                        @endif
                    </div>
                @endif

            </div>
        </div>

    </div>

</div>
