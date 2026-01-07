<div class="dropdown">
    <a href="javascript:void(0)" class="dropdown-toggle" data-bs-toggle="dropdown" data-bs-auto-close="outside">
        <i class="feather-bell"></i>
        @if($unreadCount > 0)
            <span class="badge bg-danger badge-sm rounded-pill position-absolute top-0 end-0">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </a>
    <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg p-0" style="min-width: 350px;">
        <div class="card shadow-none border-0 m-0">
            <div class="card-header border-bottom">
                <div class="d-flex align-items-center justify-content-between">
                    <h6 class="fw-bold mb-0">Notifications</h6>
                    <div class="d-flex gap-2">
                        @if($unreadCount > 0)
                            <button wire:click="markAllAsRead" class="btn btn-sm btn-light-brand">
                                <i class="feather-check-circle me-1" style="font-size: 12px;"></i>
                                <span class="fs-11">Mark all read</span>
                            </button>
                        @endif
                        <a href="{{ route('notifications.all') }}" class="btn btn-sm btn-light">
                            <span class="fs-11">View All</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body p-0" style="max-height: 400px; overflow-y: auto;">
                @forelse($notifications as $notification)
                    <div class="d-flex align-items-start p-3 border-bottom {{ $notification->isUnread() ? 'bg-soft-primary' : '' }}" 
                         wire:key="notification-{{ $notification->id }}">
                        <div class="avatar-text avatar-sm bg-soft-{{ $notification->icon_color }} text-{{ $notification->icon_color }} me-3">
                            <i class="feather-{{ $notification->icon }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-1 fs-13">{{ $notification->title }}</h6>
                                    <p class="text-muted mb-2 fs-12">{{ $notification->message }}</p>
                                    <span class="fs-11 text-muted">
                                        <i class="feather-clock me-1" style="font-size: 10px;"></i>
                                        {{ $notification->time_ago }}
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
                            @if($notification->action_url)
                                <a href="{{ $notification->action_url }}" 
                                   class="btn btn-sm btn-light-brand mt-2"
                                   wire:click="markAsRead({{ $notification->id }})">
                                    View Details
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="p-5 text-center">
                        <div class="avatar-text avatar-lg bg-soft-primary text-primary mx-auto mb-3">
                            <i class="feather-bell-off"></i>
                        </div>
                        <h6 class="fw-bold mb-1">No notifications</h6>
                        <p class="text-muted fs-12 mb-0">You're all caught up!</p>
                    </div>
                @endforelse
            </div>
            @if($notifications->count() > 0)
                <div class="card-footer border-top text-center">
                    <a href="{{ route('notifications.all') }}" class="text-primary fw-semibold fs-12">
                        View All Notifications <i class="feather-arrow-right ms-1"></i>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
