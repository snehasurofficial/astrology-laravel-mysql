<?php

namespace App\Livewire\CustomersManagement;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class CustomerShow extends Component
{
    public $user;
    public $billingHistory = [];
    public $activities = [];
    public $loginLogs = [];

    // toggles for security section (example)
    public $twoFactorEnabled = false;
    public $secondaryVerification = false;
    public $generateBackup = false;
    public $loginVerification = false;

    public function mount($id)
    {
        // load user with customer and plan (if relationships defined)
        $this->user = User::with(['customer.plan', 'country'])->findOrFail($id);

        // safety: convert date strings to Carbon where appropriate (used in blade)
        if ($this->user->dob) {
            try {
                $this->user->dob = Carbon::parse($this->user->dob);
            } catch (\Exception $e) {
                // leave as-is
            }
        }

        // billingHistory: try common table names (invoices/payments)
        if (Schema::hasTable('invoices')) {
            $this->billingHistory = DB::table('invoices')
               // ->where('user_id', $this->user->id)
               // ->where('user_id', $this->user->id)
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
        } elseif (Schema::hasTable('payments')) {
            $this->billingHistory = DB::table('payments')
               // ->where('user_id', $this->user->id)
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get();
        } else {
            $this->billingHistory = collect();
        }

        // activities: try activity_logs or orders table
        if (Schema::hasTable('activity_logs')) {
            $this->activities = DB::table('activity_logs')
                ->where('user_id', $this->user->id)
                ->orderBy('created_at', 'desc')
                ->limit(40)
                ->get();
        } elseif (Schema::hasTable('orders')) {
            $this->activities = DB::table('orders')
                ->where('user_id', $this->user->id)
                ->orderBy('created_at', 'desc')
                ->limit(40)
                ->get();
        } else {
            $this->activities = collect();
        }

        // login logs
        if (Schema::hasTable('login_logs')) {
            $this->loginLogs = DB::table('login_logs')
                ->where('user_id', $this->user->id)
                ->orderBy('created_at', 'desc')
                ->limit(40)
                ->get();
        } elseif (Schema::hasTable('sessions')) {
            // sessions table from your migration - show latest sessions
            $this->loginLogs = DB::table('sessions')
                ->where('user_id', $this->user->id)
                ->orderBy('last_activity', 'desc')
                ->limit(40)
                ->get();
        } else {
            $this->loginLogs = collect();
        }

        // security defaults (if you store these in DB you can set them here)
        $this->twoFactorEnabled = false;
        $this->secondaryVerification = false;
        $this->generateBackup = false;
        $this->loginVerification = false;
    }

    public function toggleTwoFactor()
    {
        $this->twoFactorEnabled = ! $this->twoFactorEnabled;
        $this->dispatch('toast', [
            'type' => 'success',
            'message' => $this->twoFactorEnabled ? '2FA enabled' : '2FA disabled'
        ]);
    }

    public function render()
    {
        return view('livewire.customers-management.customer-show', [
            'user' => $this->user,
            'billingHistory' => $this->billingHistory,
            'activities' => $this->activities,
            'loginLogs' => $this->loginLogs,
        ]);
    }
}
