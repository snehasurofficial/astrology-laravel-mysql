<?php

namespace App\Livewire\OrderManagement;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\DB;
use App\Traits\WithSweetAlert;

class OrderView extends Component
{
    use WithSweetAlert;

    public Order $order;

    // Status update inputs
    public $newStatus = '';
    public $remark;

    // Shipment
    public $courier_name;
    public $tracking_number;

    // Refund
    public $refund_amount;
    public $refund_method;

    // Cancel
    public $cancel_reason;

    public function mount(Order $order)
    {
        $this->order = $order;
        $this->newStatus = $order->order_status;
    }

    /* -------------------------
     | Update Order Status
     |-------------------------*/
    public function updatedNewStatus($value)
    {
        // Reset all conditional fields first
        $this->reset([
            'courier_name',
            'tracking_number',
            'cancel_reason',
            'refund_amount',
            'refund_method',
        ]);

        if ($value === 'shipped') {
            // You can set defaults if needed
        }

        if ($value === 'refunded') {
            $this->refund_amount = $this->order->total_amount;
        }
    }

    public function onStatusChange($value)
{
    $this->newStatus = $value;

    $this->updatedNewStatus($value);
}

    public function updateStatus()
    {

        if ($this->newStatus === $this->order->order_status) {
            return $this->toast('Info', 'No status change detected', 'info');
        }

        DB::transaction(function () {

            // Save history
            OrderStatusHistory::create([
                'order_id'      => $this->order->id,
                'old_status'    => $this->order->order_status,
                'new_status'    => $this->newStatus,
                'changed_by'    => auth()->id(),
                'changed_role'  => 'admin',
                'remark'        => $this->remark,

                // Shipment
                'courier_name'  => $this->newStatus === 'shipped' ? $this->courier_name : null,
                'tracking_number'=> $this->newStatus === 'shipped' ? $this->tracking_number : null,
                'shipped_at'    => $this->newStatus === 'shipped' ? now() : null,

                // Refund
                'refund_amount' => $this->newStatus === 'refunded' ? $this->refund_amount : null,
                'refund_method' => $this->newStatus === 'refunded' ? $this->refund_method : null,
                'refund_status' => $this->newStatus === 'refunded' ? 'completed' : null,

                // Cancel
                'cancel_reason' => $this->newStatus === 'cancelled' ? $this->cancel_reason : null,
            ]);

            // Update order
            $this->order->update([
                'order_status' => $this->newStatus,
            ]);
        });



        if ($this->newStatus === 'shipped') {
            ///Courior

        }




        $this->order->refresh();
        $this->resetInputs();

        $this->toast('Success', 'Order status updated successfully', 'success');
    }

    protected function resetInputs()
    {
        $this->remark = null;
        $this->courier_name = null;
        $this->tracking_number = null;
        $this->refund_amount = null;
        $this->refund_method = null;
        $this->cancel_reason = null;
    }

    public function render()
    {
        return view('livewire.order-management.order-view', [
            'history' => OrderStatusHistory::where('order_id', $this->order->id)
                ->latest()
                ->get(),
        ]);
    }
}
