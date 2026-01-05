<?php

namespace App\Livewire\AstrologerManagement;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Astrologer;
use App\Models\Language;
use App\Models\Skill;
use App\Traits\WithSweetAlert;

class CreateAstrologer extends Component
{
    use WithFileUploads, WithSweetAlert;

    /** Step Control */
    public $currentStep = 1;
    public $totalSteps = 5;

    // Account
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $mobile_no = '';
    public $password = '';

    // Profile
    public $experience = '';
    public $rate = '';
    public $languages = [];
    public $availability_date = '';
    public $availability_time_from = '';
    public $availability_time_to = '';
    public $kyc_status = 'pending';
    public $online_status = 'offline';

    // Skills & Education
    public $skills = [];
    public $education = [];

    // KYC
    public $aadhar_number = '';
    public $pan_number = '';
    public $aadhar_document;
    public $pan_document;

    // Photo
    public $photo;

    public function mount()
    {
        $this->education = [
            ['degree' => '', 'institution' => '', 'year' => '', 'document' => null],
        ];
    }

    /* ---------------- STEP VALIDATION ---------------- */

    protected function stepRules()
    {
        return match ($this->currentStep) {
            1 => [
                'first_name' => 'required|string|max:255',
                'last_name'  => 'nullable|string|max:255',
                'email'      => 'required|email|unique:users,email',
                'mobile_no'  => 'required|digits:10',
                'password'   => 'required|min:8',
            ],
            2 => [
                'experience' => 'nullable|numeric|min:0',
                'rate'       => 'nullable|numeric|min:0',
                'languages'  => 'required|array|min:1',
                'languages.*'=> 'exists:languages,id',
                'availability_date' => 'nullable|date',
                'availability_time_from' => 'nullable|date_format:H:i',
                'availability_time_to'   => 'nullable|date_format:H:i|after:availability_time_from',
                'kyc_status' => 'required|in:approved,pending,rejected',
                'online_status' => 'required|in:online,offline',
            ],
            3 => [
                'skills' => 'nullable|array',
                'skills.*' => 'exists:skills,id',
                'education.*.degree' => 'nullable|string|max:255',
                'education.*.institution' => 'nullable|string|max:255',
                'education.*.year' => 'nullable|string|max:4',
            ],
            4 => [
                'aadhar_number' => 'nullable|digits:12',
                'pan_number' => ['nullable', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/i'],
                'aadhar_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'pan_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ],
            5 => [
                'photo' => 'nullable|image|max:5120',
            ],
        };
    }

    public function nextStep()
    {
        try {
            $this->validate($this->stepRules());

            if ($this->currentStep < $this->totalSteps) {
                $this->currentStep++;
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Validation failed - errors will be displayed automatically
            throw $e;
        }
    }

    public function prevStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    /* ---------------- EDUCATION ---------------- */

    public function addEducation()
    {
        $this->education[] = ['degree' => '', 'institution' => '', 'year' => '', 'document' => null];
    }

    public function removeEducation($index)
    {
        unset($this->education[$index]);
        $this->education = array_values($this->education);
    }

    /* ---------------- SAVE ---------------- */

    public function save()
    {
        $this->validate($this->stepRules());

        $user = User::create([
            'user_code' => 'AST' . now()->timestamp,
            'first_name'=> $this->first_name,
            'last_name' => $this->last_name ?? '',
            'email'     => $this->email,
            'mobile_no' => $this->mobile_no,
            'password'  => Hash::make($this->password),
            'status'    => 'Y',
        ]);

        $user->assignRole('Astrologer');

        // Process education documents
        $educationData = [];
        foreach ($this->education as $edu) {
            if (!empty($edu['degree'])) {
                $eduEntry = [
                    'degree' => $edu['degree'],
                    'institution' => $edu['institution'] ?? '',
                    'year' => $edu['year'] ?? '',
                ];
                
                // Upload document if present
                if (isset($edu['document']) && $edu['document']) {
                    $path = $edu['document']->store('education-documents', 'public');
                    $eduEntry['document'] = asset('storage/' . $path);
                }
                
                $educationData[] = $eduEntry;
            }
        }

        $astrologer = Astrologer::create([
            'user_id' => $user->id,
            'name' => trim($this->first_name.' '.$this->last_name),
            'experience' => $this->experience !== '' ? $this->experience : 0,
            'rate' => $this->rate !== '' ? $this->rate : 0,
            'kyc_status' => $this->kyc_status,
            'online_status' => $this->online_status,
            'education' => $educationData,
            'availability_date' => $this->availability_date ?: null,
            'availability_time_from' => $this->availability_time_from ?: null,
            'availability_time_to' => $this->availability_time_to ?: null,            'aadhar_number' => $this->aadhar_number ?: null,
            'pan_number' => $this->pan_number ?: null,        ]);

        $astrologer->languages()->sync($this->languages);
        $astrologer->skills()->sync($this->skills);

        // Upload Aadhar document
        if ($this->aadhar_document) {
            $astrologer
                ->addMedia($this->aadhar_document->getRealPath())
                ->usingFileName($this->aadhar_document->getClientOriginalName())
                ->toMediaCollection('aadhar_document');
        }

        // Upload PAN document
        if ($this->pan_document) {
            $astrologer
                ->addMedia($this->pan_document->getRealPath())
                ->usingFileName($this->pan_document->getClientOriginalName())
                ->toMediaCollection('pan_document');
        }

        // Upload photo
        if ($this->photo) {
            $astrologer
                ->addMedia($this->photo->getRealPath())
                ->usingFileName($this->photo->getClientOriginalName())
                ->toMediaCollection('photo');
        }

        $this->toast('Success', 'Astrologer created successfully', 'success');
        return redirect()->route('astrologers.list');
    }

    public function render()
    {
        return view('livewire.astrologer-management.create-astrologer', [
            'languageOptions' => Language::active()->ordered()->get(),
            'skillOptions'    => Skill::active()->ordered()->get(),
        ]);
    }
}
