<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use App\Models\User;
use App\Models\Customer;
use App\Models\Country;
use App\Models\Plan;
use Illuminate\Support\Facades\Hash;
use App\Services\PayPalService;

class Register extends Component
{
    public $step = 'profile';

    /** PROFILE */
    public $title = 'Mr';
    public $first_name, $middle_name, $last_name;
    public $primary_email, $alt_email;
    public $cell_phone, $dob, $how_did_know;
    public $newsletter = 1;

    /** PASSWORD */
    public $password, $password_confirmation;

    /** BILLING */
    public $street, $city, $state, $country, $zipcode;

    /** SUBSCRIPTION */
    public $plan, $plan_validity;

    /** DATA */
    public $countries = [];
    public $plans = [];
    public $completed_steps = [];

    public function mount()
    {
        $this->countries = Country::all();
        $this->plans     = Plan::where('status', 1)->get();
    }

    /** STEP NAVIGATION */
    public function goToStep($step)
    {
        $flow = ['profile', 'password', 'billing', 'subscription'];

        $currentIndex = array_search($this->step, $flow);
        $targetIndex  = array_search($step, $flow);

        if ($targetIndex > $currentIndex) {
            for ($i = 0; $i < $targetIndex; $i++) {
                if (empty($this->completed_steps[$flow[$i]])) {
                    return;
                }
            }
        }

        $this->resetValidation();
        $this->step = $step;
    }

    /** STEP 1 */
    public function saveProfile()
    {
        $this->validate([
            'first_name'     => 'required',
            'last_name'      => 'required',
            'primary_email'  => 'required|email|unique:users,email',
            'cell_phone'     => 'required',
            'dob'            => 'required',
            'how_did_know'   => 'required',
        ]);

        $this->completed_steps['profile'] = true;
        $this->goToStep('password');
    }

    /** STEP 2 */
    public function savePassword()
    {
        $this->validate([
            'password'              => 'required|min:6',
            'password_confirmation' => 'required|same:password',
        ]);

        $this->completed_steps['password'] = true;
        $this->goToStep('billing');
    }

    /** STEP 3 */
    public function saveBilling()
    {
        $this->validate([
            'city'    => 'required',
            'state'   => 'required',
            'country' => 'required',
        ]);

        $this->completed_steps['billing'] = true;
        $this->goToStep('subscription');
    }




public function saveSubscription(PayPalService $paypal)
{
    $this->validate([
        'plan'          => 'required|exists:plans,id',
        'plan_validity' => 'required',
    ]);

    $plan = Plan::findOrFail($this->plan);

    if (!$plan->paypal_plan_id) {
        $this->addError('plan', 'PayPal plan not configured.');
        return;
    }

    try {
        /** CREATE USER */
        $user = User::create([
            'user_code'   => 'U' . time(),
            'first_name'  => $this->first_name,
            'middle_name' => $this->middle_name,
            'last_name'   => $this->last_name,
            'email'       => $this->primary_email,
            'alt_email'   => $this->alt_email,
            'mobile_no'   => $this->cell_phone,
            'dob'         => $this->dob,
            'address'     => $this->street,
            'city'        => $this->city,
            'state'       => $this->state,
            'country_id'  => $this->country,
            'pincode'     => $this->zipcode,
            'password'    => Hash::make($this->password),
        ]);

        $user->syncRoles(['Customer']);

        /** CREATE CUSTOMER (PENDING) */
        Customer::create([
            'user_id'       => $user->id,
            'plan_id'       => $plan->id,
            'plan_validity' => $this->plan_validity,
            'newsletter'    => $this->newsletter,
            'status'        => 'pending',
        ]);

        // Determine if using sandbox mode
        $isSandbox = config('services.paypal.mode', 'sandbox') === 'sandbox';

        logger()->info('Creating PayPal Subscription', [
            'plan_id' => $plan->paypal_plan_id,
            'user_id' => $user->id,
            'mode' => $isSandbox ? 'sandbox' : 'live',
        ]);

        /** PAYPAL SUBSCRIPTION */
        $subscription = $paypal->createSubscription(
            $plan->paypal_plan_id,
            $user->id,
            $isSandbox
        );

        // Find approval URL and redirect
        foreach ($subscription['links'] ?? [] as $link) {
            if ($link['rel'] === 'approve') {
                return redirect()->away($link['href']);
            }
        }

        // If no approval link found
        logger()->error('PayPal approval link not found', [
            'subscription' => $subscription
        ]);
        $this->addError('plan', 'Unable to redirect to PayPal.');
        
    } catch (\Exception $e) {
        logger()->error('PayPal Subscription Error', [
            'error' => $e->getMessage(),
            'plan_id' => $plan->id,
            'user_email' => $this->primary_email ?? null
        ]);
        
        $this->addError('plan', 'Failed to create subscription: ' . $e->getMessage());
    }
}

    /** STEP 4 → PAYPAL */
    // public function saveSubscription(PayPalService $paypal)
    // {
    //     $this->validate([
    //         'plan'          => 'required|exists:plans,id',
    //         'plan_validity' => 'required',
    //     ]);

    //     $plan = Plan::findOrFail($this->plan);

    //     if (!$plan->paypal_plan_id) {
    //         session()->flash('error', 'PayPal plan not configured.');
    //         return;
    //     }

    //     /** CREATE USER */
    //     $user = User::create([
    //         'user_code'   => 'U' . time(),
    //         'first_name'  => $this->first_name,
    //         'middle_name' => $this->middle_name,
    //         'last_name'   => $this->last_name,
    //         'email'       => $this->primary_email,
    //         'alt_email'   => $this->alt_email,
    //         'mobile_no'   => $this->cell_phone,
    //         'dob'         => $this->dob,
    //         'address'     => $this->street,
    //         'city'        => $this->city,
    //         'state'       => $this->state,
    //         'country_id'  => $this->country,
    //         'pincode'     => $this->zipcode,
    //         'password'    => Hash::make($this->password),
    //     ]);

    //     $user->syncRoles(['Customer']);

    //     /** CREATE CUSTOMER (PENDING) */
    //     Customer::create([
    //         'user_id'       => $user->id,
    //         'plan_id'       => $plan->id,
    //         'plan_validity' => $this->plan_validity,
    //         'newsletter'    => $this->newsletter,
    //         'status'        => 'pending',
    //     ]);

    //     /** PAYPAL SUBSCRIPTION */
    //     $subscription = $paypal->createSubscription($plan->paypal_plan_id);

    //     foreach ($subscription['links'] ?? [] as $link) {
    //         if ($link['rel'] === 'approve') {
    //             return redirect()->away($link['href']);
    //         }
    //     }

    //     session()->flash('error', 'Unable to initiate PayPal subscription.');
    // }

    public function render()
    {
        return view('livewire.auth.register')
            ->layout('layouts.register-layout');
    }
}
