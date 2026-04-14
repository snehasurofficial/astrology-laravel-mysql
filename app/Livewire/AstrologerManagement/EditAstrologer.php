<?php

namespace App\Livewire\AstrologerManagement;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Astrologer;
use App\Models\Language;
use App\Models\Skill;
use App\Models\AstrologerAvailability;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Log;

class EditAstrologer extends Component
{
    use WithSweetAlert, WithFileUploads;

    /* =========================
       STEP MANAGEMENT
    ==========================*/
    public int $currentStep = 1;
    public int $totalSteps = 5;

    /* =========================
       CORE MODEL
    ==========================*/
    public Astrologer $astrologer;

    /* =========================
       ACCOUNT TAB (STEP 1)
    ==========================*/
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $mobile_no = '';
    public $is_active = true;

    /* =========================
       PROFILE TAB (STEP 2)
    ==========================*/
    public $experience = 0;
    public $rate = 0;
    public $duration = 30;
    public $languages = [];
    public $kyc_status = 'pending';
    public $online_status = 'offline';

    /* =========================
       AVAILABILITY (UI SOURCE)
    ==========================*/
    public $availabilities = [];


    /* =========================
       SKILLS TAB (STEP 3)
    ==========================*/
    public $skills = [];
    public $education = [];

    /* =========================
       KYC TAB (STEP 4)
    ==========================*/
    public $aadhar_number;
    public $pan_number;
    public $aadhar_document;
    public $pan_document;

    public $existingAadharDocUrl;
    public $existingPanDocUrl;

    /* =========================
       PHOTO TAB
    ==========================*/
    public $photo;
    public $existingPhotoUrl;

    /* =========================
       MOUNT
    ==========================*/
    public function mount($astrologer)
    {
        // Handle both ID and model
        if (is_numeric($astrologer)) {
            $astrologer = Astrologer::findOrFail($astrologer);
        }

        $this->astrologer = $astrologer;

        if ($astrologer->user) {
            $this->first_name = $astrologer->user->first_name ?? '';
            $this->last_name  = $astrologer->user->last_name ?? '';
            $this->email      = $astrologer->user->email ?? '';
            $this->mobile_no  = $astrologer->user->mobile_no ?? '';
        }

        $this->experience = $astrologer->experience ?? 0;
        $this->rate = $astrologer->rate ?? 0;
        $this->duration = $astrologer->duration ?? 30;
        $this->languages = $astrologer->languages()->pluck('languages.id')->toArray();
        $this->skills = $astrologer->skills()->pluck('skills.id')->toArray();
        $this->education = $astrologer->education ?? [];

        $this->kyc_status = $astrologer->kyc_status ?? 'pending';
        $this->online_status = $astrologer->online_status ?? 'offline';
        $this->is_active = $astrologer->is_active ?? true;

        $this->aadhar_number = $astrologer->aadhar_number;
        $this->pan_number = $astrologer->pan_number;

        $this->existingPhotoUrl = $astrologer->getFirstMediaUrl('photo');
        $this->existingAadharDocUrl = $astrologer->getFirstMediaUrl('aadhar_document');
        $this->existingPanDocUrl = $astrologer->getFirstMediaUrl('pan_document');

        // Load availabilities from mapping table
        $dbAvailabilities = $astrologer->availabilities()->get();

        // Group by day to create slots
        $grouped = [];
        foreach ($dbAvailabilities as $item) {
            if (!isset($grouped[$item->day])) {
                $grouped[$item->day] = [
                    'id' => null,
                    'day' => $item->day,
                    'from' => null,
                    'to' => null,
                    'slots' => [],
                ];
            }
            $grouped[$item->day]['slots'][] = [
                'id' => $item->id,
                'from' => $item->from_time,
                'to' => $item->to_time,
            ];
        }

        $this->availabilities = array_values($grouped);
    }

    /* =========================
       AVAILABILITY UI METHODS
    ==========================*/
    public function addAvailabilityRow()
    {
        $this->availabilities[] = [
            'id' => null,
            'day' => '',
            'from' => null,
            'to' => null,
            'slots' => [],
        ];
    }

    public function removeAvailabilityRow($index)
    {
        $row = $this->availabilities[$index];

        // Delete all slots for this day from database
        if (!empty($row['slots'])) {
            foreach ($row['slots'] as $slot) {
                if (!empty($slot['id'])) {
                    AstrologerAvailability::find($slot['id'])?->delete();
                }
            }
        }

        unset($this->availabilities[$index]);
        $this->availabilities = array_values($this->availabilities);

        $this->toast('Success', 'Availability removed', 'success');
    }

    public function addSlot($rowIndex)
    {
        if (!isset($this->availabilities[$rowIndex])) {
            return;
        }

        $row = $this->availabilities[$rowIndex];

        // Validate that day, from, and to are filled
        if (empty($row['day']) || empty($row['from']) || empty($row['to'])) {
            $this->toast('Error', 'Please fill day, from time and to time before adding a slot', 'error');
            return;
        }

        // Initialize slots array if not exists
        if (!isset($this->availabilities[$rowIndex]['slots'])) {
            $this->availabilities[$rowIndex]['slots'] = [];
        }

        // Add the slot
        $this->availabilities[$rowIndex]['slots'][] = [
            'id' => null,
            'from' => $row['from'],
            'to' => $row['to'],
        ];

        // Clear the from/to fields for next slot entry
        $this->availabilities[$rowIndex]['from'] = null;
        $this->availabilities[$rowIndex]['to'] = null;

        $this->toast('Success', 'Slot added successfully', 'success');
    }

    public function removeSlot($rowIndex, $slotIndex)
    {
        if (isset($this->availabilities[$rowIndex]['slots'][$slotIndex])) {
            $slot = $this->availabilities[$rowIndex]['slots'][$slotIndex];

            // Delete from database if it has an ID
            if (!empty($slot['id'])) {
                AstrologerAvailability::find($slot['id'])?->delete();
            }

            unset($this->availabilities[$rowIndex]['slots'][$slotIndex]);
            $this->availabilities[$rowIndex]['slots'] = array_values($this->availabilities[$rowIndex]['slots']);

            $this->toast('Success', 'Slot removed', 'success');
        }
    }

    /* =========================
       SAVE TAB ROUTER
    ==========================*/
    public function saveTab(string $tab)
    {
        match ($tab) {
            'account-tab' => $this->saveAccount(),
            'profile-tab' => $this->saveProfile(),
            'skills-tab'  => $this->saveSkills(),
            'kyc-tab'     => $this->saveKyc(),
            'photo-tab'   => $this->savePhoto(),
            default       => null,
        };
    }

    /* =========================
       LEGACY SAVE METHOD (for cached browser components)
       This is a temporary workaround - will be removed once browser caches are cleared
    ==========================*/
    public function save()
    {
        // Default to saving the photo tab (last tab with "Save All & Exit")
        $this->savePhoto();
    }

    /* =========================
       VALIDATE AND MOVE TO NEXT TAB
    ==========================*/
    public function validateAndNext(string $currentTab)
    {
        // Map tab names to step numbers for backward compatibility with blade
        $stepMap = [
            'account-tab' => 1,
            'profile-tab' => 2,
            'skills-tab' => 3,
            'kyc-tab' => 4,
            'photo-tab' => 5,
        ];

        $currentStepNum = $stepMap[$currentTab] ?? $this->currentStep;

        if ($currentStepNum < $this->totalSteps) {
            $this->currentStep = $currentStepNum + 1;
        }
    }

    /* =========================
       STEP NAVIGATION METHODS
    ==========================*/
    public function nextStep(): void
    {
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
        if ($step >= 1 && $step <= $this->totalSteps) {
            $this->currentStep = $step;
        }
    }

    /* =========================
       ACCOUNT SAVE
    ==========================*/
    protected function saveAccount()
    {
        $data = $this->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'nullable|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $this->astrologer->user_id,
            'mobile_no'  => 'required|digits:10',
        ]);

        $user = $this->astrologer->user;
        if ($user) {
            $user->update($data);
            // Assign or sync 'Astrologer' role
            if ($user->roles()->count() === 0) {
                $user->assignRole('Astrologer');
            } else {
                $user->syncRoles(['Astrologer']);
            }
        }

        $this->astrologer->update([
            'name' => trim($data['first_name'] . ' ' . $data['last_name']),
        ]);

        $this->toast('Saved', 'Account details saved.', 'success');
    }

    /* =========================
       PROFILE SAVE
    ==========================*/
    protected function saveProfile()
    {
        $data = $this->validate([
            'experience' => 'nullable|numeric|min:0',
            'rate' => 'nullable|numeric|min:0',
            'duration' => 'required|integer|in:15,30,60',
            'languages' => 'required|array|min:1',
            'languages.*' => 'exists:languages,id',
            'kyc_status' => 'required|in:approved,pending,rejected',
            'online_status' => 'required|in:online,offline',
            'is_active' => 'boolean',
        ]);

        $this->astrologer->update([
            'experience' => $data['experience'],
            'rate' => $data['rate'],
            'duration' => $data['duration'],
            'kyc_status' => $data['kyc_status'],
            'online_status' => $data['online_status'],
            'is_active' => $this->is_active,
        ]);

        // Save availabilities with slots
        foreach ($this->availabilities as $row) {
            if (!empty($row['day']) && !empty($row['slots'])) {
                foreach ($row['slots'] as $slot) {
                    if (!empty($slot['id'])) {
                        // Update existing slot
                        $availability = AstrologerAvailability::find($slot['id']);
                        if ($availability) {
                            $availability->update([
                                'day' => $row['day'],
                                'from_time' => $slot['from'],
                                'to_time' => $slot['to'],
                            ]);
                        }
                    } else {
                        // Create new slot
                        $this->astrologer->availabilities()->create([
                            'day' => $row['day'],
                            'from_time' => $slot['from'],
                            'to_time' => $slot['to'],
                        ]);
                    }
                }
            }
        }

        $this->astrologer->languages()->sync($data['languages']);

        $this->toast('Saved', 'Profile updated.', 'success');
    }

    /* =========================
       SKILLS SAVE
    ==========================*/
    protected function saveSkills()
    {
        $data = $this->validate([
            'skills' => 'nullable|array',
            'skills.*' => 'exists:skills,id',
            'education' => 'nullable|array',
        ]);

        $this->astrologer->skills()->sync($data['skills'] ?? []);
        $this->astrologer->update(['education' => $this->education ?? []]);

        $this->toast('Saved', 'Skills & education saved.', 'success');
    }

    /* =========================
       KYC SAVE
    ==========================*/
    protected function saveKyc()
    {
        $this->validate([
            'aadhar_number' => 'nullable|digits:12',
            'pan_number' => 'nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/',
            'aadhar_document' => 'nullable|file|max:5120',
            'pan_document' => 'nullable|file|max:5120',
        ]);

        $this->astrologer->update([
            'aadhar_number' => $this->aadhar_number,
            'pan_number' => $this->pan_number,
        ]);

        if ($this->aadhar_document) {
            $this->astrologer->clearMediaCollection('aadhar_document');
            $this->astrologer->addMedia($this->aadhar_document)->toMediaCollection('aadhar_document');
        }

        if ($this->pan_document) {
            $this->astrologer->clearMediaCollection('pan_document');
            $this->astrologer->addMedia($this->pan_document)->toMediaCollection('pan_document');
        }

        $this->toast('Saved', 'KYC details saved.', 'success');
    }

    /* =========================
       PHOTO SAVE
    ==========================*/
    protected function savePhoto()
    {
        $this->validate(['photo' => 'nullable|image|max:5120']);

        if ($this->photo) {
            $this->astrologer->clearMediaCollection('photo');
            $this->astrologer->addMedia($this->photo)->toMediaCollection('photo');
        }

        $this->toast('Saved', 'Photo updated.', 'success');
    }

    /* =========================
       RENDER
    ==========================*/
    public function render()
    {
        return view('livewire.astrologer-management.edit-astrologer', [
            'languageOptions' => Language::active()->ordered()->get(),
            'skillOptions' => Skill::active()->ordered()->get(),
        ]);
    }
}
