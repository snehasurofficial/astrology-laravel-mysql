<?php

namespace App\Livewire\CouponManagement;

use App\Models\Coupon;
use App\Traits\WithSweetAlert;
use Livewire\Component;
use Livewire\WithPagination;

class CouponsList extends Component
{
    use WithPagination, WithSweetAlert;

    public $search = '';
    public $viewMode = 'table';
    public $deleteId;

    protected $listeners = ['deleteConfirmed' => 'delete'];
    protected $queryString = ['search'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function changeView($mode)
    {
        $this->viewMode = $mode;
    }

    /** ✅ Toggle status */
    public function toggleStatus($id)
    {
        $coupon = Coupon::find($id);
        if ($coupon) {
            $coupon->status = !$coupon->status;
            $coupon->save();
            $statusText = $coupon->status ? 'activated' : 'deactivated';
            $this->toast('', "Coupon {$statusText} successfully!", 'success');
        }
    }

    /** ✅ Delete confirmation */
    public function confirmDelete($id)
    {
        $this->deleteId = $id;

        $this->js("
            Swal.fire({
                title: 'Delete Coupon?',
                text: 'This action cannot be undone!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('deleteConfirmed');
                }
            });
        ");
    }

    /** ✅ Perform actual deletion */
    public function delete()
    {
        if ($this->deleteId) {
            $coupon = Coupon::find($this->deleteId);
            if ($coupon) {
                $coupon->plans()->detach();
                $coupon->delete();
                $this->toast('', 'Coupon deleted successfully!', 'success');
            }
        }

        $this->deleteId = null;
    }

    public function edit($id)
    {
        return redirect()->route('coupons.edit', $id);
    }

    public function render()
    {
        $coupons = Coupon::with('plans')
            ->when($this->search, function ($query) {
                $query->where('coupon_name', 'like', "%{$this->search}%")
                      ->orWhere('coupon_code', 'like', "%{$this->search}%");
            })
            ->latest()
            ->paginate(10);

        return view('livewire.coupon-management.coupons-list', compact('coupons'));
    }
}
