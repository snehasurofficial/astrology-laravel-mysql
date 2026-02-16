<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'astrologer_id','booking_id', 'product_id', 'product_variation_options_id', 'carat', 'quantity','amount'];

    protected $casts = [
        'product_variation_options_id' => 'array',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function productVariationOption()
    {
        if (
            empty($this->product_variation_options_id) ||
            !is_array($this->product_variation_options_id)
        ) {
            return collect();
        }

        return ProductVariationOption::whereIn(
            'id',
            $this->product_variation_options_id
        )->get();
    }
}
