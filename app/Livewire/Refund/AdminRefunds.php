<?php

namespace App\Livewire\Refund;

use App\Models\Refund;
use App\Services\RefundService;
use Livewire\Component;
use Livewire\WithPagination;

class AdminRefunds extends Component
{
    use WithPagination;

    public $filterStatus = 'pending';
    public $searchTerm = '';
    public $selectedRefund;
    public $adminNotes = '';
    public $rejectReason = '';
    public $showApproveModal = false;
    public $showRejectModal = false;
    public $showCompleteModal = false;

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    public function updatingSearchTerm()
    {
        $this->resetPage();
    }

    public function viewDetails($refundId)
    {
        $this->selectedRefund = Refund::with(['user', 'refundable', 'processedBy'])->findOrFail($refundId);
    }

    public function openApproveModal($refundId)
    {
        $this->selectedRefund = Refund::findOrFail($refundId);
        $this->adminNotes = '';
        $this->showApproveModal = true;
    }

    public function approveRefund()
    {
        $this->validate([
            'adminNotes' => 'nullable|string|max:1000',
        ]);

        try {
            $refundService = new RefundService();
            $refundService->approveRefund($this->selectedRefund, auth()->user(), $this->adminNotes);
            
            $this->showApproveModal = false;
            $this->selectedRefund = null;
            session()->flash('success', 'Refund approved successfully');
        } catch (\Exception $e) {
            $this->js("Swal.fire({icon: 'error', title: 'Error', text: '{$e->getMessage()}'})");
        }
    }

    public function openRejectModal($refundId)
    {
        $this->selectedRefund = Refund::findOrFail($refundId);
        $this->rejectReason = '';
        $this->showRejectModal = true;
    }

    public function rejectRefund()
    {
        $this->validate([
            'rejectReason' => 'required|string|max:1000',
        ]);

        try {
            $refundService = new RefundService();
            $refundService->rejectRefund($this->selectedRefund, auth()->user(), $this->rejectReason);
            
            $this->showRejectModal = false;
            $this->selectedRefund = null;
            session()->flash('success', 'Refund rejected');
        } catch (\Exception $e) {
            $this->js("Swal.fire({icon: 'error', title: 'Error', text: '{$e->getMessage()}'})");
        }
    }

    public function openCompleteModal($refundId)
    {
        $this->selectedRefund = Refund::findOrFail($refundId);
        $this->showCompleteModal = true;
    }

    public function completeRefund()
    {
        try {
            $refundService = new RefundService();
            $refundService->completeRefund($this->selectedRefund, auth()->user());
            
            $this->showCompleteModal = false;
            $this->selectedRefund = null;
            session()->flash('success', 'Refund completed successfully');
        } catch (\Exception $e) {
            $this->js("Swal.fire({icon: 'error', title: 'Error', text: '{$e->getMessage()}'})");
        }
    }

    public function render()
    {
        $query = Refund::with(['user', 'refundable'])
            ->orderBy('requested_at', 'desc');

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->searchTerm) {
            $query->where(function ($q) {
                $q->where('refund_number', 'like', '%' . $this->searchTerm . '%')
                  ->orWhereHas('user', function ($uq) {
                      $uq->where('first_name', 'like', '%' . $this->searchTerm . '%')
                        ->orWhere('last_name', 'like', '%' . $this->searchTerm . '%')
                        ->orWhere('email', 'like', '%' . $this->searchTerm . '%');
                  });
            });
        }

        $refunds = $query->paginate(20);

        $refundService = new RefundService();
        $statistics = $refundService->getStatistics();

        return view('livewire.refund.admin-refunds', [
            'refunds' => $refunds,
            'statistics' => $statistics,
        ]);
    }
}
