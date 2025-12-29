<?php

namespace App\Livewire\CustomersManagement;

use Livewire\Component;
use App\Models\User;
use App\Models\Customer;
use App\Models\Country;
use App\Models\Plan;
use App\Traits\WithSweetAlert;
use Carbon\Carbon;

class CustomerEdit extends Component
{
    use WithSweetAlert;

    /* ================= COMMON ================= */
    public $userId;
    public User $user;
    public ?Customer $customer = null;

    public $countries = [];
    public $plans = [];

    /* ================= WIZARD ================= */
    public $step = 'profile';
    public $completed_steps = [];

    /* ================= PROFILE ================= */
    public $title = 'Mr';
    public $first_name;
    public $middle_name;
    public $last_name;

    public $primary_email;
    public $alt_email;

    public $dob;
    public $cell_phone;

    public $how_did_know;
    public $newsletter = 1;

    public $status = 'Y';

    /* ================= BILLING ================= */
    public $street;
    public $city;
    public $state;
    public $country_id;
    public $pincode;

    /* ================= SUBSCRIPTION ================= */
    public $plan;
    public $plan_validity;

    /* ================= MOUNT ================= */
    public function mount($id)
    {
        $this->completed_steps['profile'] = true;
        $this->completed_steps['billing'] = true;
        $this->completed_steps['subscription'] = true;
        $this->userId = $id;
        $this->user = User::findOrFail($id);
        $this->customer = Customer::where('user_id', $id)->first();

        /* LOAD COUNTRIES */
        $this->countries = Country::orderBy('country_name')->get();
        $this->plans =  Plan::where('status', 1)->get(); // active plans

        /* ---------- USER DATA ---------- */
        $this->title         = $this->user->title ?? 'Mr';
        $this->first_name    = $this->user->first_name;
        $this->middle_name   = $this->user->middle_name;
        $this->last_name     = $this->user->last_name;

        $this->primary_email = $this->user->email;
        $this->alt_email     = $this->user->alt_email;

        $this->dob = $this->user->dob
            ? Carbon::parse($this->user->dob)->format('Y-m-d')
            : null;

        $this->cell_phone = $this->user->mobile_no;
        $this->status     = $this->user->status ?? 'Y';

        $this->street     = $this->user->address;
        $this->city       = $this->user->city;
        $this->state      = $this->user->state;
        $this->country_id = $this->user->country_id;
        $this->pincode    = $this->user->pincode;

        /* ---------- CUSTOMER DATA ---------- */
        if ($this->customer) {
            $this->how_did_know   = $this->customer->how_did_know;
            $this->newsletter    = $this->customer->newsletter ?? 1;
            $this->plan       = $this->customer->plan_id;
            $this->plan_validity = $this->customer->plan_validity;
        }
       // dd($this->plan_id);
    }

    /* ================= PROFILE SAVE ================= */
    public function saveProfile()
    {
        $this->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'primary_email' => 'required|email|max:255',
            'dob'           => 'required|date',
            'cell_phone'    => 'required|string|max:20',
            'how_did_know'  => 'required|string',
        ]);

        $this->user->update([
            'title'       => $this->title,
            'first_name'  => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name'   => $this->last_name,
            'email'       => $this->primary_email,
            'alt_email'   => $this->alt_email,
            'dob'         => Carbon::parse($this->dob),
            'mobile_no'   => $this->cell_phone,
            'status'      => $this->status,
        ]);

        Customer::updateOrCreate(
            ['user_id' => $this->user->id],
            [
                'how_did_know' => $this->how_did_know,
                'newsletter'  => $this->newsletter,
            ]
        );

        $this->completed_steps['profile'] = true;
        $this->toast('Saved', 'Profile information saved successfully', 'success');

        $this->step = 'billing';
    }

    /* ================= BILLING SAVE ================= */
    public function saveBilling()
    {
        $this->validate([
            'street'     => 'required|string|max:255',
            'city'       => 'required|string|max:255',
            'state'      => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'pincode'    => 'required|digits_between:4,10',
        ]);

        $this->user->update([
            'address'    => $this->street,
            'city'       => $this->city,
            'state'      => $this->state,
            'country_id' => $this->country_id,
            'pincode'    => $this->pincode,
        ]);

        $this->completed_steps['billing'] = true;
        $this->toast('Saved', 'Billing details saved successfully', 'success');

        $this->step = 'subscription';
    }

    /* ================= SUBSCRIPTION SAVE ================= */
    public function saveSubscription()
    {
        $this->validate([
            'plan'       => 'required|exists:plans,id',
            'plan_validity' => 'required|string',
        ]);

        Customer::updateOrCreate(
            ['user_id' => $this->user->id],
            [
                'plan_id'       => $this->plan,
                'plan_validity' => $this->plan_validity,
            ]
        );

        $this->completed_steps['subscription'] = true;
        $this->toast('Success', 'Customer updated successfully!', 'success');

        return redirect()->route('customers');
    }

    /* ================= STEP NAVIGATION ================= */
    public function goToStep($step)
    {
        if ($step === 'profile' || !empty($this->completed_steps[$step])) {
            $this->step = $step;
        }
    }

    public function render()
    {
        return view('livewire.customers-management.customer-edit');
    }
}
