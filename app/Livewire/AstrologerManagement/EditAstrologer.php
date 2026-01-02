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
    public $photo;
    public $existingPhotoUrl = '';

    public function mount($id)
    {
        $this->astrologerId = $id;
        $this->astrologer = Astrologer::with(['user', 'languages'])->findOrFail($id);
        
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
        $this->existingPhotoUrl = $this->astrologer->getFirstMediaUrl('photo') ?: '';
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
            $this->dispatch('moveToTab', 'profile-tab');
        } elseif ($currentTab === 'profile-tab') {
            $this->validate([
                'experience' => 'nullable|numeric|min:0',
                'languages' => 'required|array|min:1',
                'languages.*' => 'exists:languages,id',
                'rate' => 'nullable|numeric|min:0',
                'kyc_status' => 'required|in:approved,pending,rejected',
                'online_status' => 'required|in:online,offline',
            ]);
            $this->dispatch('moveToTab', 'photo-tab');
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
                'languages' => 'required|array|min:1',
                'languages.*' => 'exists:languages,id',
                'rate' => 'nullable|numeric|min:0',
                'kyc_status' => 'required|in:approved,pending,rejected',
                'online_status' => 'required|in:online,offline',
            ]);

            $this->astrologer->update([
                'experience' => $data['experience'] ?: 0,
                'rate' => $data['rate'] ?: 0,
                'kyc_status' => $data['kyc_status'],
                'online_status' => $data['online_status'],
            ]);

            $this->astrologer->languages()->sync($data['languages'] ?? []);

            $this->toast('Saved', 'Profile details saved successfully.', 'success');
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
        $this->astrologer->update([
            'name' => $fullName,
            'experience' => $data['experience'] ?: 0,
            'rate' => $data['rate'] ?: 0,
            'kyc_status' => $data['kyc_status'],
            'online_status' => $data['online_status'],
        ]);

        // Sync languages
        $this->astrologer->languages()->sync($data['languages'] ?? []);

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

        return view('livewire.astrologer-management.edit-astrologer', [
            'languageOptions' => $languageOptions,
        ]);
    }
}
