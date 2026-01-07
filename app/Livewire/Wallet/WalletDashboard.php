<?php

namespace App\Livewire\Wallet;

use App\Services\WalletService;
use Livewire\Component;

class WalletDashboard extends Component
{
    public $balance;
    public $statistics;
    public $recentTransactions;

    public function mount()
    {
        $this->loadWalletData();
    }

    public function loadWalletData()
    {
        $walletService = new WalletService();
        $user = auth()->user();

        $this->balance = $walletService->getBalance($user);
        $this->statistics = $walletService->getStatistics($user);
        $this->recentTransactions = $walletService->getTransactions($user, 5);
    }

    public function refreshBalance()
    {
        $this->loadWalletData();
        $this->js("Swal.fire({icon: 'success', title: 'Balance refreshed', toast: true, position: 'top-end', showConfirmButton: false, timer: 2000})");
    }

    public function render()
    {
        return view('livewire.wallet.wallet-dashboard');
    }
}
