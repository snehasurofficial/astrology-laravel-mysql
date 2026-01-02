<?php

namespace App\Livewire\DonationManagement;

use App\Models\Donation;
use App\Models\DonationCampaign;
use App\Models\Donor;
use App\Traits\WithSweetAlert;
use Illuminate\Http\RedirectResponse;
use Livewire\Component;

class DonationCreate extends Component
{
    use WithSweetAlert;

    public $donor_id = '';
    public $donor_name = '';
    public $donor_email = '';
    public $donor_phone = '';
    public $donor_country = '';
    public $donor_city = '';
    public $campaign_id = '';
    public $amount = '';
    public $currency = 'USD';
    public $payment_method = 'manual';
    public $status = 'completed';
    public $reference = '';
    public $note = '';
    public $donated_at = '';

    protected function rules(): array
    {
        return [
            'donor_id' => 'nullable|exists:donors,id',
            'donor_name' => 'required_without:donor_id|string|max:255',
            'donor_email' => 'nullable|email|max:255',
            'donor_phone' => 'nullable|string|max:50',
            'donor_country' => 'nullable|string|max:120',
            'donor_city' => 'nullable|string|max:120',
            'campaign_id' => 'nullable|exists:donation_campaigns,id',
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'required|string|max:10',
            'payment_method' => 'nullable|string|max:120',
            'status' => 'required|string|max:120',
            'reference' => 'nullable|string|max:255',
            'note' => 'nullable|string',
            'donated_at' => 'nullable|date',
        ];
    }

    public function save(): RedirectResponse
    {
        $this->validate();

        $donor = null;
        if ($this->donor_id) {
            $donor = Donor::find($this->donor_id);
        }

        if (! $donor) {
            $donor = Donor::create([
                'name' => $this->donor_name,
                'email' => $this->donor_email,
                'phone' => $this->donor_phone,
                'country' => $this->donor_country,
                'city' => $this->donor_city,
            ]);
        }

        $donation = Donation::create([
            'donor_id' => $donor->id,
            'donation_campaign_id' => $this->campaign_id ?: null,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'payment_method' => $this->payment_method,
            'status' => $this->status,
            'reference' => $this->reference,
            'note' => $this->note,
            'donated_at' => $this->donated_at ?: now(),
        ]);

        if ($donation->donation_campaign_id) {
            $donation->campaign?->increment('amount_raised', $donation->amount);
        }

        $this->toast('Success', 'Donation recorded successfully.', 'success');

        return redirect()->route('donations.index');
    }

    public function render()
    {
        $donors = Donor::orderBy('name')->get();
        $campaigns = DonationCampaign::orderBy('name')->get();

        return view('livewire.donation-management.donation-create', [
            'donors' => $donors,
            'campaigns' => $campaigns,
        ]);
    }
}
