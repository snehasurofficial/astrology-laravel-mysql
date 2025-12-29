<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
    }
}; ?>

<div class="creative-card-body card-body p-sm-5">
    <h2 class="fs-20 fw-bolder mb-4">Reset</h2>
    <h4 class="fs-13 fw-bold mb-2">Reset to your username/password</h4>
    <p class="fs-12 fw-medium text-muted">Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.</p>
       <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="sendPasswordResetLink" class="w-100 mt-4 pt-2">
        <div class="mb-4">
            <input class="form-control" wire:model="email" id="email" name="email" required autofocus placeholder="Email" required>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div class="mt-5">
            <button type="submit" class="btn btn-lg btn-primary w-100">Email Password Reset Link</button>
        </div>
    </form>
    <div class="mt-5 text-muted">
        <span> Remember It ?</span>
        <a href="{{ route('login')}}" class="fw-bold">Login</a>
    </div>
</div>