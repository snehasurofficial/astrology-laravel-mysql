<?php

namespace App\Livewire\InstructorManagement;

use Livewire\Component;
use App\Models\User;
use App\Models\Country;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Hash;

class EditInstructor extends Component
{
    use WithSweetAlert;

    public User $instructor;

    /** Step Control */
    public $currentStep = 1;
    public $totalSteps = 3;

    /** Profile */
    public $first_name;
    public $last_name;
    public $username;
    public $dob;
    public $education;
    public $skill;
    public $hobbies;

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
    public $department;
    public $designation;
    public $date_of_joining;
    public $status;

    /** Password (optional) */
    public $password;
    public $password_confirmation;

    /** Dropdown Data */
    public $countries = [];

    public function mount(User $instructor)
    {
        // Verify instructor role
        if (!$instructor->hasRole('instructor')) {
            abort(404);
        }

        $this->instructor = $instructor;
        $this->countries = Country::orderBy('country_name')->get();

        // Load existing data
        $this->first_name = $instructor->first_name;
        $this->last_name = $instructor->last_name;
        $this->username = $instructor->user_name;
        $this->dob = $instructor->dob?->format('Y-m-d');
        $this->education = $instructor->education;
        $this->skill = $instructor->skill;
        $this->hobbies = $instructor->hobbies;
        $this->email = $instructor->email;
        $this->corp_email = $instructor->corp_email;
        $this->mobile_no = $instructor->mobile_no;
        $this->alt_ph = $instructor->alt_ph;
        $this->address = $instructor->address;
        $this->city = $instructor->city;
        $this->state = $instructor->state;
        $this->country_id = $instructor->country_id;
        $this->pincode = $instructor->pincode;
        $this->department = $instructor->department;
        $this->designation = $instructor->designation;
        $this->date_of_joining = $instructor->date_of_joining?->format('Y-m-d');
        $this->status = $instructor->status;
    }

    protected function stepRules()
    {
        return match ($this->currentStep) {
            1 => [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'dob' => 'nullable|date',
                'education' => 'nullable|string',
            ],
            2 => [
                'email' => 'required|email|unique:users,email,' . $this->instructor->id,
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
                'status' => 'required|in:Y,N',
                'password' => 'nullable|min:8|confirmed',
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

        $userData = [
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
        ];

        // Only update password if provided
        if ($this->password) {
            $userData['password'] = Hash::make($this->password);
        }

        $this->instructor->update($userData);

        $this->toast('Success!', 'Instructor updated successfully.');
        return redirect()->route('instructors.index');
    }

    public function render()
    {
        return view('livewire.instructor-management.edit-instructor');
    }
}
