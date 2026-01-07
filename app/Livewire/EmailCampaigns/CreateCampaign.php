<?php

namespace App\Livewire\EmailCampaigns;

use App\Models\EmailCampaign;
use App\Models\CampaignSubscriber;
use App\Services\EmailCampaignService;
use Livewire\Component;

class CreateCampaign extends Component
{
    public $name = '';
    public $subject = '';
    public $content = '';
    public $scheduled_at = '';
    public $recipientType = 'all'; // all, tags, manual
    public $selectedTags = [];
    public $availableTags = [];

    protected EmailCampaignService $campaignService;

    public function boot(EmailCampaignService $campaignService)
    {
        $this->campaignService = $campaignService;
    }

    public function mount()
    {
        // Get all unique tags from subscribers
        $this->availableTags = CampaignSubscriber::active()
            ->get()
            ->pluck('tags')
            ->flatten()
            ->unique()
            ->filter()
            ->values()
            ->toArray();
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'scheduled_at' => 'nullable|date|after:now',
        ];
    }

    public function saveDraft()
    {
        $this->validate();

        $campaign = $this->campaignService->createCampaign([
            'name' => $this->name,
            'subject' => $this->subject,
            'content' => $this->content,
            'status' => 'draft',
        ]);

        session()->flash('success', 'Campaign saved as draft');
        return redirect()->route('campaigns.index');
    }

    public function schedule()
    {
        $this->validate();

        $campaign = $this->campaignService->createCampaign([
            'name' => $this->name,
            'subject' => $this->subject,
            'content' => $this->content,
            'status' => 'draft',
        ]);

        // Add recipients
        if ($this->recipientType === 'all') {
            $this->campaignService->addAllActiveSubscribers($campaign);
        } elseif ($this->recipientType === 'tags' && !empty($this->selectedTags)) {
            $this->campaignService->addSubscribersByTags($campaign, $this->selectedTags);
        }

        // Schedule
        if ($this->scheduled_at) {
            $this->campaignService->scheduleCampaign($campaign, $this->scheduled_at);
        }

        session()->flash('success', 'Campaign scheduled successfully');
        return redirect()->route('campaigns.index');
    }

    public function render()
    {
        return view('livewire.email-campaigns.create-campaign');
    }
}
