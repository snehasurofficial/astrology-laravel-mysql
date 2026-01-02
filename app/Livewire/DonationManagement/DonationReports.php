<?php

namespace App\Livewire\DonationManagement;

use App\Models\Donation;
use App\Models\DonationCampaign;
use Carbon\Carbon;
use Livewire\Component;

class DonationReports extends Component
{
    public function render()
    {
        $totalDonations = Donation::sum('amount');
        $monthToDate = Donation::where('created_at', '>=', Carbon::now()->startOfMonth())->sum('amount');
        $today = Donation::whereDate('created_at', Carbon::today())->sum('amount');

        $byCampaign = Donation::selectRaw('donation_campaign_id, SUM(amount) as total_amount, COUNT(*) as donations_count')
            ->groupBy('donation_campaign_id')
            ->with('campaign')
            ->orderByDesc('total_amount')
            ->limit(10)
            ->get();

        $recent = Donation::with(['donor', 'campaign'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $campaignProgress = DonationCampaign::select(['id', 'name', 'goal_amount', 'amount_raised'])
            ->orderBy('name')
            ->get();

        return view('livewire.donation-management.donation-reports', [
            'totalDonations' => $totalDonations,
            'monthToDate' => $monthToDate,
            'today' => $today,
            'byCampaign' => $byCampaign,
            'recent' => $recent,
            'campaignProgress' => $campaignProgress,
        ]);
    }
}
