<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Product extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable = [
        'name',
        'slug',
        'brand_id',
        'origin',
        'product_type',
        'short_description',
        'long_description',
        'price',
        'price',
        'discount_rate',
        'discount_price',
        'gst_rate',
        'gst_amount',
        'total_price',
        'stock',
        'sku',
        'barcode',
        'weight',
        'dimensions',
        'is_home',
        'is_special',
        'is_featured',
        'is_active',
        'is_visible'
    ];

    protected static function booted()
    {
        static::deleting(function ($product) {
            $product->product_subcategories()->delete();
            $product->specifications()->delete();
            $product->video()->delete();
            foreach ($product->variations as $variation) {
                $variation->options()->each(function ($option) {
                    $option->clearMediaCollection('variation_options_image');
                    $option->delete();
                });
                $variation->delete();
            }
            $product->clearMediaCollection('product_image');
        });
    }

    public function product_subcategories()
    {
        return $this->hasMany(ProductCategory::class, 'product_id', 'id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'product_categories', 'product_id', 'category_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function originCountry(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'origin');
    }

    public function variations()
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItems::class);
    }

    public function specifications()
    {
        return $this->hasMany(ProductSpecification::class)->orderBy('sort_order');
    }

    public function video()
    {
        return $this->hasMany(ProductVideo::class);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function filterAttributeValues()
    {
        return $this->belongsToMany(FilterAttributeValue::class, 'product_filter_attribute_values');
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class, 'product_id');
    }

    public function productGrade()
    {
        return $this->belongsTo(ProductGrade::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'product_tag', 'product_id', 'tag_id');
    }
}
