<div class="dropdown">
    <a href="javascript:void(0)"
       class="nxl-head-link dropdown-toggle position-relative d-inline-flex align-items-center"
       data-bs-toggle="dropdown"
       data-bs-auto-close="outside"
       data-bs-display="static"
       data-bs-offset="0,10">
        <i class="feather-bell"></i>
        @if($unreadCount > 0)
            <span class="badge bg-danger badge-sm rounded-pill position-absolute top-0 start-100 translate-middle">
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </a>

    <div class="dropdown-menu dropdown-menu-end dropdown-menu-lg p-0"
         style="left: auto; right: 0; width: min(350px, calc(100vw - 2rem)); overflow-x: hidden;">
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

                                <div class="dropdown dropstart">
                                    <button type="button"
                                            class="btn btn-sm btn-icon btn-light"
                                            data-bs-toggle="dropdown"
                                            data-bs-offset="0,6"
                                            aria-expanded="false"
                                            aria-label="Notification actions">
                                        <i class="feather-more-vertical"></i>
                                    </button>

                                    <div class="dropdown-menu" style="min-width: 180px;">
                                        @if($notification->isUnread())
                                            <button type="button"
                                                    class="dropdown-item d-flex align-items-center"
                                                    wire:click="markAsRead({{ $notification->id }})">
                                                <i class="feather-check me-2"></i>
                                                <span>Mark as read</span>
                                            </button>
                                        @endif

                                        @if($notification->action_url)
                                            <a class="dropdown-item d-flex align-items-center"
                                               href="{{ $notification->action_url }}"
                                               wire:click="markAsRead({{ $notification->id }})">
                                                <i class="feather-external-link me-2"></i>
                                                <span>View details</span>
                                            </a>
                                        @endif

                                        <div class="dropdown-divider"></div>

                                        <button type="button"
                                                class="dropdown-item text-danger d-flex align-items-center"
                                                wire:click="deleteNotification({{ $notification->id }})">
                                            <i class="feather-trash-2 me-2"></i>
                                            <span>Delete</span>
                                        </button>
                                    </div>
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
