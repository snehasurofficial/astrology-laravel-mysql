<?php

namespace App\Livewire\CustomersManagement;

use App\Models\Country;
use App\Models\Customer;
use App\Models\Plan;
use App\Models\User;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class CreateCustomer extends Component
{
    use WithSweetAlert;

    public $step = 'profile';

    // Profile → goes into USERS table
    public $title = 'Mr';
    public $first_name, $middle_name, $last_name;
    public $primary_email, $alt_email;
    public $cell_phone, $dob, $how_did_know;
    public $newsletter = 1;

    // Password → USERS table
    public $password, $password_confirmation;

    // Billing → USERS table
    public $street, $city, $state, $country, $zipcode;

    public $countries = [];

    // Subscription → CUSTOMERS table
    public $plan, $plan_validity;

    // Confirm
    public $admin_note, $terms = false;
    public $completed_steps = [];
    public $plans = [];
    public function mount()
    {
        $this->countries = Country::all();
        $this->plans = Plan::where('status', 1)->get(); // active plans
    }

    public function goToStep($step)
    {
        $order = ['profile', 'password', 'billing', 'subscription', 'confirm'];

        $currentIndex = array_search($this->step, $order);
        $targetIndex = array_search($step, $order);

        if ($targetIndex > $currentIndex) {
            for ($i = 0; $i < $targetIndex; $i++) {
                if (empty($this->completed_steps[$order[$i]])) {
                    $this->toast('Error', 'Please complete the previous step first.', 'error');
                    return;
                }
            }
        }

        $this->resetValidation();
        $this->step = $step;
    }

    // STEP 1
    public function saveProfile()
    {
        $this->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'primary_email' => 'required|email|unique:users,email',
            'cell_phone' => 'required',
            'dob' => 'required',
            'how_did_know' => 'required',
        ]);

        $this->completed_steps['profile'] = true;
        $this->goToStep('password');
    }

    // STEP 2
    public function savePassword()
    {
        $this->validate([
            'password' => 'required|min:6',
            'password_confirmation' => 'required|min:6|same:password',
        ]);

        $this->completed_steps['password'] = true;
        $this->goToStep('billing');
    }

    // STEP 3
    public function saveBilling()
    {
        $this->validate([
            'city' => 'required',
            'state' => 'required',
            'country' => 'required',
        ]);

        $this->completed_steps['billing'] = true;
        $this->goToStep('subscription');
    }

    // STEP 4
    public function saveSubscription()
    {
        $this->validate([
            'plan' => 'required|exists:plans,id',
            'plan_validity' => 'required',
        ]);

        $this->completed_steps['subscription'] = true;
        $this->goToStep('confirm');
    }

    // STEP 5 - CREATE USER + CUSTOMER
    public function submit()
    {
        $this->validate([
            'terms' => 'accepted',
        ]);

        // 1️ Create USER
        $user = User::create([
            'user_code'     => 'U' . time(), // or your custom generator
            'first_name'    => $this->first_name,
            'middle_name'   => $this->middle_name,
            'last_name'     => $this->last_name,
            'user_name'     => strtolower($this->first_name . rand(1000, 9999)),
            'mobile_no'     => $this->cell_phone,
            'email'         => $this->primary_email,
            'alt_email'     => $this->alt_email,
            'dob'           => $this->dob,

            // Billing
            'address'       => $this->street,
            'city'          => $this->city,
            'state'         => $this->state,
            'country_id'    => $this->country,
            'pincode'       => $this->zipcode,

            // Password
            'password'      => Hash::make($this->password),
        ]);

         $user->syncRoles(['Customer']);
        // Create CUSTOMER linked to user
        Customer::create([
            'user_id'        => $user->id,
            'plan_id'        => $this->plan,
            'plan_validity'  => $this->plan_validity,
            'admin_note'     => $this->admin_note,
            'how_did_know'   => $this->how_did_know,
            'newsletter'     => $this->newsletter
        ]);

        $this->toast('Success', 'Customer has been added successfully!', 'success');

        // Reset form
        $this->reset([
            'first_name', 'middle_name', 'last_name',
            'primary_email', 'alt_email',
            'cell_phone', 'dob',
            'password', 'password_confirmation',
            'street', 'city', 'state', 'country', 'zipcode',
            'plan', 'plan_validity',
            'admin_note', 'terms'
        ]);

        $this->title = 'Mr';
        $this->step = 'profile';
    }

    public function render()
    {
        return view('livewire.customers-management.create-customer');
    }
}
