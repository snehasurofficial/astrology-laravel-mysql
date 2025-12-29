<?php

namespace App\Livewire\CouponManagement;

use App\Models\Coupon;
use App\Models\Plan;
use App\Traits\WithSweetAlert;
use Illuminate\Validation\Rule;
use Livewire\Component;

class CouponsCreate extends Component
{
    use WithSweetAlert;

    public $coupon_id;
    public $coupon_name;
    public $coupon_code;
    public $discount;
    public $valid_from;
    public $valid_to;
    public $usage_limit;
    public $selected_plans = [];
    public $note;
    public $status = 1;
    public $isEdit = false;
    public $plans = [];

    protected function rules()
    {
        return [
            'coupon_name' => 'required|string|max:255',
            'coupon_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('coupons', 'coupon_code')->ignore($this->coupon_id),
            ],
            'discount' => 'required|numeric|min:0|max:100',
            'valid_from' => 'nullable|date',
            'valid_to' => 'nullable|date|after_or_equal:valid_from',
            'usage_limit' => 'nullable|integer|min:1',
            'status' => 'required|in:0,1',
            'note' => 'nullable|string',
            'selected_plans' => 'nullable|array',
        ];
    }

    public function mount($id = null)
    {
        $this->plans = Plan::select('id', 'plan_name')->orderBy('plan_name')->get();

        if ($id) {
            $coupon = Coupon::with('plans')->findOrFail($id);

            $this->fill([
                'coupon_id' => $coupon->id,
                'coupon_name' => $coupon->coupon_name,
                'coupon_code' => $coupon->coupon_code,
                'discount' => $coupon->discount,
                'valid_from' => $coupon->valid_from,
                'valid_to' => $coupon->valid_to,
                'usage_limit' => $coupon->usage_limit,
                'note' => $coupon->note,
                'status' => $coupon->status,
                'selected_plans' => $coupon->plans->pluck('id')->toArray(),
                'isEdit' => true,
            ]);
        }
    }

    public function saveCoupon()
    {
        // ✅ Validate input
        $validated = $this->validate();

        // ✅ Create or Update
        $coupon = Coupon::updateOrCreate(
            ['id' => $this->coupon_id],
            [
                'coupon_name' => $this->coupon_name,
                'coupon_code' => strtoupper(trim($this->coupon_code)),
                'discount' => $this->discount,
                'valid_from' => $this->valid_from ?: null,
                'valid_to' => $this->valid_to ?: null,
                'usage_limit' => $this->usage_limit ?: null,
                'note' => $this->note,
                'status' => $this->status,
                'created_by' => auth()->id() ?? 1, // prevent null
            ]
        );

        // ✅ Sync many-to-many relationship
        $coupon->plans()->sync($this->selected_plans ?? []);

        // ✅ Toast feedback
        $this->toast('', $this->isEdit ? 'Coupon updated successfully!' : 'Coupon created successfully!', 'success');

        // ✅ Redirect or reset
        if ($this->isEdit) {
            return redirect()->route('coupons.index');
        }

        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'coupon_id', 'coupon_name', 'coupon_code', 'discount',
            'valid_from', 'valid_to', 'usage_limit', 'selected_plans',
            'note', 'status', 'isEdit',
        ]);

        $this->status = 1;
        $this->isEdit = false;
    }

    public function cancel()
    {
        return redirect()->route('coupons.index');
    }

    public function render()
    {
        return view('livewire.coupon-management.coupons-create');
    }
}
