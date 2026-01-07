<?php

namespace App\Livewire\Wallet;

use App\Models\PaymentGateway;
use App\Services\WalletService;
use App\Services\NotificationService;
use Livewire\Component;

class WalletRecharge extends Component
{
    public $amount;
    public $selectedGateway;
    public $gateways;
    public $balance;

    protected $rules = [
        'amount' => 'required|numeric|min:10|max:100000',
        'selectedGateway' => 'required|exists:payment_gateways,id',
    ];

    protected $messages = [
        'amount.required' => 'Please enter recharge amount',
        'amount.min' => 'Minimum recharge amount is ₹10',
        'amount.max' => 'Maximum recharge amount is ₹1,00,000',
        'selectedGateway.required' => 'Please select a payment method',
    ];

    public function mount()
    {
        $walletService = new WalletService();
        $this->balance = $walletService->getBalance(auth()->user());
        $this->gateways = PaymentGateway::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    public function quickAmount($amt)
    {
        $this->amount = $amt;
    }

    public function processRecharge()
    {
        $this->validate();

        try {
            $gateway = PaymentGateway::findOrFail($this->selectedGateway);
            
            // In a real implementation, you would:
            // 1. Redirect to payment gateway
            // 2. Handle payment callback
            // 3. Update wallet on success
            
            // For now, we'll simulate a successful recharge
            $walletService = new WalletService();
            $transaction = $walletService->recharge(
                user: auth()->user(),
                amount: $this->amount,
                paymentMethod: $gateway->gateway_name,
                paymentReference: 'TXN' . time() . rand(1000, 9999),
                status: 'completed'
            );

            // Send notification
            $notificationService = new NotificationService();
            $notificationService->notifyPayment(
                auth()->user(),
                'success',
                $this->amount,
                $transaction->payment_reference
            );

            session()->flash('success', 'Wallet recharged successfully! ₹' . number_format($this->amount, 2) . ' added to your wallet.');
            
            return redirect()->route('wallet.dashboard');
        } catch (\Exception $e) {
            $this->js("Swal.fire({icon: 'error', title: 'Recharge Failed', text: '{$e->getMessage()}'})");
        }
    }

    public function render()
    {
        return view('livewire.wallet.wallet-recharge');
    }
}
