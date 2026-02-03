<?php

namespace App\Livewire\Settings;

use App\Traits\WithSweetAlert;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class ChangePassword extends Component
{
    use WithSweetAlert;

    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected array $rules = [
        'current_password' => ['required', 'string'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ];

    public function updatePassword(): void
    {
        $this->validate();

        $user = auth()->user();

        if (! $user || ! Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'The current password is incorrect.');
            return;
        }

        $user->forceFill([
            'password' => Hash::make($this->password),
        ])->save();

        Auth::logoutOtherDevices($this->password);

        $this->reset(['current_password', 'password', 'password_confirmation']);

        $this->toast('Password Updated', 'Your password has been changed successfully.');
    }

    public function render()
    {
        return view('livewire.settings.change-password');
    }
}
