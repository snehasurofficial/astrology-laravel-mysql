<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="creative-card-body card-body p-sm-5">
    <h2 class="fs-20 fw-bolder mb-4">Login</h2>
    <h4 class="fs-13 fw-bold mb-2">Login to your account</h4>
    <p class="fs-12 fw-medium text-muted">Thank you for get back <strong>Tasks Leader</strong> web applications, let's access our the best recommendation for you.</p>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />


    <form wire:submit.prevent="login" class="w-100 mt-4 pt-2">
        <div class="mb-4">
            <input type="email" wire:model="form.email" id="email" name="email"
                class="form-control" placeholder="Email or Username" required>
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <div class="mb-3">
            <input type="password" wire:model="form.password" id="password" name="password"
                class="form-control" placeholder="Password" required>
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" wire:model="form.remember" id="remember" class="custom-control-input">
                    <label class="custom-control-label c-pointer" for="remember">Remember Me</label>
                </div>
            </div>
            <div>
                @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" wire:navigate class="fs-11 text-primary">
                    Forget password?
                </a>
                @endif
            </div>
        </div>

        <div class="mt-5">
            <button type="submit" class="btn btn-lg btn-primary w-100" wire:loading.attr="disabled">
                <span wire:loading.remove wire:target="login">
                    Login
                </span>
                <span wire:loading wire:target="login">
                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                    Processing...
                </span>
            </button>
        </div>
    </form>


    <div class="mt-5 text-muted">
        <span> Don't have an account?</span>
        <a href="{{ route('register')}}" class="fw-bold">Create an Account</a>
    </div>
</div>