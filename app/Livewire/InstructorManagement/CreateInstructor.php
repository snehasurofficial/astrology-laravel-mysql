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
    public $totalSteps = 4;

    /** Profile */
    public $first_name;
    public $last_name;
    public $username;
    public $dob;
    public $education;
    public $skill;
    public $hobbies;
    public $bio; // Instructor bio

    /** Contact */
    public $email;
    public $corp_email;
    public $mobile_no;
    public $alt_ph;
    public $address;
    public $city;
    public $state;
    public $country_id;
    public $pincode;

    /** Work */
    public $department = 'Education';
    public $designation = 'Instructor';
    public $date_of_joining;
    public $status = 'Y';

    /** Password */
    public $password;
    public $password_confirmation;

    /** Dropdown Data */
    public $countries = [];

    public function mount()
    {
        $this->countries = Country::orderBy('country_name')->get();
        $this->date_of_joining = now()->format('Y-m-d');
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
                'designation' => 'nullable|string',
                'department' => 'nullable|string',
                'date_of_joining' => 'nullable|date',
            ],
            4 => [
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

        $userData = [
            'user_code' => $userCode,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'user_name' => $this->username,
            'email' => $this->email,
            'corp_email' => $this->corp_email,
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
            'designation' => $this->designation,
            'department' => $this->department,
            'date_of_joining' => $this->date_of_joining,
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
