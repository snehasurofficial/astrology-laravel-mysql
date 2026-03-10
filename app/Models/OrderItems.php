<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItems extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_variation_options_id',
        'product_name',
        'carat',
        'quantity',
        'price',
        'subtotal',
    ];

    protected $casts = [
        'product_variation_options_id' => 'array',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }

    public function productVariationOption()
    {
        return ProductVariationOption::whereIn('id',$this->product_variation_options_id ?? [])->get();
    }
}
