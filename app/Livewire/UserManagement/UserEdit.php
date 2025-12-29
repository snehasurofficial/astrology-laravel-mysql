<?php

namespace App\Livewire\UserManagement;

use Livewire\Component;
use App\Models\User;
use App\Models\Country;
use App\Traits\WithSweetAlert;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserEdit extends Component
{
    use WithSweetAlert;
    public $userId;
    public $user;

    /** Step Control */
    public $currentStep = 1;
    public $totalSteps = 4;

    /** Profile */
    public $first_name, $last_name, $username, $alias_name;
    public $dob, $education, $skill, $hobbies;

    /** Contact */
    public $email, $corporate_email;
    public $mobile_no, $alt_contact;
    public $address, $city, $state, $country_id, $pincode;

    /** Work */
    public $department, $designation, $date_of_joining;
    public $shift, $strength, $warning, $status = 'Y';

    /** Password */
    public $password, $password_confirmation;

    public $countries = [];

    public function mount($id)
    {
        $this->userId = $id;
        $this->user = User::findOrFail($id);
        $this->countries = Country::orderBy('country_name')->get();

        $this->fill([
            'first_name' => $this->user->first_name,
            'last_name' => $this->user->last_name,
            'username' => $this->user->user_name,
            'alias_name' => $this->user->alias_name,
            'dob' => $this->user->dob ? Carbon::parse($this->user->dob)->format('Y-m-d') : null,
            'education' => $this->user->education,
            'skill' => $this->user->skill,
            'hobbies' => $this->user->hobbies,

            'email' => $this->user->email,
            'corporate_email' => $this->user->corp_email,
            'mobile_no' => $this->user->mobile_no,
            'alt_contact' => $this->user->alt_ph,
            'address' => $this->user->address,
            'city' => $this->user->city,
            'state' => $this->user->state,
            'country_id' => $this->user->country_id,
            'pincode' => $this->user->pincode,

            'department' => $this->user->department,
            'designation' => $this->user->designation,
            'date_of_joining' => $this->user->date_of_joining
                ? Carbon::parse($this->user->date_of_joining)->format('Y-m-d')
                : null,
            'shift' => $this->user->shift,
            'strength' => $this->user->strength,
            'warning' => $this->user->warning,
            'status' => $this->user->status,
        ]);
    }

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
                'email' => [
                    'required',
                    'email',
                    Rule::unique('users', 'email')->ignore($this->userId),
                ],
                'mobile_no' => 'required',
                'address' => 'required',
                'city' => 'required',
                'state' => 'required',
                'country_id' => 'required',
                'pincode' => 'required',
            ],
            3 => [
                'department' => 'required',
                'designation' => 'required',
                'date_of_joining' => 'required|date',
                'shift' => 'required',
            ],
            4 => [
                'password' => 'nullable|min:8|confirmed',
            ],
        };
    }

    public function goToStep($step)
    {
        if ($step >= 1 && $step <= $this->totalSteps) {
            $this->currentStep = $step;
        }
    }

    public function previousStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function saveStep()
    {
        $this->validate($this->stepRules());
        $this->persist();
        $this->toast('Success', 'Changes saved successfully.', 'success');
    }

    public function saveAndNext()
    {
        $this->validate($this->stepRules());
        $this->persist();

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
        $this->toast('Success', 'Changes saved successfully.', 'success');
    }

    private function persist()
    {
        $data = [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'alias_name' => $this->alias_name,
            'dob' => $this->dob,
            'education' => $this->education,
            'skill' => $this->skill,
            'hobbies' => $this->hobbies,

            'email' => $this->email,
            'corp_email' => $this->corporate_email,
            'mobile_no' => $this->mobile_no,
            'alt_ph' => $this->alt_contact,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'country_id' => $this->country_id,
            'pincode' => $this->pincode,

            'department' => $this->department,
            'designation' => $this->designation,
            'date_of_joining' => $this->date_of_joining,
            'shift' => $this->shift,
            'strength' => $this->strength,
            'warning' => $this->warning,
            'status' => $this->status,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        $this->user->update($data);
        $this->user->syncRoles(['User']);
    }

    public function render()
    {
        return view('livewire.user-management.user-edit');
    }
}
