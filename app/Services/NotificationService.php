<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    /**
     * Create a new notification
     */
    public function create(
        Model $notifiable,
        string $type,
        string $title,
        string $message,
        ?array $data = null,
        ?string $actionUrl = null,
        ?string $icon = null,
        string $iconColor = 'primary'
    ): Notification {
        return Notification::create([
            'notifiable_type' => get_class($notifiable),
            'notifiable_id' => $notifiable->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
            'action_url' => $actionUrl,
            'icon' => $icon ?? $this->getDefaultIcon($type),
            'icon_color' => $iconColor,
        ]);
    }

    /**
     * Create order notification
     */
    public function notifyOrder(User $user, $order, string $status): Notification
    {
        $messages = [
            'pending' => 'Your order has been placed successfully.',
            'processing' => 'Your order is being processed.',
            'shipped' => 'Your order has been shipped.',
            'delivered' => 'Your order has been delivered.',
            'cancelled' => 'Your order has been cancelled.',
        ];

        return $this->create(
            notifiable: $user,
            type: Notification::TYPE_ORDER,
            title: 'Order ' . ucfirst($status),
            message: $messages[$status] ?? 'Order status updated.',
            data: ['order_id' => $order->id, 'status' => $status],
            actionUrl: route('orders.show', $order->id),
            icon: 'shopping-bag',
            iconColor: $status === 'delivered' ? 'success' : 'primary'
        );
    }

    /**
     * Create booking notification
     */
    public function notifyBooking($notifiable, $booking, string $status): Notification
    {
        $messages = [
            'pending' => 'Your consultation booking has been received.',
            'confirmed' => 'Your consultation has been confirmed.',
            'completed' => 'Your consultation has been completed.',
            'cancelled' => 'Your consultation has been cancelled.',
        ];

        return $this->create(
            notifiable: $notifiable,
            type: Notification::TYPE_BOOKING,
            title: 'Booking ' . ucfirst($status),
            message: $messages[$status] ?? 'Booking status updated.',
            data: ['booking_id' => $booking->id, 'status' => $status],
            actionUrl: route('bookings.show', $booking->id),
            icon: 'calendar',
            iconColor: $status === 'completed' ? 'success' : 'warning'
        );
    }

    /**
     * Create course enrollment notification
     */
    public function notifyEnrollment(User $user, $enrollment, $course): Notification
    {
        return $this->create(
            notifiable: $user,
            type: Notification::TYPE_COURSE,
            title: 'Course Enrollment Successful',
            message: "You have been enrolled in {$course->title}.",
            data: ['enrollment_id' => $enrollment->id, 'course_id' => $course->id],
            actionUrl: route('courses.show', $course->id),
            icon: 'book-open',
            iconColor: 'success'
        );
    }

    /**
     * Create donation notification
     */
    public function notifyDonation(User $user, $donation, $campaign = null): Notification
    {
        $message = $campaign
            ? "Thank you for your donation to {$campaign->title}."
            : "Thank you for your generous donation.";

        return $this->create(
            notifiable: $user,
            type: Notification::TYPE_DONATION,
            title: 'Donation Received',
            message: $message,
            data: ['donation_id' => $donation->id, 'amount' => $donation->amount],
            actionUrl: route('donations.show', $donation->id),
            icon: 'heart',
            iconColor: 'success'
        );
    }

    /**
     * Create payment notification
     */
    public function notifyPayment(User $user, string $status, float $amount, string $reference): Notification
    {
        $messages = [
            'success' => 'Your payment of ₹' . number_format($amount, 2) . ' was successful.',
            'failed' => 'Your payment of ₹' . number_format($amount, 2) . ' failed.',
            'pending' => 'Your payment of ₹' . number_format($amount, 2) . ' is pending.',
        ];

        return $this->create(
            notifiable: $user,
            type: Notification::TYPE_PAYMENT,
            title: 'Payment ' . ucfirst($status),
            message: $messages[$status] ?? 'Payment status updated.',
            data: ['amount' => $amount, 'reference' => $reference, 'status' => $status],
            icon: 'credit-card',
            iconColor: $status === 'success' ? 'success' : ($status === 'failed' ? 'danger' : 'warning')
        );
    }

    /**
     * Create invoice notification
     */
    public function notifyInvoice(User $user, $invoice, string $status): Notification
    {
        $messages = [
            'draft' => 'A new invoice has been created.',
            'sent' => 'An invoice has been sent to you.',
            'paid' => 'Your invoice payment has been received.',
            'overdue' => 'Your invoice is now overdue.',
        ];

        return $this->create(
            notifiable: $user,
            type: Notification::TYPE_INVOICE,
            title: 'Invoice ' . ucfirst($status),
            message: $messages[$status] ?? 'Invoice status updated.',
            data: ['invoice_id' => $invoice->id, 'status' => $status],
            actionUrl: route('invoices.show', $invoice->id),
            icon: 'file-text',
            iconColor: $status === 'paid' ? 'success' : ($status === 'overdue' ? 'danger' : 'primary')
        );
    }

    /**
     * Create system notification
     */
    public function notifySystem($notifiable, string $title, string $message, ?array $data = null): Notification
    {
        return $this->create(
            notifiable: $notifiable,
            type: Notification::TYPE_SYSTEM,
            title: $title,
            message: $message,
            data: $data,
            icon: 'bell',
            iconColor: 'info'
        );
    }

    /**
     * Create refund notification
     */
    public function notifyRefund(User $user, $refund, string $status): Notification
    {
        $messages = [
            'pending' => 'Your refund request is being processed.',
            'approved' => 'Your refund has been approved.',
            'completed' => 'Your refund of ₹' . number_format($refund->amount, 2) . ' has been processed.',
            'rejected' => 'Your refund request has been rejected.',
        ];

        return $this->create(
            notifiable: $user,
            type: Notification::TYPE_REFUND,
            title: 'Refund ' . ucfirst($status),
            message: $messages[$status] ?? 'Refund status updated.',
            data: ['refund_id' => $refund->id, 'amount' => $refund->amount, 'status' => $status],
            icon: 'rotate-ccw',
            iconColor: $status === 'completed' ? 'success' : ($status === 'rejected' ? 'danger' : 'warning')
        );
    }

    /**
     * Send notification to specific user
     */
    public function send(
        int $userId,
        string $title,
        string $message,
        string $type = 'system',
        ?int $relatedId = null,
        ?string $relatedType = null,
        ?string $actionUrl = null
    ): Notification {
        $user = User::findOrFail($userId);

        return $this->create(
            notifiable: $user,
            type: $type,
            title: $title,
            message: $message,
            data: $relatedId && $relatedType ? [
                'related_id' => $relatedId,
                'related_type' => $relatedType
            ] : null,
            actionUrl: $actionUrl
        );
    }

    /**
     * Send notification to all admins
     */
    public function sendToAdmins(
        string $title,
        string $message,
        string $type = 'system',
        ?int $relatedId = null,
        ?string $relatedType = null,
        ?string $actionUrl = null
    ): int {
        $roleTable = config('permission.table_names.roles', 'roles');
        $modelHasRolesTable = config('permission.table_names.model_has_roles', 'model_has_roles');
        $modelMorphKey = config('permission.column_names.model_morph_key', 'model_id');

        $adminIds = DB::table($modelHasRolesTable)
            ->join($roleTable, $roleTable.'.id', '=', $modelHasRolesTable.'.role_id')
            ->where($modelHasRolesTable.'.model_type', User::class)
            ->whereIn($roleTable.'.name', ['Admin', 'admin', 'Super Admin'])
            ->distinct()
            ->pluck($modelHasRolesTable.'.'.$modelMorphKey);

        $admins = User::whereIn('id', $adminIds)->get();

        $count = 0;

        foreach ($admins as $admin) {
            if (! $admin instanceof User) {
                continue;
            }

            $this->create(
                notifiable: $admin,
                type: $type,
                title: $title,
                message: $message,
                data: $relatedId && $relatedType ? [
                    'related_id' => $relatedId,
                    'related_type' => $relatedType
                ] : null,
                actionUrl: $actionUrl
            );
            $count++;
        }

        return $count;
    }

    /**
     * Get notifications for a notifiable entity
     */
    public function getNotifications(Model $notifiable, int $limit = 10)
    {
        return Notification::where('notifiable_type', get_class($notifiable))
            ->where('notifiable_id', $notifiable->id)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get unread count for a notifiable entity
     */
    public function getUnreadCount(Model $notifiable): int
    {
        return Notification::where('notifiable_type', get_class($notifiable))
            ->where('notifiable_id', $notifiable->id)
            ->unread()
            ->count();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(int $notificationId): bool
    {
        $notification = Notification::find($notificationId);
        if ($notification) {
            $notification->markAsRead();
            return true;
        }
        return false;
    }

    /**
     * Mark all notifications as read for a notifiable entity
     */
    public function markAllAsRead(Model $notifiable): int
    {
        return Notification::where('notifiable_type', get_class($notifiable))
            ->where('notifiable_id', $notifiable->id)
            ->unread()
            ->update(['read_at' => now()]);
    }

    /**
     * Delete notification
     */
    public function delete(int $notificationId): bool
    {
        return Notification::destroy($notificationId) > 0;
    }

    /**
     * Delete all notifications for a notifiable entity
     */
    public function deleteAll(Model $notifiable): int
    {
        return Notification::where('notifiable_type', get_class($notifiable))
            ->where('notifiable_id', $notifiable->id)
            ->delete();
    }

    /**
     * Get default icon for notification type
     */
    private function getDefaultIcon(string $type): string
    {
        return match ($type) {
            Notification::TYPE_ORDER => 'shopping-bag',
            Notification::TYPE_BOOKING => 'calendar',
            Notification::TYPE_COURSE => 'book-open',
            Notification::TYPE_DONATION => 'heart',
            Notification::TYPE_INVOICE => 'file-text',
            Notification::TYPE_PAYMENT => 'credit-card',
            Notification::TYPE_REFUND => 'rotate-ccw',
            Notification::TYPE_SYSTEM => 'bell',
            default => 'bell',
        };
    }
}
