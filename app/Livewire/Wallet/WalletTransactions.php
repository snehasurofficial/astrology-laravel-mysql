<?php

namespace App\Livewire\Wallet;

use App\Models\WalletTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class WalletTransactions extends Component
{
    use WithPagination;

    public $filterType = 'all';
    public $filterTransactionType = 'all';
    public $searchTerm = '';

    public function updatingFilterType()
    {
        $this->resetPage();
    }

    public function updatingFilterTransactionType()
    {
        $this->resetPage();
    }

    public function updatingSearchTerm()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = WalletTransaction::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');

        // Filter by type (recharge, payment, refund, etc.)
        if ($this->filterType !== 'all') {
            $query->where('type', $this->filterType);
        }

        // Filter by transaction type (credit/debit)
        if ($this->filterTransactionType !== 'all') {
            $query->where('transaction_type', $this->filterTransactionType);
        }

        // Search in description
        if ($this->searchTerm) {
            $query->where('description', 'like', '%' . $this->searchTerm . '%');
        }

        $transactions = $query->paginate(20);

        return view('livewire.wallet.wallet-transactions', [
            'transactions' => $transactions,
        ]);
    }
}
