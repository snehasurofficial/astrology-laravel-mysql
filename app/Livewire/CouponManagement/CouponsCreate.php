<?php

namespace App\Livewire\CouponManagement;

use App\Models\Coupon;
use App\Models\Category;
use App\Models\Product;
use App\Traits\WithSweetAlert;
use Illuminate\Validation\Rule;
use Livewire\Component;

class CouponsCreate extends Component
{
    use WithSweetAlert;

    public $coupon_id;
    public $coupon_name;
    public $coupon_code;
    public $discount_type = 'percentage';
    public $discount_value;
    public $maximum_discount_amount;
    public $minimum_order_value;
    public $maximum_order_value;
    public $total_usage_limit;
    public $per_user_limit;
    public $usage_count = 0;
    public $start_date;
    public $expiry_date;
    public $is_active = true;
    public $selected_products = [];
    public $selected_categories = [];
    public $note;
    public $isEdit = false;
    public $products = [];
    public $categories = [];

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
            'discount_type' => ['required', Rule::in(['percentage', 'fixed'])],
            'discount_value' => 'required|numeric|min:0.01',
            'maximum_discount_amount' => 'nullable|numeric|min:0',
            'minimum_order_value' => 'nullable|numeric|min:0',
            'maximum_order_value' => 'nullable|numeric|min:0|gte:minimum_order_value',
            'total_usage_limit' => 'nullable|integer|min:1',
            'per_user_limit' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean',
            'note' => 'nullable|string',
            'selected_products' => 'nullable|array',
            'selected_categories' => 'nullable|array',
        ];
    }

    public function mount($id = null)
    {
        $this->products = Product::select('id', 'name')->orderBy('name')->limit(50)->get();
        $this->categories = Category::select('id', 'name')->orderBy('name')->limit(50)->get();

        if ($id) {
            $coupon = Coupon::with(['products', 'categories'])->findOrFail($id);

            $this->fill([
                'coupon_id' => $coupon->id,
                'coupon_name' => $coupon->coupon_name,
                'coupon_code' => $coupon->coupon_code,
                'discount_type' => $coupon->discount_type,
                'discount_value' => $coupon->discount_value,
                'maximum_discount_amount' => $coupon->maximum_discount_amount,
                'minimum_order_value' => $coupon->minimum_order_value,
                'maximum_order_value' => $coupon->maximum_order_value,
                'total_usage_limit' => $coupon->total_usage_limit,
                'per_user_limit' => $coupon->per_user_limit,
                'usage_count' => $coupon->usage_count,
                'start_date' => $coupon->start_date,
                'expiry_date' => $coupon->expiry_date,
                'note' => $coupon->note,
                'is_active' => $coupon->is_active,
                'selected_products' => $coupon->products->pluck('id')->toArray(),
                'selected_categories' => $coupon->categories->pluck('id')->toArray(),
                'isEdit' => true,
            ]);
        }
    }

    public function saveCoupon()
    {
        //  Validate input
        $validated = $this->validate();

        //  Create or Update
        $coupon = Coupon::updateOrCreate(
            ['id' => $this->coupon_id],
            [
                'coupon_name' => $this->coupon_name,
                'coupon_code' => strtoupper(trim($this->coupon_code)),
                'discount_type' => $this->discount_type,
                'discount_value' => $this->discount_value,
                'maximum_discount_amount' => $this->maximum_discount_amount ?: null,
                'minimum_order_value' => $this->minimum_order_value ?: null,
                'maximum_order_value' => $this->maximum_order_value ?: null,
                'total_usage_limit' => $this->total_usage_limit ?: null,
                'per_user_limit' => $this->per_user_limit ?: null,
                'start_date' => $this->start_date ?: null,
                'expiry_date' => $this->expiry_date ?: null,
                'is_active' => (bool) $this->is_active,
                'note' => $this->note,
                'created_by' => auth()->id() ?? 1, // prevent null
            ]
        );

        //  Sync many-to-many relationships
        $coupon->products()->sync($this->selected_products ?? []);
        $coupon->categories()->sync($this->selected_categories ?? []);

        //  Toast feedback
        $this->toast('', $this->isEdit ? 'Coupon updated successfully!' : 'Coupon created successfully!', 'success');

        //  Redirect or reset
        if ($this->isEdit) {
            return redirect()->route('coupons.index');
        }

        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset([
            'coupon_id', 'coupon_name', 'coupon_code',
            'discount_type', 'discount_value', 'maximum_discount_amount',
            'minimum_order_value', 'maximum_order_value',
            'total_usage_limit', 'per_user_limit', 'usage_count',
            'start_date', 'expiry_date',
            'selected_products', 'selected_categories',
            'note', 'is_active', 'isEdit',
        ]);

        $this->is_active = true;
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
