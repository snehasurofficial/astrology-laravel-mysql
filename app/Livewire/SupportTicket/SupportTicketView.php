<?php

namespace App\Livewire\SupportTicket;

use Livewire\Component;
use App\Models\SupportTicket;
use App\Models\User;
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

    protected function rules(): array
    {
        return [
            'newStatus' => 'required|in:open,under_review,approved,rejected,closed',
            'assigned_to' => 'nullable|exists:users,id',
            'remark' => 'nullable|string|max:1000',
        ];
    }

    /* -------------------------
     | Mount
     |-------------------------*/
    public function mount(SupportTicket $ticket)
    {
        $this->ticket = $ticket->load(['order.items.product', 'user', 'assignedAdmin']);
        $this->newStatus = $ticket->status;
        $this->assigned_to = $ticket->assigned_to;
        $this->remark = '';
    }

    /* -------------------------
     | Update Ticket Status
     |-------------------------*/
    public function updateStatus()
    {
        $validated = $this->validate();

        $statusChanged = $validated['newStatus'] !== $this->ticket->status;
        $assignmentChanged = (int) ($validated['assigned_to'] ?? 0) !== (int) ($this->ticket->assigned_to ?? 0);
        $hasRemark = filled($validated['remark'] ?? null);

        if (! $statusChanged && ! $assignmentChanged && ! $hasRemark) {
            return $this->toast('Info', 'No status change detected', 'info');
        }

        DB::transaction(function () {
            $customProperties = $this->ticket->custom_properties ?? [];
            $activityLog = $customProperties['admin_updates'] ?? [];

            $activityLog[] = [
                'status' => $this->newStatus,
                'remark' => $this->remark,
                'assigned_to' => $this->assigned_to,
                'updated_by' => auth()->id(),
                'updated_at' => now()->toDateTimeString(),
            ];

            $customProperties['admin_updates'] = $activityLog;

            $this->ticket->update([
                'status'       => $this->newStatus,
                'assigned_to'  => $this->assigned_to,
                'approved_at'  => $this->newStatus === 'approved' ? now() : null,
                'closed_at'    => $this->newStatus === 'closed' ? now() : null,
                'custom_properties' => $customProperties,
            ]);
        });

        $this->ticket->refresh()->load(['order.items.product', 'user', 'assignedAdmin']);
        $this->remark = '';

        $this->toast('Success', 'Ticket updated successfully', 'success');
    }

    /* -------------------------
     | Render
     |-------------------------*/
    public function render()
    {
        $history = collect();
        $admins = User::query()
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['Admin', 'admin', 'Super Admin']);
            })
            ->orderBy('first_name')
            ->get();

        $selectedItems = collect();
        $attachments = $this->ticket->getMedia('support_ticket_image');
        $adminUpdates = collect($this->ticket->custom_properties['admin_updates'] ?? []);

        if ($this->ticket->order) {
            $history = OrderStatusHistory::where('order_id', $this->ticket->order->id)
                ->latest()
                ->get();

            $selectedItems = $this->ticket->orderItems()->with('product')->get();
        }

        return view('livewire.support-tickets.view', [
            'ticket'  => $this->ticket,
            'order'   => $this->ticket->order,
            'history' => $history,
            'admins' => $admins,
            'selectedItems' => $selectedItems,
            'attachments' => $attachments,
            'adminUpdates' => $adminUpdates,
        ]);
    }
}
