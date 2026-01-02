<?php

namespace App\Livewire\ProductManagement;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class ProductShow extends Component
{
    /** Core Data */
    public User $user;
    public Collection $billingHistory;
    public Collection $activities;
    public Collection $loginLogs;

    /** Security Toggles */
    public bool $twoFactorEnabled = false;
    public bool $secondaryVerification = false;
    public bool $generateBackup = false;
    public bool $loginVerification = false;

    /**
     * Mount Component
     */
    public function mount(int $id): void
    {
        $this->loadUser($id);
        $this->loadBillingHistory();
        $this->loadActivities();
        $this->loadLoginLogs();
    }

    /**
     * Load User
     */
    protected function loadUser(int $id): void
    {
        $this->user = User::with(['country'])->findOrFail($id);

        // Normalize DOB to Carbon
        if (!empty($this->user->dob)) {
            try {
                $this->user->dob = Carbon::parse($this->user->dob);
            } catch (\Throwable $e) {
                // Keep original value if parsing fails
            }
        }
    }

    /**
     * Load Billing History
     */
    protected function loadBillingHistory(): void
    {
        if (Schema::hasTable('invoices')) {
            $this->billingHistory = DB::table('invoices')
                ->orderByDesc('created_at')
                ->limit(20)
                ->get();

        } elseif (Schema::hasTable('payments')) {
            $this->billingHistory = DB::table('payments')
                ->orderByDesc('created_at')
                ->limit(20)
                ->get();

        } else {
            $this->billingHistory = collect();
        }
    }

    /**
     * Load Activities
     */
    protected function loadActivities(): void
    {
        if (Schema::hasTable('activity_logs')) {
            $this->activities = DB::table('activity_logs')
                ->where('user_id', $this->user->id)
                ->orderByDesc('created_at')
                ->limit(40)
                ->get();

        } elseif (Schema::hasTable('orders')) {
            $this->activities = DB::table('orders')
                ->where('user_id', $this->user->id)
                ->orderByDesc('created_at')
                ->limit(40)
                ->get();

        } else {
            $this->activities = collect();
        }
    }

    /**
     * Load Login Logs
     */
    protected function loadLoginLogs(): void
    {
        if (Schema::hasTable('login_logs')) {
            $this->loginLogs = DB::table('login_logs')
                ->where('user_id', $this->user->id)
                ->orderByDesc('created_at')
                ->limit(40)
                ->get();

        } elseif (Schema::hasTable('sessions')) {
            $this->loginLogs = DB::table('sessions')
                ->where('user_id', $this->user->id)
                ->orderByDesc('last_activity')
                ->limit(40)
                ->get();

        } else {
            $this->loginLogs = collect();
        }
    }

    /**
     * Toggle Two-Factor Authentication
     */
    public function toggleTwoFactor(): void
    {
        $this->twoFactorEnabled = ! $this->twoFactorEnabled;

        $this->dispatchBrowserEvent('toast', [
            'type' => 'success',
            'message' => $this->twoFactorEnabled
                ? 'Two-factor authentication enabled'
                : 'Two-factor authentication disabled',
        ]);
    }

    /**
     * Render View
     */
    public function render()
    {
        return view('livewire.user-management.user-show');
    }
}
