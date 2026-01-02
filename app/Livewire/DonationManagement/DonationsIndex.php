<?php

namespace App\Livewire\DonationManagement;

use App\Models\Donation;
use App\Models\DonationCampaign;
use Livewire\Component;
use Livewire\WithPagination;

class DonationsIndex extends Component
{
    use WithPagination;

    public $status = '';
    public $campaignId = '';
    public $search = '';

    protected $queryString = [
        'status' => ['except' => ''],
        'campaignId' => ['except' => ''],
        'search' => ['except' => ''],
    ];

    public function updatingStatus(): void
    {
        $this->resetPage();
    }

    public function updatingCampaignId(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Donation::with(['donor', 'campaign'])
            ->orderByDesc('donated_at')
            ->orderByDesc('created_at');

        if ($this->status !== '') {
            $query->where('status', $this->status);
        }

        if ($this->campaignId !== '') {
            $query->where('donation_campaign_id', $this->campaignId);
        }

        if ($this->search !== '') {
            $search = '%' . $this->search . '%';
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', $search)
                    ->orWhere('payment_method', 'like', $search)
                    ->orWhereHas('donor', function ($donorQuery) use ($search) {
                        $donorQuery->where('name', 'like', $search)
                            ->orWhere('email', 'like', $search)
                            ->orWhere('phone', 'like', $search);
                    });
            });
        }

        $donations = $query->paginate(10);
        $campaigns = DonationCampaign::orderBy('name')->get();

        return view('livewire.donation-management.donations-index', [
            'donations' => $donations,
            'campaigns' => $campaigns,
        ]);
    }
}
