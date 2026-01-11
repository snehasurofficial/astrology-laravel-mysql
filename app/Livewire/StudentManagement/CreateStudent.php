<?php

namespace App\Livewire\StudentManagement;

use App\Models\Country;
use App\Models\User;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class CreateStudent extends Component
{
    use WithSweetAlert;

    public int $currentStep = 1;
    public int $totalSteps = 3;

    public string $first_name = '';
    public string $last_name = '';
    public ?string $dob = null;

    public string $email = '';
    public string $mobile_no = '';
    public ?string $alt_ph = null;
    public ?string $address = null;
    public ?string $city = null;
    public ?string $state = null;
    public ?int $country_id = null;
    public ?string $pincode = null;

    public string $status = 'Y';

    public string $password = '';
    public string $password_confirmation = '';

    public $countries = [];

    public function mount(): void
    {
        $this->countries = Country::orderBy('name')->get();
    }

    protected function stepRules(): array
    {
        return match ($this->currentStep) {
            1 => [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'dob' => 'nullable|date',
            ],
            2 => [
                'email' => 'required|email|unique:users,email',
                'mobile_no' => 'required|string|max:50',
                'alt_ph' => 'nullable|string|max:50',
                'address' => 'nullable|string',
                'city' => 'nullable|string|max:100',
                'state' => 'nullable|string|max:100',
                'country_id' => 'nullable|exists:countries,id',
                'pincode' => 'nullable|string|max:20',
                'status' => 'required|in:Y,N',
            ],
            3 => [
                'password' => 'required|min:8|confirmed',
            ],
            default => [],
        };
    }

    public function nextStep(): void
    {
        $this->validate($this->stepRules());

        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function prevStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function save()
    {
        $this->validate($this->stepRules());

        $lastUser = User::orderByDesc('id')->first();
        $nextId = $lastUser ? ($lastUser->id + 1) : 1;
        $userCode = 'STU' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);

        $base = strtolower($this->first_name . ($this->last_name ? '.' . $this->last_name : ''));
        $username = $base;
        $i = 1;
        while (User::where('user_name', $username)->exists()) {
            $username = $base . $i;
            $i++;
        }

        $student = User::create([
            'user_code' => $userCode,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'user_name' => $username,
            'dob' => $this->dob,
            'email' => $this->email,
            'mobile_no' => $this->mobile_no,
            'alt_ph' => $this->alt_ph,
            'address' => $this->address,
            'city' => $this->city,
            'state' => $this->state,
            'country_id' => $this->country_id,
            'pincode' => $this->pincode,
            'status' => $this->status,
            'password' => Hash::make($this->password),
            'created_by' => auth()->id(),
        ]);

        $student->assignRole('Student');

        $this->toast('Success!', 'Student created successfully.');

        return redirect()->route('students.index');
    }

    public function render()
    {
        return view('livewire.student-management.create-student');
    }
}
