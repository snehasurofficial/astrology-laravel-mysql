<?php

namespace App\Livewire\DonationManagement;

use App\Models\Donation;
use App\Models\DonationCampaign;
use App\Models\Donor;
use App\Traits\WithSweetAlert;
use App\Traits\WithWalletPayment;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Livewire\Component;

class DonationCreate extends Component
{
    use WithSweetAlert, WithWalletPayment;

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
            'payment_method' => 'nullable|string|max:120|in:manual,upi,card,cod,wallet',
            'status' => 'required|string|max:120',
            'reference' => 'nullable|string|max:255',
            'note' => 'nullable|string',
            'donated_at' => 'nullable|date',
        ];
    }

    public function mount()
    {
        $this->initializeWalletPayment();
    }

    public function save(): RedirectResponse
    {
        $this->validate();

        try {
            DB::beginTransaction();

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

            // Handle wallet payment if selected
            $finalPaymentMethod = $this->payment_method;
            if ($this->payment_method === 'wallet' && auth()->check()) {
                $paymentSplit = $this->calculateWalletPayment($this->amount);
                
                if ($paymentSplit['wallet_amount'] > 0) {
                    $this->processWalletPayment(
                        userId: auth()->id(),
                        amount: $paymentSplit['wallet_amount'],
                        type: 'donation',
                        description: "Donation" . ($this->campaign_id ? " to campaign" : ""),
                        relatedId: null,
                        relatedType: 'App\Models\Donation'
                    );
                }

                if (!$paymentSplit['fully_paid']) {
                    $finalPaymentMethod = 'wallet+manual';
                }
            }

            $donation = Donation::create([
                'donor_id' => $donor->id,
                'donation_campaign_id' => $this->campaign_id ?: null,
                'amount' => $this->amount,
                'currency' => $this->currency,
                'payment_method' => $finalPaymentMethod,
                'status' => $this->status,
                'reference' => $this->reference,
                'note' => $this->note,
                'donated_at' => $this->donated_at ?: now(),
            ]);

            if ($donation->donation_campaign_id) {
                $donation->campaign?->increment('amount_raised', $donation->amount);
            }

            // Send notification if user is authenticated
            if (auth()->check()) {
                app(NotificationService::class)->send(
                    userId: auth()->id(),
                    title: 'Thank You for Your Donation',
                    message: "Your donation of {$this->currency} {$this->amount} has been received.",
                    type: 'donation',
                    relatedId: $donation->id,
                    relatedType: 'App\Models\Donation'
                );
            }

            DB::commit();

            $this->toast('Success', 'Donation recorded successfully.', 'success');

            return redirect()->route('donations.index');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->toast('Error', 'Failed to record donation: ' . $e->getMessage(), 'error');
            throw $e;
        }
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
