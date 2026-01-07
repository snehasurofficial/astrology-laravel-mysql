<?php

namespace App\Livewire\EmailCampaigns;

use App\Models\EmailCampaign;
use App\Services\EmailCampaignService;
use Livewire\Component;
use Livewire\WithPagination;

class CampaignList extends Component
{
    use WithPagination;

    public $statusFilter = '';
    public $search = '';

    protected EmailCampaignService $campaignService;

    public function boot(EmailCampaignService $campaignService)
    {
        $this->campaignService = $campaignService;
    }

    public function deleteCampaign($campaignId)
    {
        $campaign = EmailCampaign::findOrFail($campaignId);
        $campaign->delete();

        session()->flash('success', 'Campaign deleted successfully');
    }

    public function pauseCampaign($campaignId)
    {
        $campaign = EmailCampaign::findOrFail($campaignId);
        $campaign->update(['status' => 'paused']);

        session()->flash('success', 'Campaign paused');
    }

    public function resumeCampaign($campaignId)
    {
        $campaign = EmailCampaign::findOrFail($campaignId);
        $campaign->update(['status' => 'scheduled']);

        session()->flash('success', 'Campaign resumed');
    }

    public function sendCampaign($campaignId)
    {
        $campaign = EmailCampaign::findOrFail($campaignId);
        
        try {
            $results = $this->campaignService->sendCampaign($campaign, 100);
            
            session()->flash('success', "Sent to {$results['sent']} recipients. {$results['remaining']} remaining.");
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $query = EmailCampaign::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('subject', 'like', "%{$this->search}%");
            });
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $campaigns = $query->orderByDesc('created_at')->paginate(15);

        return view('livewire.email-campaigns.campaign-list', [
            'campaigns' => $campaigns
        ]);
    }
}
