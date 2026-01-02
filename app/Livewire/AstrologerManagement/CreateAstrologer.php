<?php

namespace App\Livewire\AstrologerManagement;

use App\Models\Astrologer;
use App\Models\User;
use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateAstrologer extends Component
{
    use WithSweetAlert, WithFileUploads;

    public $first_name = '';
    public $last_name = '';
    public $email = '';
    public $mobile_no = '';
    public $password = '';
    public $experience = '';
    public $languages = [];
    public $rate = '';
    public $kyc_status = 'pending';
    public $online_status = 'offline';
    public $photo;

    protected function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'mobile_no' => 'required|digits:10',
            'password' => 'required|string|min:8',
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
                'email' => 'required|email|unique:users,email',
                'mobile_no' => 'required|digits:10',
                'password' => 'required|string|min:8',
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

    public function save()
    {
        $data = $this->validate();

        // Create user account first
        $user = User::create([
            'user_code' => 'AST' . now()->timestamp,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'] ?: '',
            'email' => $data['email'],
            'mobile_no' => $data['mobile_no'],
            'password' => Hash::make($data['password']),
            'status' => 'Y',
        ]);

        // Assign Astrologer role
        $user->assignRole('Astrologer');

        // Create astrologer profile
        $fullName = trim($data['first_name'] . ' ' . ($data['last_name'] ?: ''));
        $astrologer = Astrologer::create([
            'user_id' => $user->id,
            'name' => $fullName,
            'experience' => $data['experience'] ?: 0,
            'rate' => $data['rate'] ?: 0,
            'kyc_status' => $data['kyc_status'],
            'online_status' => $data['online_status'],
        ]);

        // Attach languages
        if (!empty($data['languages'])) {
            $astrologer->languages()->attach($data['languages']);
        }

        if ($this->photo) {
            $astrologer
                ->addMedia($this->photo->getRealPath())
                ->usingFileName($this->photo->getClientOriginalName())
                ->toMediaCollection('photo');
        }

        $this->toast('Created', 'Astrologer account created successfully.', 'success');
        return redirect()->route('astrologers.list');
    }

    public function render()
    {
        $languageOptions = \App\Models\Language::active()->ordered()->get();

        return view('livewire.astrologer-management.create-astrologer', [
            'languageOptions' => $languageOptions,
        ]);
    }
}
