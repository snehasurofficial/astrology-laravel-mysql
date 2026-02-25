<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductPriceMaster extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'product_grade_id',
        'ratti_price',
        'carat_price',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function productGrade()
    {
        return $this->belongsTo(ProductGrade::class);
    }
}
