<?php

namespace App\Livewire\AstrologerManagement;

use Livewire\Component;
use App\Models\Astrologer;
use App\Models\AstrologerModerationHistory;
use App\Services\NotificationService;
use App\Services\TemplateMailService;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AstrologerProfilePage extends Component
{
    use WithSweetAlert;

    public Astrologer $astrologer;
    public bool $showModerationModal = false;
    public string $moderationAction = '';
    public array $selectedIssueFields = [];
    public string $moderationNote = '';

    public array $issueFieldOptions = [
        'profile_photo' => 'Profile Photo',
        'display_name' => 'Display Name',
        'short_intro' => 'Short Introduction',
        'details_bio' => 'Detailed Bio',
        'experience' => 'Experience',
        'rate' => 'Consultation Rate',
        'languages' => 'Languages',
        'skills' => 'Skills',
        'consultation_mode' => 'Consultation Mode',
        'address' => 'Address',
        'availability' => 'Availability Schedule',
        'education' => 'Education Details',
        'education_documents' => 'Education Documents',
        'aadhar_number' => 'Aadhar Number',
        'aadhar_document' => 'Aadhar Document',
        'pan_number' => 'PAN Number',
        'pan_document' => 'PAN Document',
        'bank_details' => 'Bank Details',
        'signature' => 'Signature',
    ];

    public function mount($identifier)
    {
        $query = Astrologer::with([
            'languages',
            'skills',
            'availabilities',
            'user',
            'state',
            'city',
            'moderationHistories.changedBy',
        ]);

        $this->astrologer = is_numeric($identifier)
            ? $query->whereKey($identifier)->firstOrFail()
            : $query->where('slug', $identifier)->firstOrFail();
    }

    public function openModerationModal(string $action): void
    {
        $this->authorizeModeration();

        if (! $this->canModerateProfile()) {
            return;
        }

        if (!in_array($action, ['approve', 'reject'], true)) {
            return;
        }

        $this->resetModerationState();
        $this->moderationAction = $action;
        $this->showModerationModal = true;
    }

    public function closeModerationModal(): void
    {
        $this->resetModerationState();
    }

    public function submitModeration(
        NotificationService $notificationService,
        TemplateMailService $templateMailService
    ): void
    {
        $this->authorizeModeration();

        if (! $this->canModerateProfile()) {
            return;
        }

        if (!in_array($this->moderationAction, ['approve', 'reject'], true)) {
            return;
        }

        if ($this->moderationAction === 'reject' && empty($this->selectedIssueFields) && trim($this->moderationNote) === '') {
            throw ValidationException::withMessages([
                'selectedIssueFields' => 'Select at least one field to modify or add a note for the astrologer.',
            ]);
        }

        $oldStatus = $this->astrologer->kyc_status;
        $newStatus = $this->moderationAction === 'approve' ? 'approved' : 'rejected';

        DB::transaction(function () use ($oldStatus, $newStatus): void {
            $updateData = [
                'kyc_status' => $newStatus,
            ];

            if ($newStatus === 'approved') {
                $updateData['online_status'] = 'online';
                $updateData['is_active'] = 1;
            }

            $this->astrologer->update($updateData);

            AstrologerModerationHistory::create([
                'astrologer_id' => $this->astrologer->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'action' => $this->moderationAction,
                'changed_by' => Auth::id(),
                'changed_role' => Auth::user()?->getRoleNames()->implode(', '),
                'issue_fields' => $this->selectedIssueFields,
                'moderation_note' => trim($this->moderationNote) !== '' ? trim($this->moderationNote) : null,
            ]);
        });

        $this->astrologer->refresh();
        $emailSent = false;

        if ($this->astrologer->user) {
            $fieldLabels = collect($this->selectedIssueFields)
                ->map(fn (string $field) => $this->issueFieldOptions[$field] ?? $field)
                ->values()
                ->all();

            $moderationNote = trim($this->moderationNote);

            if ($this->moderationAction === 'approve') {
                $notificationService->notifySystem(
                    $this->astrologer->user,
                    'KYC Approved',
                    'Your astrologer profile and submitted documents have been approved.',
                    [
                        'astrologer_id' => $this->astrologer->id,
                        'status' => 'approved',
                    ]
                );

                $emailSent = $this->sendModerationEmail($templateMailService, 'astrologer-kyc-approved', $fieldLabels, $moderationNote);
            } else {
                $message = 'Your astrologer profile requires some changes before approval.';

                if (!empty($fieldLabels)) {
                    $message .= ' Please review and update: ' . implode(', ', $fieldLabels) . '.';
                }

                if ($moderationNote !== '') {
                    $message .= ' Note: ' . $moderationNote;
                }

                $notificationService->notifySystem(
                    $this->astrologer->user,
                    'Profile Update Required',
                    $message,
                    [
                        'astrologer_id' => $this->astrologer->id,
                        'status' => 'rejected',
                        'issue_fields' => $fieldLabels,
                        'note' => $moderationNote,
                    ]
                );

                $emailSent = $this->sendModerationEmail($templateMailService, 'astrologer-kyc-rejected', $fieldLabels, $moderationNote);
            }
        }

        $this->toast(
            $this->moderationAction === 'approve' ? 'Profile approved' : 'Revision request sent',
            $this->moderationAction === 'approve'
                ? ($emailSent
                    ? 'The astrologer has been approved and notified by email.'
                    : 'The astrologer has been approved, but the email could not be sent. Check the mail logs or Brevo configuration.')
                : ($emailSent
                    ? 'The astrologer has been notified about the required changes by email.'
                    : 'The revision request was saved, but the email could not be sent. Check the mail logs or Brevo configuration.'),
            $this->moderationAction === 'approve' ? 'success' : 'warning'
        );

        $this->resetModerationState();
    }

    protected function authorizeModeration(): void
    {
        $user = Auth::user();

        abort_unless($user instanceof \App\Models\User && $user->hasAnyRole(['admin', 'Super Admin']), 403);
    }

    public function canModerateProfile(): bool
    {
        return $this->astrologer->kyc_status === 'pending';
    }

    protected function resetModerationState(): void
    {
        $this->resetValidation();
        $this->showModerationModal = false;
        $this->moderationAction = '';
        $this->selectedIssueFields = [];
        $this->moderationNote = '';
    }

    public function resendModerationEmail(int $historyId, TemplateMailService $templateMailService): void
    {
        $this->authorizeModeration();

        $history = $this->astrologer->moderationHistories()
            ->whereKey($historyId)
            ->first();

        if (! $history) {
            $this->toast('Not found', 'The selected moderation history entry could not be found.', 'error');

            return;
        }

        $templateName = $history->action === 'approve'
            ? 'astrologer-kyc-approved'
            : 'astrologer-kyc-rejected';

        $fieldLabels = collect($history->issue_fields ?? [])
            ->map(fn (string $field) => $this->issueFieldOptions[$field] ?? $field)
            ->values()
            ->all();

        $emailSent = $this->sendModerationEmail(
            $templateMailService,
            $templateName,
            $fieldLabels,
            $history->moderation_note ?? '',
            $history->created_at?->format('d M Y, h:i A')
        );

        $this->toast(
            $emailSent ? 'Email resent' : 'Email failed',
            $emailSent
                ? 'The moderation email has been resent successfully.'
                : 'The moderation email could not be resent. Check the mail logs or Brevo configuration.',
            $emailSent ? 'success' : 'error'
        );
    }

    protected function sendModerationEmail(
        TemplateMailService $templateMailService,
        string $templateName,
        array $fieldLabels,
        string $moderationNote,
        ?string $reviewedAt = null
    ): bool {
        $user = $this->astrologer->user;

        if (! $user || blank($user->email)) {
            return false;
        }

        $recipientName = trim($user->full_name ?: ($this->astrologer->display_name ?: $this->astrologer->name));

        return $templateMailService->send(
            $templateName,
            $user->email,
            $recipientName !== '' ? $recipientName : null,
            [
                'recipient_name' => $recipientName !== '' ? $recipientName : 'Astrologer',
                'astrologer_name' => $this->astrologer->display_name ?: $this->astrologer->name,
                'issue_fields' => empty($fieldLabels) ? 'Please review your submitted profile details.' : implode(', ', $fieldLabels),
                'moderation_note' => $moderationNote !== '' ? $moderationNote : 'No additional note was provided.',
                'reviewed_at' => $reviewedAt ?: now()->format('d M Y, h:i A'),
                'app_name' => config('app.name'),
                'link' => 'https://jyotish.astrorajumaharaj.com/astrologer/profile',
            ]
        );
    }

    public function render()
    {
        return view('livewire.astrologer-management.astrologer-profile-page', [
            'astrologer' => $this->astrologer,
        ]);
    }
}
