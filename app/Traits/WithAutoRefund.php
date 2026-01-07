<?php

namespace App\Traits;

use App\Models\Refund;
use App\Services\RefundService;
use App\Services\WalletService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;

trait WithAutoRefund
{
    /**
     * Automatically process refund on cancellation
     */
    public function processAutoRefund(
        string $refundableType,
        int $refundableId,
        int $userId,
        float $amount,
        string $reason,
        bool $autoApprove = true
    ): ?Refund {
        if ($amount <= 0) {
            return null;
        }

        try {
            DB::beginTransaction();

            $refundService = app(RefundService::class);

            // Create refund request
            $refund = $refundService->createRefund(
                refundableType: $refundableType,
                refundableId: $refundableId,
                userId: $userId,
                amount: $amount,
                reason: $reason,
                method: 'wallet' // Default to wallet for auto-refunds
            );

            // Auto-approve if enabled
            if ($autoApprove) {
                $refund = $refundService->processRefund(
                    refundId: $refund->id,
                    status: 'approved',
                    adminNotes: 'Auto-approved on cancellation',
                    processedBy: null // System processed
                );

                // Notify user
                app(NotificationService::class)->send(
                    userId: $userId,
                    title: 'Refund Processed',
                    message: "Your refund of ₹{$amount} has been automatically processed and credited to your wallet.",
                    type: 'refund',
                    relatedId: $refund->id,
                    relatedType: 'App\Models\Refund'
                );
            } else {
                // Notify user of pending refund
                app(NotificationService::class)->send(
                    userId: $userId,
                    title: 'Refund Requested',
                    message: "Your refund request for ₹{$amount} is being processed. You will be notified once approved.",
                    type: 'refund',
                    relatedId: $refund->id,
                    relatedType: 'App\Models\Refund'
                );
            }

            DB::commit();
            return $refund;

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Auto-refund failed: ' . $e->getMessage(), [
                'refundable_type' => $refundableType,
                'refundable_id' => $refundableId,
                'user_id' => $userId,
                'amount' => $amount,
            ]);
            throw $e;
        }
    }

    /**
     * Calculate refund amount based on cancellation policy
     */
    public function calculateRefundAmount(
        float $originalAmount,
        \Carbon\Carbon $scheduledDate = null,
        array $policy = []
    ): array {
        // Default policy: 100% refund if cancelled 24+ hours before, 50% if 12-24 hours, 0% if less than 12 hours
        $defaultPolicy = [
            'full_refund_hours' => 24,
            'partial_refund_hours' => 12,
            'partial_refund_percentage' => 50,
        ];

        $policy = array_merge($defaultPolicy, $policy);

        if (!$scheduledDate) {
            return [
                'refund_amount' => $originalAmount,
                'refund_percentage' => 100,
                'reason' => 'No scheduled date',
            ];
        }

        $hoursUntilScheduled = now()->diffInHours($scheduledDate, false);

        if ($hoursUntilScheduled >= $policy['full_refund_hours']) {
            return [
                'refund_amount' => $originalAmount,
                'refund_percentage' => 100,
                'reason' => "Cancelled {$hoursUntilScheduled} hours before scheduled time",
            ];
        } elseif ($hoursUntilScheduled >= $policy['partial_refund_hours']) {
            $refundAmount = $originalAmount * ($policy['partial_refund_percentage'] / 100);
            return [
                'refund_amount' => $refundAmount,
                'refund_percentage' => $policy['partial_refund_percentage'],
                'reason' => "Cancelled {$hoursUntilScheduled} hours before scheduled time",
            ];
        } else {
            return [
                'refund_amount' => 0,
                'refund_percentage' => 0,
                'reason' => "Cancelled less than {$policy['partial_refund_hours']} hours before scheduled time",
            ];
        }
    }

    /**
     * Handle booking cancellation with auto-refund
     */
    public function cancelBookingWithRefund(
        \App\Models\Booking $booking,
        string $cancelReason = 'User requested cancellation',
        bool $autoApprove = true
    ): array {
        if ($booking->status === 'cancelled') {
            return [
                'success' => false,
                'message' => 'Booking is already cancelled',
            ];
        }

        // Calculate refund amount
        $refundCalculation = $this->calculateRefundAmount(
            $booking->rate,
            $booking->scheduled_at
        );

        // Update booking status
        $booking->update([
            'status' => 'cancelled',
            'notes' => ($booking->notes ? $booking->notes . "\n" : '') . "Cancelled: {$cancelReason}",
        ]);

        // Release slot if exists
        if ($booking->slot_id) {
            $booking->slot?->update(['is_booked' => false]);
        }

        // Process refund if applicable
        $refund = null;
        if ($refundCalculation['refund_amount'] > 0) {
            $refund = $this->processAutoRefund(
                refundableType: 'App\Models\Booking',
                refundableId: $booking->id,
                userId: $booking->user_id,
                amount: $refundCalculation['refund_amount'],
                reason: $cancelReason . ' - ' . $refundCalculation['reason'],
                autoApprove: $autoApprove
            );
        }

        // Send cancellation notification
        app(NotificationService::class)->send(
            userId: $booking->user_id,
            title: 'Booking Cancelled',
            message: "Your booking has been cancelled. " . 
                     ($refundCalculation['refund_amount'] > 0 
                         ? "Refund of ₹{$refundCalculation['refund_amount']} ({$refundCalculation['refund_percentage']}%) will be processed." 
                         : "No refund applicable due to cancellation policy."),
            type: 'booking',
            relatedId: $booking->id,
            relatedType: 'App\Models\Booking'
        );

        return [
            'success' => true,
            'message' => 'Booking cancelled successfully',
            'refund' => $refund,
            'refund_amount' => $refundCalculation['refund_amount'],
            'refund_percentage' => $refundCalculation['refund_percentage'],
        ];
    }

    /**
     * Handle order cancellation with auto-refund
     */
    public function cancelOrderWithRefund(
        \App\Models\Order $order,
        string $cancelReason = 'User requested cancellation',
        bool $autoApprove = true,
        float $refundPercentage = 100
    ): array {
        if ($order->order_status === 'cancelled') {
            return [
                'success' => false,
                'message' => 'Order is already cancelled',
            ];
        }

        // Update order status
        $order->update([
            'order_status' => 'cancelled',
        ]);

        // Calculate refund amount
        $refundAmount = $order->total_amount * ($refundPercentage / 100);

        // Process refund if applicable and payment was completed
        $refund = null;
        if ($refundAmount > 0 && $order->payment_status === 'completed') {
            $refund = $this->processAutoRefund(
                refundableType: 'App\Models\Order',
                refundableId: $order->id,
                userId: $order->user_id,
                amount: $refundAmount,
                reason: $cancelReason,
                autoApprove: $autoApprove
            );
        }

        // Send cancellation notification
        app(NotificationService::class)->send(
            userId: $order->user_id,
            title: 'Order Cancelled',
            message: "Your order #{$order->order_number} has been cancelled. " .
                     ($refundAmount > 0 
                         ? "Refund of ₹{$refundAmount} will be processed." 
                         : ""),
            type: 'order',
            relatedId: $order->id,
            relatedType: 'App\Models\Order'
        );

        return [
            'success' => true,
            'message' => 'Order cancelled successfully',
            'refund' => $refund,
            'refund_amount' => $refundAmount,
        ];
    }
}
