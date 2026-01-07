<?php

namespace App\Services;

use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class WalletService
{
    /**
     * Get user wallet balance
     */
    public function getBalance(User $user): float
    {
        return (float) $user->wallet_balance;
    }

    /**
     * Add credit to wallet
     */
    public function addCredit(
        User $user,
        float $amount,
        string $type,
        string $description,
        ?Model $reference = null,
        ?string $paymentMethod = null,
        ?string $paymentReference = null,
        string $status = WalletTransaction::STATUS_COMPLETED
    ): WalletTransaction {
        return DB::transaction(function () use (
            $user,
            $amount,
            $type,
            $description,
            $reference,
            $paymentMethod,
            $paymentReference,
            $status
        ) {
            $balanceBefore = $this->getBalance($user);
            
            // Only update balance if transaction is completed
            $balanceAfter = $balanceBefore;
            if ($status === WalletTransaction::STATUS_COMPLETED) {
                $balanceAfter = $balanceBefore + $amount;
                $user->update(['wallet_balance' => $balanceAfter]);
            }

            return WalletTransaction::create([
                'user_id' => $user->id,
                'transaction_type' => WalletTransaction::TRANSACTION_CREDIT,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_type' => $reference ? get_class($reference) : null,
                'reference_id' => $reference?->id,
                'payment_method' => $paymentMethod,
                'payment_reference' => $paymentReference,
                'status' => $status,
                'description' => $description,
            ]);
        });
    }

    /**
     * Deduct amount from wallet
     */
    public function deduct(
        User $user,
        float $amount,
        string $type,
        string $description,
        ?Model $reference = null
    ): WalletTransaction {
        // Check if user has sufficient balance
        if ($this->getBalance($user) < $amount) {
            throw new \Exception('Insufficient wallet balance');
        }

        return DB::transaction(function () use ($user, $amount, $type, $description, $reference) {
            $balanceBefore = $this->getBalance($user);
            $balanceAfter = $balanceBefore - $amount;

            $user->update(['wallet_balance' => $balanceAfter]);

            return WalletTransaction::create([
                'user_id' => $user->id,
                'transaction_type' => WalletTransaction::TRANSACTION_DEBIT,
                'type' => $type,
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_type' => $reference ? get_class($reference) : null,
                'reference_id' => $reference?->id,
                'status' => WalletTransaction::STATUS_COMPLETED,
                'description' => $description,
            ]);
        });
    }

    /**
     * Recharge wallet
     */
    public function recharge(
        User $user,
        float $amount,
        string $paymentMethod,
        string $paymentReference,
        string $status = WalletTransaction::STATUS_COMPLETED
    ): WalletTransaction {
        return $this->addCredit(
            user: $user,
            amount: $amount,
            type: WalletTransaction::TYPE_RECHARGE,
            description: 'Wallet recharge via ' . $paymentMethod,
            paymentMethod: $paymentMethod,
            paymentReference: $paymentReference,
            status: $status
        );
    }

    /**
     * Process booking payment from wallet
     */
    public function payForBooking(User $user, $booking, float $amount): WalletTransaction
    {
        return $this->deduct(
            user: $user,
            amount: $amount,
            type: WalletTransaction::TYPE_BOOKING_PAYMENT,
            description: 'Payment for booking #' . $booking->id,
            reference: $booking
        );
    }

    /**
     * Process order payment from wallet
     */
    public function payForOrder(User $user, $order, float $amount): WalletTransaction
    {
        return $this->deduct(
            user: $user,
            amount: $amount,
            type: WalletTransaction::TYPE_ORDER_PAYMENT,
            description: 'Payment for order #' . ($order->order_number ?? $order->id),
            reference: $order
        );
    }

    /**
     * Process course payment from wallet
     */
    public function payForCourse(User $user, $course, float $amount): WalletTransaction
    {
        return $this->deduct(
            user: $user,
            amount: $amount,
            type: WalletTransaction::TYPE_COURSE_PAYMENT,
            description: 'Payment for course: ' . $course->title,
            reference: $course
        );
    }

    /**
     * Process refund to wallet
     */
    public function refund(
        User $user,
        float $amount,
        string $description,
        ?Model $reference = null
    ): WalletTransaction {
        return $this->addCredit(
            user: $user,
            amount: $amount,
            type: WalletTransaction::TYPE_REFUND,
            description: $description,
            reference: $reference
        );
    }

    /**
     * Add bonus to wallet
     */
    public function addBonus(User $user, float $amount, string $description): WalletTransaction
    {
        return $this->addCredit(
            user: $user,
            amount: $amount,
            type: WalletTransaction::TYPE_BONUS,
            description: $description
        );
    }

    /**
     * Admin adjustment (can be credit or debit)
     */
    public function adminAdjustment(
        User $user,
        float $amount,
        string $description,
        string $adminNotes,
        bool $isCredit = true
    ): WalletTransaction {
        $transaction = $isCredit
            ? $this->addCredit(
                user: $user,
                amount: $amount,
                type: WalletTransaction::TYPE_ADMIN_ADJUSTMENT,
                description: $description
            )
            : $this->deduct(
                user: $user,
                amount: $amount,
                type: WalletTransaction::TYPE_ADMIN_ADJUSTMENT,
                description: $description
            );

        $transaction->update(['admin_notes' => $adminNotes]);

        return $transaction;
    }

    /**
     * Get transaction history
     */
    public function getTransactions(User $user, int $limit = 20)
    {
        return WalletTransaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get transaction statistics
     */
    public function getStatistics(User $user): array
    {
        $transactions = WalletTransaction::where('user_id', $user->id)
            ->completed()
            ->get();

        return [
            'total_credits' => $transactions->where('transaction_type', WalletTransaction::TRANSACTION_CREDIT)->sum('amount'),
            'total_debits' => $transactions->where('transaction_type', WalletTransaction::TRANSACTION_DEBIT)->sum('amount'),
            'total_recharges' => $transactions->where('type', WalletTransaction::TYPE_RECHARGE)->sum('amount'),
            'total_spent' => $transactions->whereIn('type', [
                WalletTransaction::TYPE_BOOKING_PAYMENT,
                WalletTransaction::TYPE_ORDER_PAYMENT,
                WalletTransaction::TYPE_COURSE_PAYMENT,
            ])->sum('amount'),
            'total_refunds' => $transactions->where('type', WalletTransaction::TYPE_REFUND)->sum('amount'),
            'transaction_count' => $transactions->count(),
        ];
    }

    /**
     * Check if user has sufficient balance
     */
    public function hasSufficientBalance(User $user, float $amount): bool
    {
        return $this->getBalance($user) >= $amount;
    }

    /**
     * Update transaction status (for pending transactions)
     */
    public function updateTransactionStatus(
        WalletTransaction $transaction,
        string $status
    ): WalletTransaction {
        return DB::transaction(function () use ($transaction, $status) {
            // If marking pending transaction as completed, update wallet balance
            if (
                $transaction->status === WalletTransaction::STATUS_PENDING &&
                $status === WalletTransaction::STATUS_COMPLETED &&
                $transaction->isCredit()
            ) {
                $user = $transaction->user;
                $newBalance = $user->wallet_balance + $transaction->amount;
                $user->update(['wallet_balance' => $newBalance]);
                $transaction->update([
                    'status' => $status,
                    'balance_after' => $newBalance,
                ]);
            } else {
                $transaction->update(['status' => $status]);
            }

            return $transaction->fresh();
        });
    }
}
