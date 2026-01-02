<?php

namespace App\Livewire\DonationManagement;

use App\Models\DonationCampaign;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithPagination;

class CampaignsIndex extends Component
{
    use WithPagination, WithSweetAlert;

    public $name = '';
    public $goal_amount = 0;
    public $description = '';
    public $starts_at = '';
    public $ends_at = '';
    public $status = 'draft';
    public $is_featured = false;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'goal_amount' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'status' => 'required|string|max:120',
            'is_featured' => 'boolean',
        ];
    }

    protected function makeSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'campaign';
        $slug = $base;
        $counter = 1;

        while (DonationCampaign::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    public function saveCampaign(): void
    {
        $data = $this->validate();

        DonationCampaign::create([
            'name' => $data['name'],
            'slug' => $this->makeSlug($data['name']),
            'description' => $data['description'] ?? null,
            'goal_amount' => $data['goal_amount'] ?? 0,
            'amount_raised' => 0,
            'status' => $data['status'],
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'is_featured' => $data['is_featured'] ?? false,
        ]);

        $this->reset(['name', 'goal_amount', 'description', 'starts_at', 'ends_at', 'status', 'is_featured']);
        $this->status = 'draft';
        $this->toast('Success', 'Campaign created successfully.', 'success');
        $this->resetPage();
    }

    public function closeCampaign(int $campaignId): void
    {
        $campaign = DonationCampaign::find($campaignId);

        if (! $campaign) {
            return;
        }

        $campaign->update(['status' => 'closed']);
        $this->toast('Updated', 'Campaign closed.', 'success');
    }

    public function render()
    {
        $campaigns = DonationCampaign::orderByDesc('created_at')->paginate(10);

        return view('livewire.donation-management.campaigns-index', [
            'campaigns' => $campaigns,
        ]);
    }
}
