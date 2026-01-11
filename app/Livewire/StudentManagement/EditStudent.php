<?php

namespace App\Livewire\StudentManagement;

use App\Models\Country;
use App\Models\User;
use App\Traits\WithSweetAlert;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class EditStudent extends Component
{
    use WithSweetAlert;

    public User $student;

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

    public ?string $password = null;
    public ?string $password_confirmation = null;

    public $countries = [];

    protected function isStudent(User $user): bool
    {
        return $user->hasAnyRole(['Student', 'student']);
    }

    public function mount(User $student): void
    {
        if (!$this->isStudent($student)) {
            abort(404);
        }

        $this->student = $student;
        $this->countries = Country::orderBy('name')->get();

        $this->first_name = (string) $student->first_name;
        $this->last_name = (string) $student->last_name;
        $this->dob = $student->dob?->format('Y-m-d');

        $this->email = (string) $student->email;
        $this->mobile_no = (string) ($student->mobile_no ?? '');
        $this->alt_ph = $student->alt_ph;
        $this->address = $student->address;
        $this->city = $student->city;
        $this->state = $student->state;
        $this->country_id = $student->country_id;
        $this->pincode = $student->pincode;

        $this->status = (string) ($student->status ?? 'Y');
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
                'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($this->student->id)],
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
                'password' => 'nullable|min:8|confirmed',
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

        $this->student->update([
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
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
            'last_modified_by' => auth()->id(),
            'last_modified_date' => now(),
        ]);

        if (!empty($this->password)) {
            $this->student->update([
                'password' => Hash::make($this->password),
            ]);
        }

        if (!$this->student->hasAnyRole(['Student', 'student'])) {
            $this->student->assignRole('Student');
        }

        $this->toast('Success!', 'Student updated successfully.');

        return redirect()->route('students.show', $this->student);
    }

    public function render()
    {
        return view('livewire.student-management.edit-student');
    }
}
