<?php

namespace App\Livewire;

use App\Models\Notification;
use App\Services\NotificationService;
use Livewire\Component;
use Livewire\WithPagination;

class NotificationsPage extends Component
{
    use WithPagination;

    public $filterType = 'all';
    public $filterStatus = 'all';

    public function markAsRead($notificationId)
    {
        $notificationService = new NotificationService();
        $notificationService->markAsRead($notificationId);
        $this->dispatch('notificationRead');
    }

    public function markAllAsRead()
    {
        $notificationService = new NotificationService();
        $notificationService->markAllAsRead(auth()->user());
        $this->dispatch('notificationRead');
        session()->flash('success', 'All notifications marked as read');
    }

    public function deleteNotification($notificationId)
    {
        $notificationService = new NotificationService();
        $notificationService->delete($notificationId);
        session()->flash('success', 'Notification deleted');
    }

    public function deleteAll()
    {
        $notificationService = new NotificationService();
        $count = $notificationService->deleteAll(auth()->user());
        session()->flash('success', "Deleted {$count} notifications");
    }

    public function render()
    {
        $query = Notification::where('notifiable_type', get_class(auth()->user()))
            ->where('notifiable_id', auth()->id())
            ->orderBy('created_at', 'desc');

        // Filter by type
        if ($this->filterType !== 'all') {
            $query->where('type', $this->filterType);
        }

        // Filter by status
        if ($this->filterStatus === 'unread') {
            $query->unread();
        } elseif ($this->filterStatus === 'read') {
            $query->read();
        }

        $notifications = $query->paginate(15);

        $notificationService = new NotificationService();
        $unreadCount = $notificationService->getUnreadCount(auth()->user());

        return view('livewire.notifications-page', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }
}
