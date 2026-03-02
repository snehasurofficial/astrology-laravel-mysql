<?php
namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Resources\ProductSearchResource;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSearchController extends Controller
{
    public function search(Request $request)
    {
        $q = trim($request->input('q', ''));
        $categoryId = $request->input('category_id');
        $brandId = $request->input('brand_id');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $inStock = $request->boolean('in_stock');
        $sort = $request->input('sort', 'relevance');
        $perPage = (int) $request->input('per_page', 20);

        // Sanitize input
        $q = filter_var($q, FILTER_SANITIZE_STRING);
        $cacheKey = 'product_search:' . md5(json_encode($request->all()));

        $results = Cache::remember($cacheKey, 300, function () use ($q, $categoryId, $brandId, $minPrice, $maxPrice, $inStock, $sort, $perPage) {
            $query = Product::query()
                ->select('products.*',
                    DB::raw("MATCH(products.name, products.long_description, products.sort_description) AGAINST('$q' IN BOOLEAN MODE) as relevance")
                )
                ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
                ->leftJoin('product_tag', 'products.id', '=', 'product_tag.product_id')
                ->leftJoin('tags', 'product_tag.tag_id', '=', 'tags.id')
                ->with(['categories', 'brand', 'tags', 'media'])
                ->where('products.is_visible', 1);

// \DB::listen(function ($query) {
//     \Log::info('Executed SQL', [
//         'sql' => $query->sql,
//         'bindings' => $query->bindings,
//         'time' => $query->time,
//     ]);
// });
            if ($q) {
                $query->whereRaw(
                    "MATCH(products.name, products.long_description, products.sort_description) AGAINST(? IN BOOLEAN MODE)", [$q]
                );
            }
            // Debug: log SQL and bindings
            // \Log::info('Product search SQL', ['sql' => $query->toSql(), 'bindings' => $query->getBindings()]);
            if ($categoryId) {
                $query->whereHas('categories', function($q) use ($categoryId) {
                    $q->where('categories.id', $categoryId);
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
            // Fallback: if no results, try LIKE query for partial match
            // if ($products->total() === 0 && $q) {
            //     $likeQuery = Product::query()
            //         ->select('products.*')
            //         ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            //         ->leftJoin('product_tag', 'products.id', '=', 'product_tag.product_id')
            //         ->leftJoin('tags', 'product_tag.tag_id', '=', 'tags.id')
            //         ->with(['categories', 'brand', 'tags', 'media'])
            //         ->where('products.is_visible', 1)
            //         ->where(function($sub) use ($q) {
            //             $sub->where('products.name', 'LIKE', "%$q%")
            //                 ->orWhere('products.long_description', 'LIKE', "%$q%")
            //                 ->orWhere('products.sort_description', 'LIKE', "%$q%")
            //             ;
            //         });
            //     if ($categoryId) {
            //         $likeQuery->whereHas('categories', function($sub) use ($categoryId) {
            //             $sub->where('categories.id', $categoryId);
            //         });
            //     }
            //     if ($brandId) {
            //         $likeQuery->where('products.brand_id', $brandId);
            //     }
            //     if ($minPrice) {
            //         $likeQuery->where('products.price', '>=', $minPrice);
            //     }
            //     if ($maxPrice) {
            //         $likeQuery->where('products.price', '<=', $maxPrice);
            //     }
            //     if ($inStock) {
            //         $likeQuery->where('products.stock', '>', 0);
            //     }
            //     switch ($sort) {
            //         case 'price_low_high':
            //             $likeQuery->orderBy('products.price', 'asc');
            //             break;
            //         case 'price_high_low':
            //             $likeQuery->orderBy('products.price', 'desc');
            //             break;
            //         case 'newest':
            //             $likeQuery->orderBy('products.created_at', 'desc');
            //             break;
            //     }
            //     $products = $likeQuery->paginate($perPage);
            // }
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
