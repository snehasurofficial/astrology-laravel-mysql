<?php

namespace App\Livewire\AstrologerManagement;

use Livewire\Component;
use App\Models\Astrologer;
use App\Services\NotificationService;
use App\Services\TemplateMailService;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Auth;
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

        $this->astrologer->update([
            'kyc_status' => $this->moderationAction === 'approve' ? 'approved' : 'rejected',
        ]);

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

    protected function sendModerationEmail(
        TemplateMailService $templateMailService,
        string $templateName,
        array $fieldLabels,
        string $moderationNote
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
                'reviewed_at' => now()->format('d M Y, h:i A'),
                'app_name' => config('app.name'),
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
