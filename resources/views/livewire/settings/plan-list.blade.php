<div class="nxl-content">
    <!-- Styles -->
    <style>
        .plan-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            transition: all 0.2s ease-in-out;
            background: #fff;
        }

        .plan-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
        }

        .plan-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px dashed #e2e8f0;
            padding-bottom: .5rem;
            margin-bottom: .5rem;
        }

        .plan-title {
            font-weight: 600;
            font-size: 1rem;
            color: #1e293b;
        }

        .badge-active {
            background: #dcfce7;
            color: #166534;
            font-size: .75rem;
            padding: 4px 10px;
            border-radius: 50px;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #991b1b;
            font-size: .75rem;
            padding: 4px 10px;
            border-radius: 50px;
        }

        .plan-price {
            font-size: 1.2rem;
            font-weight: 700;
            color: #16a34a;
        }

        .plan-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f1f5f9;
            padding-top: .75rem;
            margin-top: 1rem;
        }

        .btn-action {
            border: none;
            background: transparent;
            color: #475569;
            padding: .4rem .5rem;
            border-radius: 6px;
            transition: .2s;
        }

        .btn-action:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #64748b;
        }

        .empty-state i {
            font-size: 2.5rem;
            opacity: .6;
        }

        .view-toggle .active {
            background-color: #0d6efd;
            color: #fff;
        }

        /* Modal Styling */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(4px);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1050;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            width: 620px;
            max-width: 95%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: fadeIn .25s ease-in-out;
        }

        .modal-header {
            background: linear-gradient(135deg, #2563eb, #0ea5e9);
            color: white;
            padding: 1.25rem 1.5rem;
            position: relative;
        }

        .modal-header h5 {
            font-weight: 600;
            font-size: 1.15rem;
            margin: 0;
        }

        .modal-header .close-btn {
            position: absolute;
            right: 1.2rem;
            top: 1.1rem;
            color: #fff;
            background: rgba(255, 255, 255, 0.15);
            border: none;
            border-radius: 6px;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
        }

        .modal-header .close-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-body .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }

        .info-item {
            background: #f9fafb;
            border-radius: 8px;
            padding: .75rem 1rem;
            font-size: .875rem;
            line-height: 1.4;
        }

        .info-item strong {
            color: #1e293b;
            display: block;
            margin-bottom: 3px;
            font-weight: 600;
        }

        .info-item span {
            color: #475569;
        }

        .modal-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e2e8f0;
            background: #f9fafb;
            text-align: right;
        }

        .modal-footer button {
            font-size: .875rem;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Plans & Pricing</h5>
                <small class="text-muted d-block">Manage all available plans</small>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item active">Plan List</li>
            </ul>
        </div>
    </div>


    <!-- Main Content -->
    <div class="main-content">

        <!-- Toolbar -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="width: 260px;">

                    <input type="text" wire:model.live="search" class="form-control border-0 shadow-sm"
                        placeholder="Search plans..."><span class="input-group-text bg-light border-0">
                        <i class="fa-solid fa-search text-muted"></i>
                    </span>
                </div>

                <a href="{{ route('plans.create') }}" wire:navigate
                    class="btn btn-sm btn-primary d-flex align-items-center gap-1">
                    <i class="fa-solid fa-plus"></i>
                    <span>Add New Plan</span>
                </a>
            </div>


            <!-- View Toggle -->
            <div class="view-toggle btn-group btn-group-sm">
                <button type="button" class="btn {{ $viewMode === 'table' ? 'active' : 'btn-light' }}"
                    wire:click="changeView('table')">
                    <i class="fa-solid fa-list"></i>
                </button>
                <button type="button" class="btn {{ $viewMode === 'card' ? 'active' : 'btn-light' }}"
                    wire:click="changeView('card')">
                    <i class="fa-solid fa-grip"></i>
                </button>
            </div>

        </div>

        <!-- Table View -->
        @if ($viewMode === 'table')
            <div class="card stretch stretch-full">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Plan Name</th>
                                    <th>Amount ($)</th>
                                    <th>Discount (%)</th>
                                    <th>Sale Price ($)</th>
                                    <th>Validity</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($plans as $index => $plan)
                                    <tr>
                                        <td>{{ $plans->firstItem() + $index }}</td>
                                        <td><strong>{{ $plan->plan_name ?? '—' }}</strong></td>
                                        <td>${{ number_format($plan->plan_amount, 2) }}</td>
                                        <td>{{ $plan->plan_discount }}%</td>
                                        <td><span
                                                class="fw-semibold text-success">${{ number_format($plan->plan_sale_price, 2) }}</span>
                                        </td>
                                        <td>{{ $plan->plan_validity }} Days</td>
                                        <td>
                                            @if ($plan->status)
                                                <span class="badge-active">Active</span>
                                            @else
                                                <span class="badge-inactive">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $plan->created_at->format('d M, Y') }}</td>
                                        <td class="text-center">
                                            <button wire:click="view({{ $plan->id }})" class="btn-action"><i
                                                    class="fa-solid fa-eye"></i></button>
                                            <button wire:click="edit({{ $plan->id }})"
                                                class="btn-action text-primary"><i
                                                    class="fa-solid fa-pen-to-square"></i></button>
                                            <button wire:click="confirmDelete({{ $plan->id }})"
                                                class="btn-action text-danger"><i
                                                    class="fa-solid fa-trash"></i></button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="empty-state"><i class="fa-solid fa-box-open"></i>
                                            <div>No plans found</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $plans->links('pagination::bootstrap-5') }}</div>
                </div>
            </div>
        @endif

        <!-- Card View -->
        @if ($viewMode === 'card')
            <div class="row g-4">
                @forelse($plans as $plan)
                    <div class="col-md-6 col-xl-3">
                        <div class="plan-card p-3 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="plan-header">
                                    <div>
                                        <div class="plan-title">{{ $plan->plan_name ?? '—' }}</div>
                                        <div class="text-muted small">{{ $plan->plan_hour }} hr(s)</div>
                                    </div>
                                    @if ($plan->status)
                                        <span class="badge-active">Active</span>
                                    @else
                                        <span class="badge-inactive">Inactive</span>
                                    @endif
                                </div>
                                <div class="d-flex align-items-baseline gap-2">
                                    <div class="plan-price">${{ number_format($plan->plan_sale_price, 2) }}</div>
                                    @if ($plan->plan_discount > 0)
                                        <div class="text-muted small">
                                            <del>${{ number_format($plan->plan_amount, 2) }}</del>
                                            <span class="text-success">(-{{ $plan->plan_discount }}%)</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="mt-2 text-muted small">
                                    Validity: {{ $plan->plan_validity }} days<br>
                                    Extra Hour: ${{ number_format($plan->extra_hour_charges, 2) }}
                                </div>
                            </div>
                            <div class="plan-footer">
                                <small class="text-muted">Created: {{ $plan->created_at->format('d M, Y') }}</small>
                                <div>
                                    <button wire:click="view({{ $plan->id }})" class="btn-action"><i
                                            class="fa-solid fa-eye"></i></button>
                                    <button wire:click="edit({{ $plan->id }})" class="btn-action text-primary"><i
                                            class="fa-solid fa-pen-to-square"></i></button>
                                    <button wire:click="confirmDelete({{ $plan->id }})"
                                        class="btn-action text-danger"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state"><i class="fa-solid fa-box-open"></i>
                            <div>No plans found</div>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">{{ $plans->links('pagination::bootstrap-5') }}</div>
        @endif

        <!-- Quick View Modal -->
        @if ($showModal && $selectedPlan)
            <div class="modal-backdrop" wire:click.self="closeModal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="text-white">{{ $selectedPlan->plan_name ?? 'Plan Details' }}</h5>
                        <button wire:click="closeModal" class="close-btn"><i class="fa-solid fa-xmark"></i></button>
                    </div>

                    <div class="modal-body">
                        <div class="info-grid">
                            <div class="info-item"><strong>Plan Hours</strong><span>{{ $selectedPlan->plan_hour }}
                                    hr(s)</span></div>
                            <div class="info-item"><strong>Plan
                                    Validity</strong><span>{{ $selectedPlan->plan_validity }} days</span></div>
                            <div class="info-item">
                                <strong>Amount</strong><span>${{ number_format($selectedPlan->plan_amount, 2) }}</span>
                            </div>
                            <div class="info-item">
                                <strong>Discount</strong><span>{{ $selectedPlan->plan_discount }}%</span>
                            </div>
                            <div class="info-item"><strong>Sale
                                    Price</strong><span>${{ number_format($selectedPlan->plan_sale_price, 2) }}</span>
                            </div>
                            <div class="info-item"><strong>Extra Hour
                                    Charge</strong><span>${{ number_format($selectedPlan->extra_hour_charges, 2) }}</span>
                            </div>
                            <div class="info-item"><strong>Status</strong>
                                @if ($selectedPlan->status)
                                    <span class="text-success">Active</span>
                                @else
                                    <span class="text-danger">Inactive</span>
                                @endif
                            </div>
                            <div class="info-item" style="grid-column: span 2;">
                                <strong>Description</strong>
                                <span>{{ $selectedPlan->plan_description ?: '—' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button wire:click="edit({{ $selectedPlan->id }})" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-pen-to-square"></i> Edit Plan
                        </button>
                        <button wire:click="closeModal" class="btn btn-light btn-sm">Close</button>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Scripts -->
    <script>
        document.addEventListener('livewire:initialized', () => {
            const saved = localStorage.getItem('planViewMode');
            if (saved && @this.get('viewMode') !== saved) {
                @this.set('viewMode', saved);
            }
            Livewire.on('viewModeChanged', (mode) => localStorage.setItem('planViewMode', mode));
            Livewire.on('showDeleteConfirm', (id) => {
                Swal.fire({
                    title: 'Delete this plan?',
                    text: 'This action cannot be undone!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!',
                }).then((result) => {
                    if (result.isConfirmed) Livewire.dispatch('deleteConfirmed', id);
                });
            });
        });
    </script>
</div>
