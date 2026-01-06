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
    /** Validation rules for Livewire compatibility */
    protected $rules = [
        'first_name' => 'required|string|max:255',
        'last_name' => 'nullable|string|max:255',
        'email' => 'required|email|unique:users,email',
        'mobile_no' => 'required|digits:10',
        'password' => 'required|min:8',
        'experience' => 'nullable|integer|min:0',
        'rate' => 'nullable|numeric|min:0',
        'languages' => 'required|array|min:1',
        'skills' => 'nullable|array',
        'education' => 'nullable|array',
        'kyc_status' => 'required|in:pending,approved,rejected',
        'online_status' => 'required|in:offline,online',
        'aadhar_number' => 'nullable|digits:12',
        'pan_number' => 'nullable|string|max:10',
        'aadhar_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'pan_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        'photo' => 'nullable|image|max:5120',
        'availabilities' => 'nullable|array',
        'availabilities.*.day' => 'required_with:availabilities.*.from,availabilities.*.to|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday',
        'availabilities.*.from' => 'required_with:availabilities.*.day,availabilities.*.to',
        'availabilities.*.to' => 'required_with:availabilities.*.day,availabilities.*.from',
    ];
    use WithFileUploads, WithSweetAlert;

    /** Step Control */
    public $currentStep = 1;
    public $totalSteps = 5;

    /** Availability UI */
    public $availabilities = [];

    /** Account */
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $mobile_no = '';
    public $password = '';

    /** Profile */
    public $experience = '';
    public $rate = '';
    public $languages = [];
    public $kyc_status = 'pending';
    public $online_status = 'offline';

    /** Skills & Education */
    public $skills = [];
    public $education = [];

    /** KYC */
    public $aadhar_number = '';
    public $pan_number = '';
    public $aadhar_document;
    public $pan_document;

    /** Photo */
    public $photo;

    /* ================= MOUNT ================= */

    public function mount()
    {
        $this->education = [
            ['degree' => '', 'institution' => '', 'year' => '', 'document' => null],
        ];

        $this->availabilities = [];
    }

    /* ================= AVAILABILITY UI ================= */

    public function addAvailabilityRow()
    {
        $this->availabilities[] = [
            'id' => null,
            'day' => '',
            'from' => null,
            'to' => null,
        ];
    }

    public function removeAvailabilityRow($index)
    {
        unset($this->availabilities[$index]);
        $this->availabilities = array_values($this->availabilities);
    }

    public function addSlot($index)
    {
        // No slot logic needed, handled by availabilities rows
    }

    public function removeSlot($rowIndex, $slotIndex)
    {
        // No slot logic needed
    }

    public function syncAvailabilitiesToBackend()
    {
        // No sync needed
    }

    /* ================= STEP NAVIGATION ================= */

    protected function stepRules()
    {
        return match ($this->currentStep) {
            1 => [
                'first_name' => 'required|string|max:255',
                'email'      => 'required|email|unique:users,email',
                'mobile_no'  => 'required|digits:10',
                'password'   => 'required|min:8',
            ],
            2 => [
                'languages' => 'required|array|min:1',
            ],
            default => [],
        };
    }

    public function nextStep()
    {
        $this->validate($this->stepRules());
        $this->currentStep++;
    }

    public function prevStep()
    {
        $this->currentStep--;
    }

    /* ================= EDUCATION ================= */

    public function addEducation()
    {
        $this->education[] = [
            'degree' => '',
            'institution' => '',
            'year' => '',
            'document' => null
        ];
    }

    public function removeEducation($index)
    {
        unset($this->education[$index]);
        $this->education = array_values($this->education);
    }

    /* ================= SAVE ================= */

    public function save()
    {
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

        $astrologer = Astrologer::create([
            'user_id' => $user->id,
            'name' => trim($this->first_name . ' ' . $this->last_name),
        ]);

        // Save availabilities
        foreach ($this->availabilities as $row) {
            if (!empty($row['day']) && !empty($row['from']) && !empty($row['to'])) {
                $astrologer->availabilities()->create([
                    'day' => $row['day'],
                    'from_time' => $row['from'],
                    'to_time' => $row['to'],
                ]);
            }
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
