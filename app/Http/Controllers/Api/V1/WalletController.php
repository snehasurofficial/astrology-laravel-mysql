<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    /**
     * Get wallet balance
     */
    public function balance(Request $request)
    {
        $wallet = Wallet::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['balance' => 0]
        );

        return response()->json([
            'success' => true,
            'data' => [
                'balance' => $wallet->balance,
                'currency' => 'INR'
            ]
        ]);
    }

    /**
     * Get wallet transactions
     */
    public function transactions(Request $request)
    {
        $transactions = WalletTransaction::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }

    /**
     * Add money to wallet
     */
    public function addMoney(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|in:card,upi,netbanking',
        ]);

        $wallet = Wallet::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['balance' => 0]
        );

        // In production, integrate with payment gateway
        $wallet->increment('balance', $request->amount);

        WalletTransaction::create([
            'user_id' => $request->user()->id,
            'type' => 'credit',
            'amount' => $request->amount,
            'description' => 'Wallet recharge via ' . $request->payment_method,
            'balance_after' => $wallet->fresh()->balance,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Money added successfully',
            'data' => [
                'balance' => $wallet->fresh()->balance
            ]
        ]);
    }

    /**
     * Request withdrawal
     */
    public function withdraw(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'bank_details' => 'required|array',
        ]);

        $wallet = Wallet::where('user_id', $request->user()->id)->first();

        if (!$wallet || $wallet->balance < $request->amount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance'
            ], 422);
        }

        $wallet->decrement('balance', $request->amount);

        WalletTransaction::create([
            'user_id' => $request->user()->id,
            'type' => 'debit',
            'amount' => $request->amount,
            'description' => 'Withdrawal requested',
            'balance_after' => $wallet->fresh()->balance,
            'metadata' => json_encode($request->bank_details),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Withdrawal request submitted',
            'data' => [
                'balance' => $wallet->fresh()->balance
            ]
        ]);
    }
}
