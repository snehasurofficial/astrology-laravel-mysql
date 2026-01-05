<?php

namespace App\Livewire\AstrologerManagement;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Astrologer;
use App\Traits\WithSweetAlert;

class EditAstrologer extends Component
{
    use WithSweetAlert, WithFileUploads;

    public $astrologerId;
    public $astrologer;
    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $mobile_no = '';
    public $kyc_status;
    public $online_status;
    public $rate;
    public $experience;
    public $languages = [];
    public $skills = [];
    public $education = [];
    public $availability_date = '';
    public $availability_time_from = '';
    public $availability_time_to = '';
    public $photo;
    public $existingPhotoUrl = '';
    
    // KYC Fields
    public $aadhar_number = '';
    public $pan_number = '';
    public $aadhar_document;
    public $pan_document;
    public $existingAadharDocUrl = '';
    public $existingPanDocUrl = '';

    public function mount($id)
    {
        $this->astrologerId = $id;
        $this->astrologer = Astrologer::with(['user', 'languages', 'skills'])->findOrFail($id);
        
        if ($this->astrologer->user) {
            $this->first_name = $this->astrologer->user->first_name;
            $this->last_name = $this->astrologer->user->last_name;
            $this->email = $this->astrologer->user->email;
            $this->mobile_no = $this->astrologer->user->mobile_no;
        }
        
        $this->kyc_status = $this->astrologer->kyc_status;
        $this->online_status = $this->astrologer->online_status;
        $this->rate = $this->astrologer->rate;
        $this->experience = $this->astrologer->experience;
        $this->languages = $this->astrologer->languages->pluck('id')->toArray();
        $this->skills = $this->astrologer->skills->pluck('id')->toArray();
        
        // Load education data - ensure it's an array
        $educationData = $this->astrologer->education;
        if (is_array($educationData) && count($educationData) > 0) {
            $this->education = $educationData;
        } else {
            $this->education = [['degree' => '', 'institution' => '', 'year' => '', 'document' => null]];
        }
        
        $this->availability_date = $this->astrologer->availability_date ?: '';
        $this->availability_time_from = $this->astrologer->availability_time_from ?: '';
        $this->availability_time_to = $this->astrologer->availability_time_to ?: '';
        $this->existingPhotoUrl = $this->astrologer->getFirstMediaUrl('photo') ?: '';
        
        // Load KYC data
        $this->aadhar_number = $this->astrologer->aadhar_number ?: '';
        $this->pan_number = $this->astrologer->pan_number ?: '';
        $this->existingAadharDocUrl = $this->astrologer->getFirstMediaUrl('aadhar_document') ?: '';
        $this->existingPanDocUrl = $this->astrologer->getFirstMediaUrl('pan_document') ?: '';
    }

    public function addEducation()
    {
        $this->education[] = ['degree' => '', 'institution' => '', 'year' => '', 'document' => null];
    }

    public function removeEducation($index)
    {
        unset($this->education[$index]);
        $this->education = array_values($this->education);
    }

    protected function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->astrologer->user_id,
            'mobile_no' => 'required|digits:10',
            'experience' => 'nullable|numeric|min:0',
            'languages' => 'required|array|min:1',
            'languages.*' => 'exists:languages,id',
            'skills' => 'nullable|array',
            'skills.*' => 'exists:skills,id',
            'education' => 'nullable|array',
            'education.*.degree' => 'nullable|string|max:255',
            'education.*.institution' => 'nullable|string|max:255',
            'education.*.year' => 'nullable|string|max:4',
            'education.*.document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'availability_date' => 'nullable|date',
            'availability_time_from' => 'nullable|date_format:H:i',
            'availability_time_to' => 'nullable|date_format:H:i|after:availability_time_from',
            'rate' => 'nullable|numeric|min:0',
            'kyc_status' => 'required|in:approved,pending,rejected',
            'online_status' => 'required|in:online,offline',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ];
    }

    public function validateAndNext($currentTab)
    {
        if ($currentTab === 'account-tab') {
            $this->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'nullable|string|max:255',
                'email' => 'required|email|unique:users,email,' . $this->astrologer->user_id,
                'mobile_no' => 'required|digits:10',
            ]);
            $this->dispatch('move-to-tab', 'profile-tab');
        } elseif ($currentTab === 'profile-tab') {
            $this->validate([
                'experience' => 'nullable|numeric|min:0',
                'rate' => 'nullable|numeric|min:0',
                'languages' => 'required|array|min:1',
                'languages.*' => 'exists:languages,id',
                'availability_date' => 'nullable|date',
                'availability_time_from' => 'nullable|date_format:H:i',
                'availability_time_to' => 'nullable|date_format:H:i|after:availability_time_from',
                'kyc_status' => 'required|in:approved,pending,rejected',
                'online_status' => 'required|in:online,offline',
            ]);
            $this->dispatch('move-to-tab', 'skills-tab');
        } elseif ($currentTab === 'skills-tab') {
            $this->validate([
                'skills' => 'nullable|array',
                'skills.*' => 'exists:skills,id',
                'education' => 'nullable|array',
                'education.*.degree' => 'nullable|string|max:255',
                'education.*.institution' => 'nullable|string|max:255',
                'education.*.year' => 'nullable|string|max:4',
            ]);
            $this->dispatch('move-to-tab', 'kyc-tab');
        } elseif ($currentTab === 'kyc-tab') {
            $this->validate([
                'aadhar_number' => 'nullable|digits:12',
                'pan_number' => ['nullable', 'regex:/^[A-Z]{5}[0-9]{4}[A-Z]$/i'],
                'aadhar_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'pan_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);
            $this->dispatch('move-to-tab', 'photo-tab');
        }
    }

    public function saveTab($tab)
    {
        if ($tab === 'account-tab') {
            $data = $this->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'nullable|string|max:255',
                'email' => 'required|email|unique:users,email,' . $this->astrologer->user_id,
                'mobile_no' => 'required|digits:10',
            ]);

            if ($this->astrologer->user) {
                $this->astrologer->user->update([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'mobile_no' => $data['mobile_no'],
                ]);

                $fullName = trim($data['first_name'] . ' ' . ($data['last_name'] ?: ''));
                $this->astrologer->update(['name' => $fullName]);
            }

            $this->toast('Saved', 'Account details saved successfully.', 'success');
        } elseif ($tab === 'profile-tab') {
            $data = $this->validate([
                'experience' => 'nullable|numeric|min:0',
                'rate' => 'nullable|numeric|min:0',
                'languages' => 'required|array|min:1',
                'languages.*' => 'exists:languages,id',
                'availability_date' => 'nullable|date',
                'availability_time_from' => 'nullable|date_format:H:i',
                'availability_time_to' => 'nullable|date_format:H:i|after:availability_time_from',
                'kyc_status' => 'required|in:approved,pending,rejected',
                'online_status' => 'required|in:online,offline',
            ]);

            $this->astrologer->update([
                'experience' => $data['experience'] ?: 0,
                'rate' => $data['rate'] ?: 0,
                'availability_date' => $data['availability_date'] ?: null,
                'availability_time_from' => $data['availability_time_from'] ?: null,
                'availability_time_to' => $data['availability_time_to'] ?: null,
                'kyc_status' => $data['kyc_status'],
                'online_status' => $data['online_status'],
            ]);

            $this->astrologer->languages()->sync($data['languages'] ?? []);

            $this->toast('Saved', 'Profile details saved successfully.', 'success');
        } elseif ($tab === 'skills-tab') {
            $data = $this->validate([
                'skills' => 'nullable|array',
                'skills.*' => 'exists:skills,id',
                'education' => 'nullable|array',
                'education.*.degree' => 'nullable|string|max:255',
                'education.*.institution' => 'nullable|string|max:255',
                'education.*.year' => 'nullable|string|max:4',
            ]);

            $this->astrologer->skills()->sync($data['skills'] ?? []);

            // Process education with documents
            $educationData = [];
            foreach ($this->education as $edu) {
                if (!empty($edu['degree'])) {
                    $eduEntry = [
                        'degree' => $edu['degree'],
                        'institution' => $edu['institution'] ?? '',
                        'year' => $edu['year'] ?? '',
                    ];
                    
                    // Check if document is new upload or existing URL
                    if (isset($edu['document'])) {
                        if (is_object($edu['document'])) {
                            // New file upload
                            $path = $edu['document']->store('education-documents', 'public');
                            $eduEntry['document'] = asset('storage/' . $path);
                        } elseif (is_string($edu['document'])) {
                            // Existing URL
                            $eduEntry['document'] = $edu['document'];
                        }
                    }
                    
                    $educationData[] = $eduEntry;
                }
            }

            $this->astrologer->update([
                'education' => $educationData,
            ]);

            $this->toast('Saved', 'Skills & education saved successfully.', 'success');
        } elseif ($tab === 'kyc-tab') {
            $data = $this->validate([
                'aadhar_number' => 'nullable|digits:12',
                'pan_number' => 'nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
                'aadhar_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'pan_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);

            $this->astrologer->update([
                'aadhar_number' => $data['aadhar_number'],
                'pan_number' => $data['pan_number'],
            ]);

            // Handle Aadhar document upload
            if ($this->aadhar_document) {
                if ($this->astrologer->getFirstMedia('aadhar_document')) {
                    $this->astrologer->clearMediaCollection('aadhar_document');
                }

                $this->astrologer
                    ->addMedia($this->aadhar_document->getRealPath())
                    ->usingFileName($this->aadhar_document->getClientOriginalName())
                    ->toMediaCollection('aadhar_document');

                $this->existingAadharDocUrl = $this->astrologer->getFirstMediaUrl('aadhar_document');
            }

            // Handle PAN document upload
            if ($this->pan_document) {
                if ($this->astrologer->getFirstMedia('pan_document')) {
                    $this->astrologer->clearMediaCollection('pan_document');
                }

                $this->astrologer
                    ->addMedia($this->pan_document->getRealPath())
                    ->usingFileName($this->pan_document->getClientOriginalName())
                    ->toMediaCollection('pan_document');

                $this->existingPanDocUrl = $this->astrologer->getFirstMediaUrl('pan_document');
            }

            $this->toast('Saved', 'KYC details saved successfully.', 'success');
        } elseif ($tab === 'photo-tab') {
            $this->validate([
                'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            if ($this->photo) {
                if ($this->astrologer->getFirstMedia('photo')) {
                    $this->astrologer->clearMediaCollection('photo');
                }

                $this->astrologer
                    ->addMedia($this->photo->getRealPath())
                    ->usingFileName($this->photo->getClientOriginalName())
                    ->toMediaCollection('photo');

                $this->existingPhotoUrl = $this->astrologer->getFirstMediaUrl('photo');
                $this->toast('Saved', 'Photo updated successfully.', 'success');
            } else {
                $this->toast('Info', 'No changes to save.', 'info');
            }
        }
    }

    public function save()
    {
        $data = $this->validate();

        // Update user account
        if ($this->astrologer->user) {
            $this->astrologer->user->update([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'mobile_no' => $data['mobile_no'],
            ]);
        }

        // Update astrologer profile
        $fullName = trim($data['first_name'] . ' ' . ($data['last_name'] ?: ''));
        
        // Process education with documents
        $educationData = [];
        foreach ($this->education as $edu) {
            if (!empty($edu['degree'])) {
                $eduEntry = [
                    'degree' => $edu['degree'],
                    'institution' => $edu['institution'] ?? '',
                    'year' => $edu['year'] ?? '',
                ];
                
                // Check if document is new upload or existing URL
                if (isset($edu['document'])) {
                    if (is_object($edu['document'])) {
                        // New file upload
                        $path = $edu['document']->store('education-documents', 'public');
                        $eduEntry['document'] = asset('storage/' . $path);
                    } elseif (is_string($edu['document'])) {
                        // Existing URL
                        $eduEntry['document'] = $edu['document'];
                    }
                }
                
                $educationData[] = $eduEntry;
            }
        }
        
        $this->astrologer->update([
            'name' => $fullName,
            'experience' => $data['experience'] ?: 0,
            'rate' => $data['rate'] ?: 0,
            'availability_date' => $data['availability_date'] ?: null,
            'availability_time_from' => $data['availability_time_from'] ?: null,
            'availability_time_to' => $data['availability_time_to'] ?: null,
            'kyc_status' => $data['kyc_status'],
            'online_status' => $data['online_status'],
            'education' => $educationData,
        ]);

        // Sync languages and skills
        $this->astrologer->languages()->sync($data['languages'] ?? []);
        $this->astrologer->skills()->sync($data['skills'] ?? []);

        // Handle photo upload
        if ($this->photo) {
            if ($this->astrologer->getFirstMedia('photo')) {
                $this->astrologer->clearMediaCollection('photo');
            }

            $this->astrologer
                ->addMedia($this->photo->getRealPath())
                ->usingFileName($this->photo->getClientOriginalName())
                ->toMediaCollection('photo');

            $this->existingPhotoUrl = $this->astrologer->getFirstMediaUrl('photo');
        }

        $this->toast('Updated', 'Astrologer updated successfully.', 'success');
        return redirect()->route('astrologers.list');
    }

    public function render()
    {
        $languageOptions = \App\Models\Language::active()->ordered()->get();
        $skillOptions = \App\Models\Skill::active()->ordered()->get();

        return view('livewire.astrologer-management.edit-astrologer', [
            'languageOptions' => $languageOptions,
            'skillOptions' => $skillOptions,
        ]);
    }
}
