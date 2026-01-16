<?php

namespace App\Livewire\AstrologerManagement;

use App\Models\User;
use App\Models\Astrologer;
use App\Models\Language;
use App\Models\Skill;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CreateAstrologer extends Component
{
    use WithFileUploads;

    /* =============================== COMPONENT PROPERTIES ================================*/

    // Step management
    public int $currentStep = 1;
    public int $totalSteps = 5;

    // Step 1: Basic Information
    public string $first_name = '';
    public string $last_name = '';
    public string $email = '';
    public string $mobile_no = '';
    public string $password = '';
    public bool $is_active = true;

    // Step 2: Professional Details
    public ?int $experience = null;
    public ?float $rate = null;
    public ?int $duration = 30;
    public array $languages = [];
    public array $skills = [];
    public array $education = [];

    // Step 3: KYC Documents
    public string $kyc_status = 'pending';
    public string $online_status = 'offline';
    public ?string $aadhar_number = null;
    public ?string $pan_number = null;
    public $aadhar_document = null;
    public $pan_document = null;
    public $photo = null;

    // Step 4: Availability
    public array $availabilities = [];

    /* =============================== MOUNT ================================*/

    public function mount(): void
    {
        $this->initializeDefaultValues();
    }

    private function initializeDefaultValues(): void
    {
        $this->education = [
            [
                'degree' => '',
                'institution' => '',
                'year' => '',
                'document' => null,
            ],
        ];

        $this->availabilities = [];
    }

    /* =============================== VALIDATION RULES ================================*/

    public function rules(): array
    {
        return [
            // Step 1: Basic Information
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'mobile_no' => ['required', 'digits:10'],
            'password' => ['required', 'min:8'],
            'is_active' => ['boolean'],

            // Step 2: Professional Details
            'experience' => ['nullable', 'integer', 'min:0'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'duration' => ['required', 'integer', 'in:15,30,60'],
            'languages' => ['required', 'array', 'min:1'],
            'languages.*' => ['exists:languages,id'],
            'skills' => ['nullable', 'array'],
            'skills.*' => ['exists:skills,id'],
            'education' => ['nullable', 'array'],
            'education.*.degree' => ['nullable', 'string', 'max:255'],
            'education.*.institution' => ['nullable', 'string', 'max:255'],
            'education.*.year' => ['nullable', 'integer', 'min:1950', 'max:' . (date('Y') + 1)],
            'education.*.document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],

            // Step 3: KYC Documents
            'kyc_status' => ['required', 'in:pending,approved,rejected'],
            'online_status' => ['required', 'in:offline,online'],
            'aadhar_number' => ['nullable', 'digits:12'],
            'pan_number' => ['nullable', 'string', 'max:10', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],
            'aadhar_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'pan_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'photo' => ['nullable', 'image', 'max:5120'],

            // Step 4: Availability
            'availabilities' => ['nullable', 'array'],
            'availabilities.*.day' => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'availabilities.*.slots' => ['nullable', 'array'],
            'availabilities.*.slots.*.from' => ['required', 'date_format:H:i'],
            'availabilities.*.slots.*.to' => ['required', 'date_format:H:i', 'after:availabilities.*.slots.*.from'],
        ];
    }

    /* =============================== VALIDATION MESSAGES ================================*/

    public function messages(): array
    {
        return [
            'first_name.required' => 'First name is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'mobile_no.required' => 'Mobile number is required.',
            'mobile_no.digits' => 'Mobile number must be exactly 10 digits.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'languages.required' => 'Please select at least one language.',
            'languages.min' => 'Please select at least one language.',
            'pan_number.regex' => 'PAN number must be in valid format (e.g., ABCDE1234F).',
            'availabilities.*.slots.*.to.after' => 'End time must be after start time.',
        ];
    }

    /* =============================== STEP VALIDATION ================================*/

    protected function getStepRules(): array
    {
        return match ($this->currentStep) {
            1 => [
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['nullable', 'string', 'max:255'],
                'email' => ['required', 'email', 'unique:users,email'],
                'mobile_no' => ['required', 'digits:10'],
                'password' => ['required', 'min:8'],
                'is_active' => ['boolean'],
            ],
            2 => [
                'experience' => ['nullable', 'integer', 'min:0'],
                'rate' => ['nullable', 'numeric', 'min:0'],
                'languages' => ['required', 'array', 'min:1'],
                'languages.*' => ['exists:languages,id'],
                'skills' => ['nullable', 'array'],
                'skills.*' => ['exists:skills,id'],
                'education' => ['nullable', 'array'],
            ],
            3 => [
                'skills' => ['nullable', 'array'],
                'education' => ['nullable', 'array'],
            ],
            4 => [
                'kyc_status' => ['required', 'in:pending,approved,rejected'],
                'online_status' => ['required', 'in:offline,online'],
                'aadhar_number' => ['nullable', 'digits:12'],
                'pan_number' => ['nullable', 'string', 'max:10'],
                'aadhar_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
                'pan_document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            ],
            5 => [
                'photo' => ['nullable', 'image', 'max:5120'],
            ],
            default => [],
        };
    }

    /* =============================== STEP NAVIGATION ================================*/

    public function nextStep(): void
    {
        //$this->validate($this->getStepRules());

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

    public function goToStep(int $step): void
    {
        if ($step >= 1 && $step <= $this->totalSteps && $step < $this->currentStep) {
            $this->currentStep = $step;
        }
    }

    /* =============================== AVAILABILITY MANAGEMENT ================================*/

    public function addAvailabilityRow(): void
    {
        $this->availabilities[] = [
            'day' => '',
            'from' => null,
            'to' => null,
            'slots' => [],
        ];
    }

    public function removeAvailabilityRow(int $index): void
    {
        unset($this->availabilities[$index]);
        $this->availabilities = array_values($this->availabilities);
        $this->toast('Success', 'Availability row removed', 'success');
    }

    public function addSlot(int $index): void
    {
        $row = $this->availabilities[$index] ?? null;

        if (!$row) {
            $this->toast('Error', 'Invalid availability row', 'error');
            return;
        }

        if (empty($row['day'])) {
            $this->toast('Error', 'Please select a day first', 'error');
            return;
        }

        if (empty($row['from']) || empty($row['to'])) {
            $this->toast('Error', 'Please select both start and end times', 'error');
            return;
        }

        if ($row['from'] >= $row['to']) {
            $this->toast('Error', 'End time must be after start time', 'error');
            return;
        }

        $this->availabilities[$index]['slots'][] = [
            'from' => $row['from'],
            'to' => $row['to'],
        ];

        $this->availabilities[$index]['from'] = null;
        $this->availabilities[$index]['to'] = null;

        $this->toast('Success', 'Time slot added successfully', 'success');
    }

    public function removeSlot(int $rowIndex, int $slotIndex): void
    {
        if (isset($this->availabilities[$rowIndex]['slots'][$slotIndex])) {
            unset($this->availabilities[$rowIndex]['slots'][$slotIndex]);
            $this->availabilities[$rowIndex]['slots'] = array_values($this->availabilities[$rowIndex]['slots']);
            $this->toast('Success', 'Time slot removed', 'success');
        }
    }

    /* =============================== EDUCATION MANAGEMENT ================================*/

    public function addEducation(): void
    {
        $this->education[] = [
            'degree' => '',
            'institution' => '',
            'year' => '',
            'document' => null,
        ];
    }

    public function removeEducation(int $index): void
    {
        if (count($this->education) > 1) {
            unset($this->education[$index]);
            $this->education = array_values($this->education);
        } else {
            $this->toast('Info', 'At least one education entry is recommended', 'info');
        }
    }

    /* =============================== FILE UPLOAD HELPERS ================================*/

    private function uploadFile($file, string $directory): ?string
    {
        if (!$file) {
            return null;
        }

        try {
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs($directory, $filename, 'public');
            return $path;
        } catch (\Exception $e) {
            $this->toast('Error', 'File upload failed: ' . $e->getMessage(), 'error');
            return null;
        }
    }

    /* =============================== SAVE ASTROLOGER ================================*/

    public function save()
    {
        // Validate all fields before saving
        $this->validate();

        try {
            // Create User
            $user = User::create([
                'user_code' => 'AST' . now()->timestamp,
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'mobile_no' => $this->mobile_no,
                'password' => Hash::make($this->password),
                'status' => 'Y',
            ]);

            // Assign Astrologer Role (create if doesn't exist)
            try {
                $user->assignRole('Astrologer');
            } catch (\Spatie\Permission\Exceptions\RoleDoesNotExist $e) {
                // Create the role if it doesn't exist
                $role = \Spatie\Permission\Models\Role::create(['name' => 'Astrologer']);
                $user->assignRole($role);
            }

            // Prepare education data as JSON
            $educationData = [];
            foreach ($this->education as $edu) {
                if (!empty($edu['degree']) || !empty($edu['institution'])) {
                    $educationData[] = [
                        'degree' => $edu['degree'] ?? null,
                        'institution' => $edu['institution'] ?? null,
                        'year' => $edu['year'] ?? null,
                    ];
                }
            }

            // Create Astrologer
            $astrologer = Astrologer::create([
                'user_id' => $user->id,
                'name' => trim($this->first_name . ' ' . $this->last_name),
                'experience' => $this->experience,
                'duration' => $this->duration,
                'rate' => $this->rate,
                'kyc_status' => $this->kyc_status,
                'online_status' => $this->online_status,
                'is_active' => $this->is_active,
                'aadhar_number' => $this->aadhar_number,
                'pan_number' => $this->pan_number,
                'education' => $educationData,
            ]);

            // Upload files using Spatie Media Library
            if ($this->photo) {
                $astrologer->addMedia($this->photo->getRealPath())
                    ->usingFileName($this->photo->getClientOriginalName())
                    ->toMediaCollection('photo');
            }

            if ($this->aadhar_document) {
                $astrologer->addMedia($this->aadhar_document->getRealPath())
                    ->usingFileName($this->aadhar_document->getClientOriginalName())
                    ->toMediaCollection('aadhar_document');
            }

            if ($this->pan_document) {
                $astrologer->addMedia($this->pan_document->getRealPath())
                    ->usingFileName($this->pan_document->getClientOriginalName())
                    ->toMediaCollection('pan_document');
            }

            // Upload education documents
            foreach ($this->education as $edu) {
                if (isset($edu['document']) && $edu['document']) {
                    $astrologer->addMedia($edu['document']->getRealPath())
                        ->usingFileName($edu['document']->getClientOriginalName())
                        ->toMediaCollection('education_documents');
                }
            }

            // Attach Languages
            if (!empty($this->languages)) {
                $astrologer->languages()->attach($this->languages);
            }

            // Attach Skills
            if (!empty($this->skills)) {
                $astrologer->skills()->attach($this->skills);
            }

            // Save Availabilities
            foreach ($this->availabilities as $row) {
                if (!empty($row['day']) && !empty($row['slots'])) {
                    foreach ($row['slots'] as $slot) {
                        $astrologer->availabilities()->create([
                            'day' => $row['day'],
                            'from_time' => $slot['from'],
                            'to_time' => $slot['to'],
                        ]);
                    }
                }
            }

            // Show success message
            session()->flash('success', 'Astrologer created successfully!');

            // Redirect to list
            return $this->redirect(route('astrologers.list'), navigate: true);

        } catch (\Exception $e) {
            // Show user-friendly error message
            if (str_contains($e->getMessage(), 'Duplicate entry') && str_contains($e->getMessage(), 'email')) {
                $this->addError('email', 'This email address is already registered.');
                $this->currentStep = 1; // Go back to step 1 where email is
            } else {
                $this->toast('Error', 'Failed to create astrologer: ' . $e->getMessage(), 'error');
            }
            Log::error('Astrologer creation failed: ' . $e->getMessage(), [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /* =============================== TOAST HELPER ================================*/

    protected function toast(string $title, string $message, string $type = 'info'): void
    {
        $this->dispatch('toast', [
            'title' => $title,
            'message' => $message,
            'type' => $type,
        ]);
    }

    /* =============================== RENDER ================================*/

    public function render()
    {
        return view('livewire.astrologer-management.create-astrologer', [
            'languageOptions' => Language::active()->ordered()->get(),
            'skillOptions' => Skill::active()->ordered()->get(),
        ]);
    }
}
