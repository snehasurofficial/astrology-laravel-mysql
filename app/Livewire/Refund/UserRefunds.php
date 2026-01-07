<?php

namespace App\Livewire\Refund;

use App\Services\RefundService;
use Livewire\Component;
use Livewire\WithPagination;

class UserRefunds extends Component
{
    use WithPagination;

    public $filterStatus = 'all';

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function cancelRefund($refundId)
    {
        try {
            $refundService = new RefundService();
            $refund = \App\Models\Refund::findOrFail($refundId);
            
            // Check ownership
            if ($refund->user_id !== auth()->id()) {
                throw new \Exception('Unauthorized action');
            }

            $refundService->cancelRefund($refund);
            
            session()->flash('success', 'Refund request cancelled successfully');
        } catch (\Exception $e) {
            $this->js("Swal.fire({icon: 'error', title: 'Error', text: '{$e->getMessage()}'})");
        }
    }

    public function render()
    {
        $query = \App\Models\Refund::where('user_id', auth()->id())
            ->with(['refundable'])
            ->orderBy('requested_at', 'desc');

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        $refunds = $query->paginate(15);

        return view('livewire.refund.user-refunds', [
            'refunds' => $refunds,
        ]);
    }
}
