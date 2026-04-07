<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductSearchResource;
use Illuminate\Support\Facades\Cache;

class ProductSearchController extends Controller
{
    public function search(Request $request)
    {
        $q = trim($request->input('q', ''));
        $categoryIds = array_filter((array) $request->input('category_id', []), static fn ($value) => $value !== null && $value !== '');
        $brandId = $request->input('brand_id');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $inStock = $request->boolean('in_stock');
        $sort = $request->input('sort', 'relevance');
        $perPage = max(1, min((int) $request->input('per_page', 20), 100));
        $ratti = $request->input('ratti');
        $carat = $request->input('carat');
        $minRatti = $request->input('min_ratti');
        $maxRatti = $request->input('max_ratti');
        $minCarat = $request->input('min_carat');
        $maxCarat = $request->input('max_carat');
        $gradeId = $request->input('product_grade_id', $request->input('grade_id'));
        $gradeName = trim((string) $request->input('grade', ''));

        $q = trim(strip_tags($q));
        $cacheKey = 'product_search:' . md5(json_encode($request->all()));

        $results = Cache::remember($cacheKey, 300, function () use ($q, $categoryIds, $brandId, $minPrice, $maxPrice, $inStock, $sort, $perPage, $ratti, $carat, $minRatti, $maxRatti, $minCarat, $maxCarat, $gradeId, $gradeName) {
            $query = Product::query()
                ->select('products.*')
                ->with(['categories', 'brand', 'tags', 'media', 'productGrade', 'originCountry'])
                ->where('products.is_visible', 1);

            if ($q !== '') {
                $query->selectRaw(
                    'MATCH(products.name, products.long_description, products.sort_description) AGAINST(? IN BOOLEAN MODE) as relevance',
                    [$q]
                );
                $query->whereRaw(
                    'MATCH(products.name, products.long_description, products.sort_description) AGAINST(? IN BOOLEAN MODE)',
                    [$q]
                );
            } else {
                $query->selectRaw('0 as relevance');
            }

            if ($categoryIds !== []) {
                $query->whereHas('categories', function ($categoryQuery) use ($categoryIds) {
                    $categoryQuery->whereIn('categories.id', $categoryIds);
                });
            }

            if ($brandId) {
                $query->where('products.brand_id', $brandId);
            }

            if ($minPrice) {
                $query->where('products.price', '>=', $minPrice);
            }

            if ($maxPrice) {
                $query->where('products.price', '<=', $maxPrice);
            }

            if ($inStock) {
                $query->where('products.stock', '>', 0);
            }

            if ($ratti) {
                $query->where('products.ratti', $ratti);
            }

            if ($carat) {
                $query->where('products.carat', $carat);
            }

            if ($minRatti) {
                $query->where('products.ratti', '>=', $minRatti);
            }

            if ($maxRatti) {
                $query->where('products.ratti', '<=', $maxRatti);
            }

            if ($minCarat) {
                $query->where('products.carat', '>=', $minCarat);
            }

            if ($maxCarat) {
                $query->where('products.carat', '<=', $maxCarat);
            }

            if ($gradeId) {
                $query->where('products.product_grade_id', $gradeId);
            }

            if ($gradeName !== '') {
                $query->whereHas('productGrade', function ($gradeQuery) use ($gradeName) {
                    $gradeQuery->where('name', $gradeName);
                });
            }

            switch ($sort) {
                case 'price_low_high':
                    $query->orderBy('products.price', 'asc');
                    break;
                case 'price_high_low':
                    $query->orderBy('products.price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('products.created_at', 'desc');
                    break;
                default:
                    $query->orderByDesc('relevance');
            }

            $products = $query->paginate($perPage);

            $products->getCollection()->transform(function ($product) {
                $media = $product->getMedia('product_image')->first();
                $product->image_url = $media?->getUrl();
                return $product;
            });
            return $products;
        });

        return ProductSearchResource::collection($results);
    }
}
