<?php

namespace App\Livewire\OrderManagement;

use App\Models\Order;
use App\Traits\WithAutoRefund;
use Livewire\Component;
use Livewire\Attributes\On;

class CancelOrder extends Component
{
    use WithAutoRefund;

    public $order;
    public $cancelReason = '';
    public $showModal = false;
    public $refundPercentage = 100;

    public function mount(Order $order)
    {
        $this->order = $order;
        
        // Adjust refund percentage based on order status
        if ($order->order_status === 'processing') {
            $this->refundPercentage = 100;
        } elseif ($order->order_status === 'shipped') {
            $this->refundPercentage = 50;
        } else {
            $this->refundPercentage = 100;
        }
    }

    #[On('confirm-cancel-order')]
    public function confirmCancel()
    {
        $this->showModal = true;
    }

    public function cancel()
    {
        $this->validate([
            'cancelReason' => 'required|string|min:10|max:500',
        ]);

        try {
            $result = $this->cancelOrderWithRefund(
                order: $this->order,
                cancelReason: $this->cancelReason,
                autoApprove: true,
                refundPercentage: $this->refundPercentage
            );

            if ($result['success']) {
                session()->flash('success', $result['message'] . 
                    ($result['refund_amount'] > 0 
                        ? " Refund of ₹{$result['refund_amount']} will be credited to your wallet." 
                        : ""));
                
                return redirect()->route('orders.list');
            } else {
                session()->flash('error', $result['message']);
            }

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to cancel order: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.order-management.cancel-order');
    }
}
