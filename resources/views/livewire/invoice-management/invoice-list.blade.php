<div class="nxl-content">

    <!-- Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Invoice List</h5>
            </div>
            <ul class="breadcrumb ms-3">
                <li class="breadcrumb-item"><a href="#" wire:navigate>Dashboard</a></li>
                <li class="breadcrumb-item">Invoices</li>
            </ul>
        </div>

        <div class="page-header-right ms-auto">
            <a href="/invoice/create" wire:navigate class="btn btn-primary">
                + Create Invoice
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="card stretch stretch-full">
            <div class="card-body p-4">

                <!-- Filters -->
                <div class="row g-3 mb-4">

                    <div class="col-md-3">
                        <input type="text" wire:model.live="search"
                               class="form-control" placeholder="Search invoice, client...">
                    </div>

                    <div class="col-md-3">
                        <select class="form-control" wire:model.live="status">
                            <option value="">Filter by Status</option>
                            <option value="Paid">Paid</option>
                            <option value="Pending">Pending</option>
                            <option value="Overdue">Overdue</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <input type="date" class="form-control" wire:model="from_date">
                    </div>

                    <div class="col-md-3">
                        <input type="date" class="form-control" wire:model="to_date">
                    </div>

                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light text-white">
                            <tr>
                                <th>Sl No</th>
                                <th>Invoice No</th>
                                <th>Recipient Name</th>
                                <th>Recipient Email</th>
                                <th>Invoice Date</th>
                                <th>Payment Term</th>
                                <th>Due Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Transaction</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($invoices as $index => $invoice)
                                <tr>
                                    <td>{{ $invoices->firstItem() + $index }}</td>

                                    <td class="fw-semibold text-primary">
                                        {{ $invoice->invoice_no }}
                                    </td>

                                    <td>{{ $invoice->recipient_name }}</td>

                                    <td class="text-muted">{{ $invoice->recipient_email }}</td>

                                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M Y') }}</td>

                                    <td>{{ $invoice->paymentTerm->name ?? '-' }}</td>

                                    <td>{{ \Carbon\Carbon::parse($invoice->due_date)->format('d M Y') }}</td>

                                    <td><strong>₹ {{ number_format($invoice->net_payable, 2) }}</strong></td>

                                    <td>
                                        @if($invoice->status == 'Paid')
                                            <span class="badge bg-success px-3 py-2 rounded-pill">Paid</span>
                                        @elseif($invoice->status == 'Overdue')
                                            <span class="badge bg-danger px-3 py-2 rounded-pill">Overdue</span>
                                        @else
                                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Pending</span>
                                        @endif
                                    </td>

                                    <td>{{ $invoice->created_at->format('d M Y') }}</td>

                                    <td>
                                        @if ($invoice->transaction_id)
                                            <div class="small text-muted">
                                                Txn: <b>{{ $invoice->transaction_id }}</b>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="/invoice/view/{{ $invoice->id }}" class="btn btn-sm btn-outline-primary">View</a>
                                            <a href="/invoice/edit/{{ $invoice->id }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                            <button wire:click="delete({{ $invoice->id }})"
                                                    class="btn btn-sm btn-outline-danger">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted">
                                        No invoices found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-end mt-3">
                    {{ $invoices->links() }}
                </div>

            </div>
        </div>
    </div>

</div>
