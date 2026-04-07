<?php
namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductSearchResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'long_description' => $this->long_description,
            'sort_description' => $this->sort_description,
            'price' => $this->price,
            'image_url' => $this->image_url ?? null,
            'category' => $this->categories->first()?->name,
            'categories' => $this->categories->pluck('name')->values(),
            'grade' => $this->productGrade?->name,
            'product_grade_id' => $this->product_grade_id,
            'origin' => $this->originCountry?->name,
            'origin_id' => $this->origin,
            'ratti' => $this->ratti,
            'carat' => $this->carat,
            'brand' => $this->brand?->name,
            'tags' => $this->tags?->pluck('name'),
            'in_stock' => $this->stock > 0,
            'relevance' => $this->relevance ?? null,
        ];
    }
}
