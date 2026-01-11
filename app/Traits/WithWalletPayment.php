<?php

namespace App\Traits;

use App\Models\User;
use App\Services\WalletService;
use App\Services\NotificationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait WithWalletPayment
{
    public $useWallet = false;
    public $walletBalance = 0;
    public $walletPaymentAmount = 0;
    public $remainingAmount = 0;

    /**
     * Initialize wallet payment state
     */
    public function initializeWalletPayment(?int $userId = null): void
    {
        $user = $this->resolveWalletUser($userId);
        if (!$user) {
            $this->walletBalance = 0;
            return;
        }

        $this->walletBalance = app(WalletService::class)->getBalance($user);
    }

    /**
     * Calculate wallet payment split
     */
    public function calculateWalletPayment(float $totalAmount): array
    {
        if (!$this->useWallet || $this->walletBalance <= 0) {
            return [
                'wallet_amount' => 0,
                'remaining_amount' => $totalAmount,
                'fully_paid' => false,
            ];
        }

        $walletAmount = min($this->walletBalance, $totalAmount);
        $remainingAmount = max(0, $totalAmount - $walletAmount);

        return [
            'wallet_amount' => $walletAmount,
            'remaining_amount' => $remainingAmount,
            'fully_paid' => $remainingAmount == 0,
        ];
    }

    /**
     * Process wallet payment
     */
    public function processWalletPayment(
        int $userId,
        float $amount,
        string $type,
        string $description,
        ?int $relatedId = null,
        ?string $relatedType = null
    ): bool {
        if ($amount <= 0) {
            return true; // No wallet payment needed
        }

        try {
            DB::beginTransaction();

            $walletService = app(WalletService::class);

            $user = $this->resolveWalletUser($userId);
            if (!$user) {
                throw new \Exception('User not found');
            }

            $reference = $this->resolveReferenceModel($relatedId, $relatedType);
            
            // Deduct from wallet
            $transaction = $walletService->deduct(
                user: $user,
                amount: $amount,
                type: $type,
                description: $description,
                reference: $reference
            );

            // Send notification
            app(NotificationService::class)->send(
                userId: $userId,
                title: 'Wallet Payment Successful',
                message: "₹{$amount} deducted from your wallet for {$description}",
                type: 'wallet',
                relatedId: $transaction->id,
                relatedType: 'App\Models\WalletTransaction'
            );

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get payment method with wallet support
     */
    public function getPaymentMethodWithWallet(string $primaryMethod, bool $fullyPaid): string
    {
        if ($fullyPaid && $this->useWallet) {
            return 'wallet';
        }

        if ($this->useWallet) {
            return "wallet+{$primaryMethod}";
        }

        return $primaryMethod;
    }

    /**
     * Validate sufficient balance for wallet payment
     */
    public function validateWalletBalance(float $requiredAmount): void
    {
        if (!$this->useWallet) {
            return;
        }

        $user = $this->resolveWalletUser();
        $currentBalance = $user
            ? app(WalletService::class)->getBalance($user)
            : 0;

        if ($currentBalance < $requiredAmount) {
            $this->addError('useWallet', "Insufficient wallet balance. Current balance: ₹{$currentBalance}");
            throw new \Exception('Insufficient wallet balance');
        }
    }

    /**
     * Refund to wallet if payment was made with wallet
     */
    public function refundWalletPayment(
        int $userId,
        float $amount,
        string $reason,
        ?int $relatedId = null,
        ?string $relatedType = null
    ): void {
        if ($amount <= 0) {
            return;
        }

        $walletService = app(WalletService::class);

        $user = $this->resolveWalletUser($userId);
        if (!$user) {
            throw new \Exception('User not found');
        }

        $reference = $this->resolveReferenceModel($relatedId, $relatedType);
        
        $transaction = $walletService->refund(
            user: $user,
            amount: $amount,
            description: "Refund: {$reason}",
            reference: $reference
        );

        app(NotificationService::class)->send(
            userId: $userId,
            title: 'Refund Credited to Wallet',
            message: "₹{$amount} has been refunded to your wallet. Reason: {$reason}",
            type: 'wallet',
            relatedId: $transaction->id,
            relatedType: 'App\Models\WalletTransaction'
        );
    }

    protected function resolveWalletUser(?int $userId = null): ?User
    {
        if ($userId !== null) {
            return User::query()->find($userId);
        }

        return auth()->user();
    }

    protected function resolveReferenceModel(?int $relatedId = null, ?string $relatedType = null): ?Model
    {
        if (!$relatedId || !$relatedType) {
            return null;
        }

        if (!class_exists($relatedType) || !is_subclass_of($relatedType, Model::class)) {
            return null;
        }

        return $relatedType::query()->find($relatedId);
    }
}
