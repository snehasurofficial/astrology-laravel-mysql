<?php

namespace App\Livewire;

use App\Services\NotificationService;
use Livewire\Component;
use Livewire\WithPagination;

class NotificationBell extends Component
{
    use WithPagination;

    public $showDropdown = false;
    public $unreadCount = 0;

    protected $listeners = ['notificationCreated' => 'refreshNotifications'];

    public function mount()
    {
        $this->refreshNotifications();
    }

    public function refreshNotifications()
    {
        $notificationService = new NotificationService();
        $this->unreadCount = $notificationService->getUnreadCount(auth()->user());
    }

    public function toggleDropdown()
    {
        $this->showDropdown = !$this->showDropdown;
    }

    public function markAsRead($notificationId)
    {
        $notificationService = new NotificationService();
        $notificationService->markAsRead($notificationId);
        $this->refreshNotifications();
        $this->dispatch('notificationRead');
    }

    public function markAllAsRead()
    {
        $notificationService = new NotificationService();
        $notificationService->markAllAsRead(auth()->user());
        $this->refreshNotifications();
        $this->dispatch('notificationRead');
        $this->js("Swal.fire({icon: 'success', title: 'All notifications marked as read', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000})");
    }

    public function deleteNotification($notificationId)
    {
        $notificationService = new NotificationService();
        $notificationService->delete($notificationId);
        $this->refreshNotifications();
        $this->js("Swal.fire({icon: 'success', title: 'Notification deleted', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000})");
    }

    public function render()
    {
        $notificationService = new NotificationService();
        $notifications = $notificationService->getNotifications(auth()->user(), 10);

        return view('livewire.notification-bell', [
            'notifications' => $notifications,
        ]);
    }
}
