<?php

namespace App\Livewire\AstrologerAbuseReports;

use App\Models\AstrologerAbuseReport;
use App\Traits\WithSweetAlert;
use Livewire\Component;

class View extends Component
{
    use WithSweetAlert;

    public AstrologerAbuseReport $report;

    public string $newStatus = 'submitted';
    public ?string $adminNotes = null;

    protected function rules(): array
    {
        return [
            'newStatus' => 'required|in:' . implode(',', AstrologerAbuseReport::statusOptions()),
            'adminNotes' => 'nullable|string|max:2000',
        ];
    }

    public function mount(AstrologerAbuseReport $report)
    {
        $this->report = $report->load(['appointment.astrologer', 'astrologer.user', 'customer', 'resolver']);
        $this->newStatus = (string) $report->status;
        $this->adminNotes = $report->admin_notes;
    }

    public function updateStatus()
    {
        $validated = $this->validate();

        $statusChanged = $validated['newStatus'] !== $this->report->status;
        $notesChanged = ($validated['adminNotes'] ?? null) !== $this->report->admin_notes;

        if (! $statusChanged && ! $notesChanged) {
            return $this->toast('Info', 'No status change detected', 'info');
        }

        $isResolvedState = in_array($validated['newStatus'], ['resolved', 'dismissed'], true);

        $this->report->update([
            'status' => $validated['newStatus'],
            'admin_notes' => $validated['adminNotes'] ?? null,
            'resolved_by' => $isResolvedState ? auth()->id() : null,
            'resolved_at' => $isResolvedState ? ($this->report->resolved_at ?? now()) : null,
        ]);

        $this->report->refresh()->load(['appointment.astrologer', 'astrologer.user', 'customer', 'resolver']);
        $this->adminNotes = $this->report->admin_notes;

        $this->toast('Success', 'Abuse report status updated successfully', 'success');
    }

    public function render()
    {
        return view('livewire.astrologer-abuse-reports.view', [
            'report' => $this->report,
            'appointment' => $this->report->appointment,
            'astrologer' => $this->report->astrologer,
            'customer' => $this->report->customer,
            'resolver' => $this->report->resolver,
            'statusOptions' => AstrologerAbuseReport::statusOptions(),
        ]);
    }
}
