<?php

namespace App\Livewire\SupportTicket;

use Livewire\Component;
use App\Models\SupportTicket;
use App\Models\OrderStatusHistory;
use Illuminate\Support\Facades\DB;
use App\Traits\WithSweetAlert;

class SupportTicketView extends Component
{
    use WithSweetAlert;

    public SupportTicket $ticket;

    public $newStatus;
    public $remark;
    public $assigned_to;

    /* -------------------------
     | Mount
     |-------------------------*/
    public function mount(SupportTicket $ticket)
    {
        $this->ticket = $ticket->load(['order', 'user']);
        $this->newStatus = $ticket->status;
        $this->assigned_to = $ticket->assigned_to;
    }

    /* -------------------------
     | Update Ticket Status
     |-------------------------*/
    public function updateStatus()
    {
        if ($this->newStatus === $this->ticket->status) {
            return $this->toast('Info', 'No status change detected', 'info');
        }

        DB::transaction(function () {
            $this->ticket->update([
                'status'       => $this->newStatus,
                'assigned_to'  => $this->assigned_to,
                'approved_at'  => $this->newStatus === 'approved' ? now() : null,
                'closed_at'    => $this->newStatus === 'closed' ? now() : null,
            ]);
        });

        $this->ticket->refresh();

        $this->toast('Success', 'Ticket updated successfully', 'success');
    }

    /* -------------------------
     | Render
     |-------------------------*/
    public function render()
    {
        $history = collect();

        if ($this->ticket->order) {
            $history = OrderStatusHistory::where('order_id', $this->ticket->order->id)
                ->latest()
                ->get();
        }

        return view('livewire.support-tickets.view', [
            'ticket'  => $this->ticket,
            'order'   => $this->ticket->order,
            'history' => $history,
        ]);
    }
}