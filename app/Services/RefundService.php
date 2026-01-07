<?php

namespace App\Services;

use App\Models\Refund;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class RefundService
{
    protected WalletService $walletService;
    protected NotificationService $notificationService;

    public function __construct()
    {
        $this->walletService = new WalletService();
        $this->notificationService = new NotificationService();
    }

    /**
     * Create a refund request
     */
    public function createRefund(
        User $user,
        Model $refundable,
        float $amount,
        string $reason,
        ?string $userNotes = null,
        string $refundMethod = Refund::METHOD_WALLET
    ): Refund {
        return DB::transaction(function () use ($user, $refundable, $amount, $reason, $userNotes, $refundMethod) {
            $refund = Refund::create([
                'refund_number' => Refund::generateRefundNumber(),
                'user_id' => $user->id,
                'refundable_type' => get_class($refundable),
                'refundable_id' => $refundable->id,
                'refund_amount' => $amount,
                'original_amount' => $this->getOriginalAmount($refundable),
                'refund_method' => $refundMethod,
                'status' => Refund::STATUS_PENDING,
                'reason' => $reason,
                'user_notes' => $userNotes,
                'requested_at' => now(),
            ]);

            // Notify user
            $this->notificationService->notifyRefund($user, $refund, 'pending');

            return $refund;
        });
    }

    /**
     * Approve refund
     */
    public function approveRefund(Refund $refund, User $admin, ?string $adminNotes = null): Refund
    {
        return DB::transaction(function () use ($refund, $admin, $adminNotes) {
            $refund->update([
                'status' => Refund::STATUS_APPROVED,
                'processed_by' => $admin->id,
                'processed_at' => now(),
                'admin_notes' => $adminNotes,
            ]);

            // Notify user
            $this->notificationService->notifyRefund($refund->user, $refund, 'approved');

            return $refund->fresh();
        });
    }

    /**
     * Complete refund (process the actual refund)
     */
    public function completeRefund(Refund $refund, User $admin): Refund
    {
        if (!$refund->isApproved() && !$refund->isPending()) {
            throw new \Exception('Only approved or pending refunds can be completed');
        }

        return DB::transaction(function () use ($refund, $admin) {
            // Process refund based on method
            if ($refund->refund_method === Refund::METHOD_WALLET) {
                // Refund to wallet
                $transaction = $this->walletService->refund(
                    user: $refund->user,
                    amount: $refund->refund_amount,
                    description: "Refund for {$refund->refund_number}",
                    reference: $refund
                );

                $refund->update([
                    'transaction_reference' => $transaction->id,
                ]);
            }

            // Update refund status
            $refund->update([
                'status' => Refund::STATUS_COMPLETED,
                'processed_by' => $admin->id,
                'processed_at' => $refund->processed_at ?? now(),
                'completed_at' => now(),
            ]);

            // Notify user
            $this->notificationService->notifyRefund($refund->user, $refund, 'completed');

            return $refund->fresh();
        });
    }

    /**
     * Reject refund
     */
    public function rejectRefund(Refund $refund, User $admin, string $reason): Refund
    {
        return DB::transaction(function () use ($refund, $admin, $reason) {
            $refund->update([
                'status' => Refund::STATUS_REJECTED,
                'processed_by' => $admin->id,
                'processed_at' => now(),
                'admin_notes' => $reason,
            ]);

            // Notify user
            $this->notificationService->notifyRefund($refund->user, $refund, 'rejected');

            return $refund->fresh();
        });
    }

    /**
     * Cancel refund (by user)
     */
    public function cancelRefund(Refund $refund): Refund
    {
        if (!$refund->isPending()) {
            throw new \Exception('Only pending refunds can be cancelled');
        }

        $refund->update([
            'status' => Refund::STATUS_CANCELLED,
        ]);

        return $refund->fresh();
    }

    /**
     * Get refunds for user
     */
    public function getUserRefunds(User $user, int $limit = 20)
    {
        return Refund::where('user_id', $user->id)
            ->orderBy('requested_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get pending refunds (for admin)
     */
    public function getPendingRefunds(int $limit = 50)
    {
        return Refund::pending()
            ->with(['user', 'refundable'])
            ->orderBy('requested_at', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get refund statistics
     */
    public function getStatistics(): array
    {
        return [
            'total_pending' => Refund::pending()->count(),
            'total_approved' => Refund::approved()->count(),
            'total_completed' => Refund::completed()->count(),
            'total_rejected' => Refund::rejected()->count(),
            'pending_amount' => Refund::pending()->sum('refund_amount'),
            'completed_amount' => Refund::completed()->sum('refund_amount'),
            'avg_processing_days' => Refund::whereNotNull('processed_at')
                ->get()
                ->avg(fn($r) => $r->requested_at->diffInDays($r->processed_at)),
        ];
    }

    /**
     * Check if refund can be requested for entity
     */
    public function canRequestRefund(Model $refundable): bool
    {
        // Check if there's already a pending or approved refund
        $existingRefund = Refund::where('refundable_type', get_class($refundable))
            ->where('refundable_id', $refundable->id)
            ->whereIn('status', [Refund::STATUS_PENDING, Refund::STATUS_APPROVED])
            ->exists();

        return !$existingRefund;
    }

    /**
     * Get original amount from refundable entity
     */
    protected function getOriginalAmount(Model $refundable): float
    {
        // Try common amount fields
        if (property_exists($refundable, 'total_amount')) {
            return (float) $refundable->total_amount;
        }
        
        if (property_exists($refundable, 'amount')) {
            return (float) $refundable->amount;
        }
        
        if (property_exists($refundable, 'price')) {
            return (float) $refundable->price;
        }

        return 0.0;
    }
}
