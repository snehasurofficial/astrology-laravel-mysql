<?php

namespace App\Services;

use App\Models\EmailCampaign;
use App\Models\CampaignSubscriber;
use App\Models\CampaignRecipient;
use App\Models\EmailTemplate;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class EmailCampaignService
{
    /**
     * Create a new email campaign
     */
    public function createCampaign(array $data): EmailCampaign
    {
        return EmailCampaign::create($data);
    }

    /**
     * Schedule a campaign
     */
    public function scheduleCampaign(EmailCampaign $campaign, $scheduledAt): EmailCampaign
    {
        $campaign->update([
            'status' => 'scheduled',
            'scheduled_at' => $scheduledAt,
        ]);

        return $campaign;
    }

    /**
     * Add recipients to campaign
     */
    public function addRecipients(EmailCampaign $campaign, array $subscriberIds): int
    {
        $count = 0;

        foreach ($subscriberIds as $subscriberId) {
            // Check if not already added
            if (!CampaignRecipient::where('campaign_id', $campaign->id)
                ->where('subscriber_id', $subscriberId)
                ->exists()) {
                
                CampaignRecipient::create([
                    'campaign_id' => $campaign->id,
                    'subscriber_id' => $subscriberId,
                    'status' => 'pending',
                ]);

                $count++;
            }
        }

        $campaign->update(['total_recipients' => $campaign->recipients()->count()]);

        return $count;
    }

    /**
     * Add all active subscribers to campaign
     */
    public function addAllActiveSubscribers(EmailCampaign $campaign): int
    {
        $subscribers = CampaignSubscriber::active()->pluck('id')->toArray();
        return $this->addRecipients($campaign, $subscribers);
    }

    /**
     * Add subscribers by tags
     */
    public function addSubscribersByTags(EmailCampaign $campaign, array $tags): int
    {
        $subscribers = CampaignSubscriber::active()
            ->where(function($query) use ($tags) {
                foreach ($tags as $tag) {
                    $query->orWhereJsonContains('tags', $tag);
                }
            })
            ->pluck('id')
            ->toArray();

        return $this->addRecipients($campaign, $subscribers);
    }

    /**
     * Send campaign to all pending recipients
     */
    public function sendCampaign(EmailCampaign $campaign, int $batchSize = 100): array
    {
        if ($campaign->status === 'draft') {
            throw new \Exception('Campaign must be scheduled before sending');
        }

        $campaign->update(['status' => 'sending']);

        $sent = 0;
        $failed = 0;

        $recipients = $campaign->pendingRecipients()->limit($batchSize)->get();

        foreach ($recipients as $recipient) {
            try {
                $this->sendToRecipient($campaign, $recipient);
                $sent++;
            } catch (\Exception $e) {
                $recipient->markAsFailed($e->getMessage());
                $failed++;
                Log::error('Campaign email failed', [
                    'campaign_id' => $campaign->id,
                    'recipient_id' => $recipient->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Update campaign stats
        $campaign->increment('sent_count', $sent);
        $campaign->increment('failed_count', $failed);

        // Check if all sent
        if ($campaign->pendingRecipients()->count() === 0) {
            $campaign->update([
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        }

        return [
            'sent' => $sent,
            'failed' => $failed,
            'remaining' => $campaign->pendingRecipients()->count(),
        ];
    }

    /**
     * Send email to individual recipient
     */
    protected function sendToRecipient(EmailCampaign $campaign, CampaignRecipient $recipient): void
    {
        $subscriber = $recipient->subscriber;

        $content = $this->prepareContent($campaign, $recipient, $subscriber);
        $subject = $this->prepareSubject($campaign, $subscriber);

        Mail::html($content, function ($message) use ($subscriber, $subject) {
            $message->to($subscriber->email, $subscriber->name)
                    ->subject($subject);
        });

        $recipient->markAsSent();
    }

    /**
     * Prepare email content with tracking
     */
    protected function prepareContent(EmailCampaign $campaign, CampaignRecipient $recipient, CampaignSubscriber $subscriber): string
    {
        $content = $campaign->content;

        // Replace variables
        $content = str_replace('{{name}}', $subscriber->name ?? 'Subscriber', $content);
        $content = str_replace('{{email}}', $subscriber->email, $content);

        // Add tracking pixel
        $trackingUrl = route('campaigns.track-open', ['token' => $recipient->tracking_token]);
        $content .= '<img src="' . $trackingUrl . '" width="1" height="1" style="display:none;" />';

        // Add unsubscribe link
        $unsubscribeUrl = route('campaigns.unsubscribe', ['email' => $subscriber->email]);
        $content .= '<br><br><small><a href="' . $unsubscribeUrl . '">Unsubscribe</a></small>';

        // Wrap links for click tracking
        $content = $this->addClickTracking($content, $recipient->tracking_token);

        return $content;
    }

    /**
     * Prepare email subject
     */
    protected function prepareSubject(EmailCampaign $campaign, CampaignSubscriber $subscriber): string
    {
        $subject = $campaign->subject;
        $subject = str_replace('{{name}}', $subscriber->name ?? 'Subscriber', $subject);
        return $subject;
    }

    /**
     * Add click tracking to links
     */
    protected function addClickTracking(string $content, string $token): string
    {
        return preg_replace_callback(
            '/<a\s+href="([^"]+)"([^>]*)>/i',
            function ($matches) use ($token) {
                $originalUrl = $matches[1];
                $trackingUrl = route('campaigns.track-click', [
                    'token' => $token,
                    'url' => urlencode($originalUrl)
                ]);
                return '<a href="' . $trackingUrl . '"' . $matches[2] . '>';
            },
            $content
        );
    }

    /**
     * Track email open
     */
    public function trackOpen(string $token): void
    {
        $recipient = CampaignRecipient::where('tracking_token', $token)->first();

        if ($recipient) {
            $recipient->markAsOpened();
            $recipient->campaign->increment('opened_count');
        }
    }

    /**
     * Track link click
     */
    public function trackClick(string $token): void
    {
        $recipient = CampaignRecipient::where('tracking_token', $token)->first();

        if ($recipient) {
            $recipient->markAsClicked();
            $recipient->campaign->increment('clicked_count');
        }
    }

    /**
     * Subscribe a new subscriber
     */
    public function subscribe(string $email, ?string $name = null, array $tags = []): CampaignSubscriber
    {
        return CampaignSubscriber::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'status' => 'active',
                'tags' => $tags,
                'subscribed_at' => now(),
            ]
        );
    }

    /**
     * Unsubscribe by email
     */
    public function unsubscribe(string $email): bool
    {
        $subscriber = CampaignSubscriber::where('email', $email)->first();

        if ($subscriber) {
            $subscriber->unsubscribe();
            return true;
        }

        return false;
    }

    /**
     * Import subscribers from users
     */
    public function importUsersAsSubscribers(): int
    {
        $users = User::whereNotNull('email')->get();
        $count = 0;

        foreach ($users as $user) {
            $exists = CampaignSubscriber::where('email', $user->email)->exists();
            
            if (!$exists) {
                CampaignSubscriber::create([
                    'email' => $user->email,
                    'name' => $user->first_name . ' ' . $user->last_name,
                    'status' => 'active',
                    'tags' => ['user'],
                    'subscribed_at' => now(),
                ]);
                $count++;
            }
        }

        return $count;
    }

    /**
     * Get campaign statistics
     */
    public function getCampaignStats(EmailCampaign $campaign): array
    {
        return [
            'total_recipients' => $campaign->total_recipients,
            'sent_count' => $campaign->sent_count,
            'opened_count' => $campaign->opened_count,
            'clicked_count' => $campaign->clicked_count,
            'failed_count' => $campaign->failed_count,
            'open_rate' => $campaign->open_rate,
            'click_rate' => $campaign->click_rate,
            'click_through_rate' => $campaign->click_through_rate,
        ];
    }
}
