<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id' => 'nullable|integer|exists:users,id',
            'guest_user_id' => 'nullable|string',
            'address_id' => 'required|integer|exists:addresses,id',
            'payment_method' => 'required|string|in:razorpay,cod',
            'coupon_code' => 'nullable|string',
            'order_notes' => 'nullable|string',
            'cart_items' => 'required|array|min:1',
            'cart_items.*.product_id' => 'required|integer|exists:products,id',
            'cart_items.*.quantity' => 'required|integer|min:1',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->filled('user_id') && $this->filled('guest_user_id')) {
                $validator->errors()->add('user_id', 'Cannot provide both user_id and guest_user_id.');
            }
        });
    }
}
