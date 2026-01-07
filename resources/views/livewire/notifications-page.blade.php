<div class="nxl-content">
    <!-- PAGE HEADER -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Notifications</h5>
            </div>
            <ul class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Notifications</li>
            </ul>
        </div>
        <div class="page-header-right ms-auto">
            <div class="d-flex gap-2">
                @if($unreadCount > 0)
                    <button wire:click="markAllAsRead" class="btn btn-light-brand">
                        <i class="feather-check-circle me-2"></i>
                        <span>Mark All Read</span>
                    </button>
                @endif
                <button wire:click="deleteAll" 
                        wire:confirm="Are you sure you want to delete all notifications?"
                        class="btn btn-light">
                    <i class="feather-trash-2 me-2"></i>
                    <span>Clear All</span>
                </button>
            </div>
        </div>
    </div>

    <div class="main-content">
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="feather-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <h5 class="fw-bold mb-1">All Notifications</h5>
                                <span class="fs-12 text-muted">
                                    {{ $unreadCount }} unread notification{{ $unreadCount !== 1 ? 's' : '' }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <!-- Filters -->
                        <div class="p-3 border-bottom bg-light">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label fs-12 fw-semibold text-muted">Filter by Type</label>
                                    <select wire:model.live="filterType" class="form-select">
                                        <option value="all">All Types</option>
                                        <option value="order">Orders</option>
                                        <option value="booking">Bookings</option>
                                        <option value="course">Courses</option>
                                        <option value="donation">Donations</option>
                                        <option value="invoice">Invoices</option>
                                        <option value="payment">Payments</option>
                                        <option value="refund">Refunds</option>
                                        <option value="system">System</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fs-12 fw-semibold text-muted">Filter by Status</label>
                                    <select wire:model.live="filterStatus" class="form-select">
                                        <option value="all">All Status</option>
                                        <option value="unread">Unread Only</option>
                                        <option value="read">Read Only</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Notifications List -->
                        <div class="notification-list">
                            @forelse($notifications as $notification)
                                <div class="d-flex align-items-start p-3 border-bottom {{ $notification->isUnread() ? 'bg-soft-primary' : '' }}" 
                                     wire:key="notification-{{ $notification->id }}">
                                    <div class="avatar-text avatar-md bg-soft-{{ $notification->icon_color }} text-{{ $notification->icon_color }} me-3">
                                        <i class="feather-{{ $notification->icon }}"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-start justify-content-between mb-2">
                                            <div>
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <h6 class="fw-bold mb-0">{{ $notification->title }}</h6>
                                                    @if($notification->isUnread())
                                                        <span class="badge badge-phoenix badge-phoenix-primary">New</span>
                                                    @endif
                                                </div>
                                                <span class="badge bg-soft-{{ $notification->icon_color }} text-{{ $notification->icon_color }} fs-11">
                                                    {{ ucfirst($notification->type) }}
                                                </span>
                                            </div>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-icon btn-light" data-bs-toggle="dropdown">
                                                    <i class="feather-more-vertical"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    @if($notification->isUnread())
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)" 
                                                               wire:click="markAsRead({{ $notification->id }})">
                                                                <i class="feather-check me-2"></i>Mark as read
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if($notification->action_url)
                                                        <li>
                                                            <a class="dropdown-item" href="{{ $notification->action_url }}">
                                                                <i class="feather-external-link me-2"></i>View details
                                                            </a>
                                                        </li>
                                                    @endif
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="javascript:void(0)" 
                                                           wire:click="deleteNotification({{ $notification->id }})">
                                                            <i class="feather-trash-2 me-2"></i>Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-2">{{ $notification->message }}</p>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="fs-12 text-muted">
                                                <i class="feather-clock me-1" style="font-size: 10px;"></i>
                                                {{ $notification->time_ago }}
                                            </span>
                                            @if($notification->action_url)
                                                <a href="{{ $notification->action_url }}" 
                                                   class="fs-12 text-primary fw-semibold"
                                                   wire:click="markAsRead({{ $notification->id }})">
                                                    View Details <i class="feather-arrow-right ms-1"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-5 text-center">
                                    <div class="avatar-text avatar-xl bg-soft-primary text-primary mx-auto mb-4">
                                        <i class="feather-bell-off"></i>
                                    </div>
                                    <h5 class="fw-bold mb-2">No notifications found</h5>
                                    <p class="text-muted mb-0">You're all caught up! Check back later for updates.</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Pagination -->
                        @if($notifications->hasPages())
                            <div class="p-3 border-top">
                                {{ $notifications->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
