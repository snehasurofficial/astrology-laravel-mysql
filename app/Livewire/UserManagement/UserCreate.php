<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use App\Models\User;
use App\Models\Country;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Hash;

class UserCreate extends Component
{
    use WithSweetAlert;
    /** Step Control */
    public $currentStep = 1;
    public $totalSteps = 4;

    /** Profile */
    public $first_name;
    public $last_name;
    public $username;
    public $alias_name;
    public $dob;
    public $education;
    public $skill;
    public $hobbies;

    /** Contact */
    public $email;
    public $corporate_email;
    public $mobile_no;
    public $alt_contact;
    public $address;
    public $city;
    public $state;
    public $country_id;
    public $pincode;

    /** Work */
    public $department;
    public $designation;
    public $date_of_joining;
    public $shift;
    public $strength;
    public $warning;
    public $status = 'Y';

    /** Password */
    public $password;
    public $password_confirmation;

    /** Dropdown Data */
    public $countries = [];

    public function mount()
    {
        $this->countries = Country::orderBy('country_name')->get();
    }

    /** Auto Username */
    public function updatedFirstName()
    {
        $this->generateUsername();
    }

    public function updatedLastName()
    {
        $this->generateUsername();
    }

    private function generateUsername()
    {
        if (!$this->first_name) return;

        $base = strtolower($this->first_name . ($this->last_name ? '.' . $this->last_name : ''));
        $username = $base;
        $i = 1;

        while (User::where('user_name', $username)->exists()) {
            $username = $base . $i;
            $i++;
        }

        $this->username = $username;
    }

    /** Step Validation */
    protected function stepRules()
    {
        return match ($this->currentStep) {
            1 => [
                'first_name' => 'required',
                'last_name' => 'required',
                'alias_name' => 'required',
                'dob' => 'required',
                'education' => 'required',
            ],
            2 => [
                'email'     => 'required|email|unique:users,email',
                'mobile_no' => 'required',
                'address'   => 'required',
                'city'      => 'required',
                'state'     => 'required',
                'country_id'=> 'required',
                'pincode'   => 'required',
            ],
            3 => [
                'department' => 'required',
                'designation'=> 'required',
                'date_of_joining' => 'required|date',
                'shift' => 'required',
            ],
            4 => [
                'password' => 'required|min:8|confirmed',
                'password_confirmation' => 'required|min:8|same:password',
            ],
        };
    }

    public function nextStep()
    {
        $this->validate($this->stepRules());
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function save()
    {
        $this->validate($this->stepRules());

        $user = User::create([
            'user_code' => 'USR-' . time(),
            'first_name' => $this->first_name,
            'last_name'  => $this->last_name,
            'user_name'  => $this->username,
            'alias_name' => $this->alias_name,
            'dob'        => $this->dob,
            'education'  => $this->education,
            'skill'      => $this->skill,
            'hobbies'    => $this->hobbies,

            'email'      => $this->email,
            'corp_email' => $this->corporate_email,
            'mobile_no'  => $this->mobile_no,
            'alt_ph'     => $this->alt_contact,
            'address'    => $this->address,
            'city'       => $this->city,
            'state'      => $this->state,
            'country_id' => $this->country_id,
            'pincode'    => $this->pincode,

            'department' => $this->department,
            'designation'=> $this->designation,
            'date_of_joining' => $this->date_of_joining,
            'shift'      => $this->shift,
            'strength'   => $this->strength,
            'warning'    => $this->warning,
            'status'     => $this->status,

            'password'   => Hash::make($this->password),
            'created_by'=> auth()->id(),
        ]);
        $user->syncRoles(['User']);
        $this->toast('Success', 'User created successfully!', 'success');
        $this->reset();
        $this->currentStep = 1;
    }

    public function render()
    {
        return view('livewire.user-management.user-create');
    }
}
