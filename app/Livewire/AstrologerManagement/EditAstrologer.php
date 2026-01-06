<?php

namespace App\Livewire\AstrologerManagement;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Astrologer;
use App\Models\Language;
use App\Models\Skill;
use App\Traits\WithSweetAlert;

class EditAstrologer extends Component
{
    use WithSweetAlert, WithFileUploads;

    /* =========================
       CORE MODEL
    ==========================*/
    public Astrologer $astrologer;

    /* =========================
       ACCOUNT TAB
    ==========================*/
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $mobile_no = '';

    /* =========================
       PROFILE TAB
    ==========================*/
    public $experience = 0;
    public $rate = 0;
    public $languages = [];
    public $kyc_status = 'pending';
    public $online_status = 'offline';

    /* =========================
       AVAILABILITY (UI SOURCE)
    ==========================*/
    public $availabilities = [];


    /* =========================
       SKILLS TAB
    ==========================*/
    public $skills = [];
    public $education = [];

    /* =========================
       KYC TAB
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
    public function mount(Astrologer $astrologer)
    {
        $this->astrologer = $astrologer;

        if ($astrologer->user) {
            $this->first_name = $astrologer->user->first_name;
            $this->last_name  = $astrologer->user->last_name;
            $this->email      = $astrologer->user->email;
            $this->mobile_no  = $astrologer->user->mobile_no;
        }

        $this->experience = $astrologer->experience;
        $this->rate = $astrologer->rate;
        $this->languages = $astrologer->languages()->pluck('languages.id')->toArray();
        $this->skills = $astrologer->skills()->pluck('skills.id')->toArray();
        $this->education = $astrologer->education ?? [];

        $this->kyc_status = $astrologer->kyc_status;
        $this->online_status = $astrologer->online_status;

        $this->aadhar_number = $astrologer->aadhar_number;
        $this->pan_number = $astrologer->pan_number;

        $this->existingPhotoUrl = $astrologer->getFirstMediaUrl('photo');
        $this->existingAadharDocUrl = $astrologer->getFirstMediaUrl('aadhar_document');
        $this->existingPanDocUrl = $astrologer->getFirstMediaUrl('pan_document');

        // Load availabilities from mapping table
        $this->availabilities = $astrologer->availabilities()->get()->map(function($item) {
            return [
                'id' => $item->id,
                'day' => $item->day,
                'from' => $item->from_time,
                'to' => $item->to_time,
            ];
        })->toArray();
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
        ];
    }

    public function removeAvailabilityRow($index)
    {
        $row = $this->availabilities[$index];
        if (!empty($row['id'])) {
            \App\Models\AstrologerAvailability::find($row['id'])?->delete();
        }
        unset($this->availabilities[$index]);
        $this->availabilities = array_values($this->availabilities);
    }

    public function addSlot($rowIndex)
    {
        $row = $this->availabilities[$rowIndex];

        if ($row['from'] && $row['to']) {
            $this->availabilities[$rowIndex]['slots'][] = [
                'from' => $row['from'],
                'to'   => $row['to'],
            ];

            $this->availabilities[$rowIndex]['from'] = null;
            $this->availabilities[$rowIndex]['to'] = null;
        }
    }

    public function removeSlot($rowIndex, $slotIndex)
    {
        unset($this->availabilities[$rowIndex]['slots'][$slotIndex]);
        $this->availabilities[$rowIndex]['slots'] =
            array_values($this->availabilities[$rowIndex]['slots']);
    }

    /* =========================
       SYNC AVAILABILITY → DB
    ==========================*/
    protected function syncAvailabilities()
    {
        $days = [];
        $slots = [];

        foreach ($this->availabilities as $row) {
            if (!empty($row['day'])) {
                $days[] = $row['day'];
                $slots[$row['day']] = [
                    'list' => $row['slots'] ?? [],
                ];
            }
        }

        $this->availability_days = $days;
        $this->availability_slots = $slots;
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

        $this->astrologer->user?->update($data);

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
            'languages' => 'required|array|min:1',
            'languages.*' => 'exists:languages,id',
            'kyc_status' => 'required|in:approved,pending,rejected',
            'online_status' => 'required|in:online,offline',
        ]);

        $this->astrologer->update([
            'experience' => $data['experience'],
            'rate' => $data['rate'],
            'kyc_status' => $data['kyc_status'],
            'online_status' => $data['online_status'],
        ]);

        // Save availabilities
        foreach ($this->availabilities as $row) {
            if (!empty($row['day']) && !empty($row['from']) && !empty($row['to'])) {
                if (!empty($row['id'])) {
                    $availability = \App\Models\AstrologerAvailability::find($row['id']);
                    if ($availability) {
                        $availability->update([
                            'day' => $row['day'],
                            'from_time' => $row['from'],
                            'to_time' => $row['to'],
                        ]);
                    }
                } else {
                    $this->astrologer->availabilities()->create([
                        'day' => $row['day'],
                        'from_time' => $row['from'],
                        'to_time' => $row['to'],
                    ]);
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
