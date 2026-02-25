if (!function_exists('getFirstCaratPriceFromCategories')) {
    /**
     * Get the first matching 1 Carat price for an array of category IDs and a product grade.
     *
     * @param array $categoryIds
     * @param int $productGradeId
     * @return float|null
     */
    function getFirstCaratPriceFromCategories(array $categoryIds, int $productGradeId): ?float
    {
        $record = ProductPriceMaster::whereIn('category_id', $categoryIds)
            ->where('product_grade_id', $productGradeId)
            ->first();
        return $record ? (float) $record->carat_price : null;
    }
}
<?php

use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Product;
use App\Models\AddressBook;
use App\Models\Service;

use App\Models\Settings;


use App\Models\ProductPriceMaster;

if (!function_exists('createSlug')) {
    function createSlug($name, $model)
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;

        $count = 1;
        while ($model::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }
}


if (!function_exists('getRattiPrice')) {
    /**
     * Get 1 Ratti price for a given category (int or array) and product grade.
     *
     * @param int|array $categoryId
     * @param int $productGradeId
     * @return float|null|array
     */
    function getRattiPrice($categoryId, int $productGradeId)
    {
        if (is_array($categoryId)) {
            $prices = [];
            foreach ($categoryId as $catId) {
                $record = ProductPriceMaster::where('category_id', $catId)
                    ->where('product_grade_id', $productGradeId)
                    ->first();
                $prices[$catId] = $record ? (float) $record->ratti_price : null;
            }
            return $prices;
        } else {
            $record = ProductPriceMaster::where('category_id', $categoryId)
                ->where('product_grade_id', $productGradeId)
                ->first();
            return $record ? (float) $record->ratti_price : null;
        }
    }
}

if (!function_exists('getPricesForCategory')) {
    /**
     * Get all prices for a given category (optionally by grade).
     *
     * @param int $categoryId
     * @param int|null $productGradeId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    function getPricesForCategory(int $categoryId, ?int $productGradeId = null)
    {
        $query = ProductPriceMaster::where('category_id', $categoryId);
        if ($productGradeId) {
            $query->where('product_grade_id', $productGradeId);
        }
        return $query->get();
    }


    if (!function_exists('getFirstRattiPriceFromCategories')) {
    /**
     * Get the first matching 1 Ratti price for an array of category IDs and a product grade.
     *
     * @param array $categoryIds
     * @param int $productGradeId
     * @return float|null
     */
    function getFirstRattiPriceFromCategories(array $categoryIds, int $productGradeId): ?float
    {
        $record = ProductPriceMaster::whereIn('category_id', $categoryIds)
            ->where('product_grade_id', $productGradeId)
            ->first();
        return $record ? (float) $record->ratti_price : null;
    }
}
if (!function_exists('getRattiPricesForCategories')) {
    /**
     * Get 1 Ratti price for multiple categories and a product grade.
     *
     * @param array $categoryIds
     * @param int $productGradeId
     * @return array [categoryId => price|null]
     */
    function getRattiPricesForCategories(array $categoryIds, int $productGradeId): array
    {
        $prices = [];
        foreach ($categoryIds as $catId) {
            $prices[$catId] = getRattiPrice($catId, $productGradeId);
        }
        return $prices;
    }
}
}
