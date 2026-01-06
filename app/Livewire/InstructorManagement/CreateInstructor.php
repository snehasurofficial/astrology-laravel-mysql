<?php

namespace App\Livewire\InstructorManagement;

use Livewire\Component;
use App\Models\User;
use App\Models\Country;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreateInstructor extends Component
{
    use WithSweetAlert;

    /** Step Control */
    public $currentStep = 1;
    public $totalSteps = 3;

    /** Profile */
    public $first_name;
    public $last_name;
    public $dob;
    public $education;
    public $skill;
    public $hobbies;
    public $bio; // Instructor bio

    /** Contact */
    public $email;
    public $mobile_no;
    public $alt_ph;
    public $address;
    public $city;
    public $state;
    public $country_id;
    public $pincode;

    /** Work */
    public $status = 'Y';

    /** Password */
    public $password;
    public $password_confirmation;

    /** Dropdown Data */
    public $countries = [];

    public function mount()
    {
        $this->countries = Country::orderBy('name')->get();
    }

    /** Step Validation */
    protected function stepRules()
    {
        return match ($this->currentStep) {
            1 => [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'dob' => 'nullable|date',
                'education' => 'nullable|string',
                'bio' => 'nullable|string',
            ],
            2 => [
                'email' => 'required|email|unique:users,email',
                'mobile_no' => 'required|string',
                'address' => 'nullable|string',
                'city' => 'nullable|string',
                'state' => 'nullable|string',
                'country_id' => 'nullable|exists:countries,id',
                'pincode' => 'nullable|string',
            ],
            3 => [
                'password' => 'required|min:8|confirmed',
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

    public function prevStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function save()
    {
        $this->validate($this->stepRules());

        // Generate user code
        $lastUser = User::orderBy('id', 'desc')->first();
        $nextId = $lastUser ? $lastUser->id + 1 : 1;
        $userCode = 'INST' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

        // Auto-generate username
        $base = strtolower($this->first_name . ($this->last_name ? '.' . $this->last_name : ''));
        $username = $base;
        $i = 1;
        while (User::where('user_name', $username)->exists()) {
            $username = $base . $i;
            $i++;
        }

        $userData = [
            'user_code' => $userCode,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'user_name' => $username,
            'email' => $this->email,
            'mobile_no' => $this->mobile_no,
            'alt_ph' => $this->alt_ph,
            'dob' => $this->dob,
            'education' => $this->education,
            'skill' => $this->skill,
            'hobbies' => $this->hobbies,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'country_id' => $this->country_id,
            'pincode' => $this->pincode,
            'status' => $this->status,
            'password' => Hash::make($this->password),
        ];

        $user = User::create($userData);
        
        // Assign instructor role
        $user->assignRole('instructor');

        $this->toast('Success!', 'Instructor created successfully.');
        return redirect()->route('instructors.index');
    }

    public function render()
    {
        return view('livewire.instructor-management.create-instructor');
    }
}
