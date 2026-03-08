<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductGrade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::user()->id ?? null;
        $query = Product::with(['media', 'variations', 'categories','variations.options',
            'wishlists' => function ($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->where('is_visible', 1);

        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'date_asc':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'date_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
        }

        $perPage = $request->input('show', 8);
        $products = $query->paginate($perPage)->withQueryString();
        
        $products->getCollection()->transform(function ($product) {

            $mediaCollection = $product->getMedia('product_image');
            $media = $mediaCollection->firstWhere('custom_properties.is_main', true) ?? $mediaCollection->first();

            $product->image_url = $media?->getUrl();
            $product->final_price = $product->price;

            if ($product->variations && $product->variations->count()) {

                $minVariation = $product->variations->sortBy('price')->first();

                $product->final_price = $minVariation->price;
                $product->variation_name = $minVariation->variation_name;
            } else {
                $product->variation_name = '';
            }
            $product->is_wishlisted = $product->wishlists->isNotEmpty();

            return $product;
        });
        return response()->json(['status'=>true, 'message'=>'products fetched successfully.','data'=>$products]);
    }

    public function product_details(string $slug)
    {

        $userId = Auth::user()->id ?? null;
        $productQuery = Product::with([
            'categories', 'media', 'reviews', 'reviews.media', 'reviews.user', 'variations', 'variations.options', 'variations.options.media',
            'wishlists' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }
        ]);

        if (is_numeric($slug)) {
            $product = $productQuery->where('id', $slug)->first();
        } else {
            $product = $productQuery->where('slug', $slug)->first();
        }

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.',
                'data' => null
            ], 404);
        }

        $product->is_wishlisted = $product->wishlists->isNotEmpty();

        $categoryIds = $product->categories->pluck('id');
        
        $relatedProducts = Product::with(['media', 'variations','categories',
                                    'wishlists' => function ($q) use ($userId) {
                                        $q->where('user_id', $userId);
                                    }
                                    ])
                                    ->whereHas('categories', function ($query) use ($categoryIds) {
                                        $query->whereIn('category_id', $categoryIds);
                                    })
                                    ->orWhere('brand_id', $product->brand_id)
                                    ->where('id', '!=', $product->id)
                                    ->inRandomOrder()
                                    ->take(4)
                                    ->get()
                                    ->transform(function ($p) {

                                    $mediaCollection = $p->getMedia('product_image');
                                    $media = $mediaCollection->firstWhere('custom_properties.is_main', true) ?? $mediaCollection->first();
                                    $p->image_url = $media?->getUrl();

                                    $p->final_price = $p->price;
                                    $p->variation_name = '';

                                    if ($p->variations->count()) {
                                        $minVariation = $p->variations->sortBy('price')->first();
                                        $p->final_price = $minVariation->price;
                                        $p->variation_name = $minVariation->variation_name;
                                    }
                                    $p->is_wishlisted = $p->wishlists->isNotEmpty();

                                    return $p;
                                });

        $relatedProducts = $relatedProducts->reject(function ($relatedProduct) use ($product) {
            return $relatedProduct->id == $product->id;
        });

        $reviews = $product->reviews()
            // ->with(['user', 'images', 'helpfuls'])
            ->with(['user'])
            // ->where('is_approved', true)
            ->latest()->get();

        $ratingDistribution = $this->getRatingDistribution($product);
        $averageRating = $product->reviews()->where('is_approved', true)->avg('rating');
                                    

        return response()->json([
            'status'=>true, 
            'message'=> 'product details fetched successfully.',
            'product'=>$product,
            'relatedProducts'=>$relatedProducts,
            'reviews'=>$reviews, 
            'ratingDistribution'=>$ratingDistribution, 
            'averageRating'=>$averageRating
        ]);
    }

        /**
     * Get similar or related products by product ID or slug
     * Endpoint: GET /api/v1/products/{product}/related
     */
    public function relatedProducts($product)
    {
        $userId = Auth::user()->id ?? null;
        $productQuery = Product::with(['categories', 'brand']);
        $productObj = is_numeric($product)
            ? $productQuery->where('id', $product)->first()
            : $productQuery->where('slug', $product)->first();

        if (!$productObj) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.',
                'data' => null
            ], 404);
        }

        $categoryIds = $productObj->categories->pluck('id');
        $brandId = $productObj->brand_id;

        $relatedProducts = Product::with(['media', 'variations', 'categories', 'variations.options',
            'wishlists' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }
        ])
        ->where('id', '!=', $productObj->id)
        ->where(function ($query) use ($categoryIds, $brandId) {
            $query->whereHas('categories', function ($q) use ($categoryIds) {
                $q->whereIn('category_id', $categoryIds);
            })
            ->orWhere('brand_id', $brandId);
        })
        ->where('is_visible', 1)
        ->inRandomOrder()
        ->take(8)
        ->get()
        ->transform(function ($p) {
            $mediaCollection = $p->getMedia('product_image');
            $media = $mediaCollection->firstWhere('custom_properties.is_main', true) ?? $mediaCollection->first();
            $p->image_url = $media?->getUrl();
            $p->final_price = $p->price;
            $p->variation_name = '';
            if ($p->variations->count()) {
                $minVariation = $p->variations->sortBy('price')->first();
                $p->final_price = $minVariation->price;
                $p->variation_name = $minVariation->variation_name;
            }
            $p->is_wishlisted = $p->wishlists->isNotEmpty();
            return $p;
        });

        return response()->json([
            'status' => true,
            'message' => 'Related products fetched successfully.',
            'data' => $relatedProducts
        ]);
    }

    private function getRatingDistribution(Product $product)
    {
        $distribution = [
            5 => 0,
            4 => 0,
            3 => 0,
            2 => 0,
            1 => 0,
        ];

        $reviews = $product->reviews()
            ->where('is_approved', true)
            ->select('rating', \DB::raw('count(*) as count'))
            ->groupBy('rating')
            ->get();

        $totalReviews = $reviews->sum('count');

        foreach ($reviews as $review) {
            $distribution[$review->rating] = $totalReviews > 0 
                ? round(($review->count / $totalReviews) * 100) 
                : 0;
        }

        return $distribution;
    }

    public function all_brands(Request $request){
        $query = Brand::query();

        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'date_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'price_desc':
                    $query->orderBy('total_price', 'desc');
                    break;
                case 'price_asc':
                    $query->orderBy('total_price', 'asc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
        }

        $perPage = $request->input('show', 4);
        $query->where('is_visible',1);
        
        $brands = $query->paginate($perPage)->withQueryString();
        return response()->json(['status'=>true, 'message'=>'Brands fetched successfully.','data'=>$brands]);
    }

    public function products_by_brands(Request $request,string $slug){
        $brand = Brand::where('slug',$slug)->first();
        if($brand){
            $userId = Auth::user()->id ?? null;
            $query = Product::query();
    
            if ($request->has('sort_by')) {   
                switch ($request->sort_by) {
                    case 'name_desc':
                        $query->orderBy('name', 'desc');
                        break;
                    case 'date_asc':
                        $query->orderBy('created_at', 'asc');
                        break;
                    case 'date_desc':
                        $query->orderBy('created_at', 'desc');
                        break;
                    default:
                        $query->orderBy('name', 'asc');
                }
            }
    
            $perPage = $request->input('show', 4);
    
            $query->where('is_visible',1);
            $query->where('brand_id',$brand->id);
            
            $products = $query->paginate($perPage)->withQueryString();
            return response()->json(['status'=>true, 'message'=>'Brand Wise Products fetched successfully.','data'=>$products]);
        }else{
            return response()->json(['status'=>false, 'message'=>'Brand not found.','data'=>'']);
        }
    }

    public function all_categories(Request $request){
        $query = Category::query();

        // Sorting Logic
        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'date_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
                case 'price_desc':
                    $query->orderBy('total_price', 'desc');
                    break;
                case 'price_asc':
                    $query->orderBy('total_price', 'asc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
        }

        // $perPage = $request->input('show', 200);

        // Visibility filter (defaults to visible only)
        if ($request->has('is_visible')) {
            $query->where('is_visible', (int) $request->input('is_visible'));
        } else {
            $query->where('is_visible', 1);
        }

        // Parent filter (only applied when `parent` is passed)
        // - parent=root   => parent_id IS NULL (top-level)
        // - parent=child  => parent_id IS NOT NULL (sub-categories)
        if ($request->filled('parent')) {
            if ($request->input('parent') === 'child') {
                $query->whereNotNull('parent_id');
            } else {
                $query->whereNull('parent_id');
            }
        }

        // Filter by parent category slug (returns children of that parent)
        if ($request->filled('parent_slug')) {
            $parentSlug = $request->input('parent_slug');

            $parentCategory = Category::where('slug', $parentSlug)->first();

            if ($parentCategory) {
                $query->where('parent_id', $parentCategory->id);
            } else {
                // If no parent matches the slug, return no categories
                $query->whereRaw('1 = 0');
            }
        }

        // Optional boolean flags: is_home, is_popular, is_menu, is_special
        foreach (['is_home', 'is_popular', 'is_menu', 'is_special'] as $flag) {
            if ($request->has($flag)) {
                $query->where($flag, (int) $request->input($flag));
            }
        }

        // $categorys = $query->paginate($perPage)->withQueryString();
        $categorys = $query->get();
        $categorys->transform(function ($category) {
            $category->image_url = $category
                ->getMedia('category')
                ->firstWhere('custom_properties', [])?->getUrl();
            return $category;
        });

        // $categorys->getCollection()->transform(function ($category) {
        //     $category->image_url = $category->getMedia('category')->firstWhere('custom_properties', [])?->getUrl();
        //     return $category;
        // });
        return response()->json(['status'=>true, 'message'=>'Categorys fetched successfully.','data'=>$categorys]);
    }

    public function all_product_grades(Request $request)
    {
        $query = ProductGrade::query();

        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'date_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
        } else {
            $query->orderBy('name', 'asc');
        }

        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . trim($request->input('q')) . '%');
        }

        $grades = $query->get();

        return response()->json([
            'status' => true,
            'message' => 'Product grades fetched successfully.',
            'data' => $grades,
        ]);
    }


    public function products_by_category(Request $request, string $slug)
    {
        $category = Category::with('filterAttributes.values')->where('slug', $slug)->first();

        $query = Product::with(['media', 'variations', 'categories','variations.options']);

        if ($slug != 'all') {
            $query->whereHas('categories', function ($q) use ($category) {
                $q->where('categories.id', $category->id);
            });
        }

        if ($request->has('price_min') && $request->has('price_max')) {
            $query->whereBetween('total_price', [
                $request->price_min,
                $request->price_max
            ]);
        }

        if ($request->has('filters')) {
            $query->where(function($q) use ($request) {
                foreach ($request->filters as $attributeId => $values) {
                    if (!empty($values)) {
                        $q->orWhereHas('filterAttributeValues', function($q) use ($attributeId, $values) {
                            $q->where('filter_attribute_id', $attributeId)
                            ->whereIn('value', (array)$values);
                        });
                    }
                }
            });
        }

        // dd($query->toSql(), $query->getBindings());

        // Sorting Logic
        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'date_asc':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'date_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
        }

        // Pagination
        $perPage = $request->input('show', 16);
        $query->where('is_visible', 1);
        $products = $query->paginate($perPage)->withQueryString();

        $products->getCollection()->transform(function ($product) {

            $mediaCollection = $product->getMedia('product_image');
            $media = $mediaCollection->firstWhere('custom_properties.is_main', true) ?? $mediaCollection->first();

            $product->image_url = $media?->getUrl();
            $product->final_price = $product->price;

            if ($product->variations && $product->variations->count()) {

                $minVariation = $product->variations->sortBy('price')->first();

                $product->final_price = $minVariation->price;
                $product->variation_name = $minVariation->variation_name;
            } else {
                $product->variation_name = '';
            }

            return $product;
        });
        return response()->json([
            'status'=>true, 
            'message'=>'Catagory Wise Products fetched successfully.',
            'products'=>$products,
            'category' => $category
        ]);
    }

    public function specialProducts(Request $request)
    {
        $userId = Auth::user()->id ?? null;
        $query = Product::with(['media', 'variations','categories','variations.options',
            'wishlists' => function ($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->where('is_visible', 1)->where('is_special', 1);

        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'date_asc':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'date_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
        }

        $perPage = $request->input('show', 8);
        $products = $query->paginate($perPage)->withQueryString();
        
        $products->getCollection()->transform(function ($product) {

            $mediaCollection = $product->getMedia('product_image');
            $media = $mediaCollection->firstWhere('custom_properties.is_main', true) ?? $mediaCollection->first();

            $product->image_url = $media?->getUrl();
            $product->final_price = $product->price;

            if ($product->variations && $product->variations->count()) {

                $minVariation = $product->variations->sortBy('price')->first();

                $product->final_price = $minVariation->price;
                $product->variation_name = $minVariation->variation_name;
            } else {
                $product->variation_name = '';
            }

            return $product;
        });
        return response()->json(['status'=>true, 'message'=>'is special products fetched successfully.','data'=>$products]);
    }

    public function homeProducts(Request $request)
    {
        $userId = Auth::user()->id ?? null;
        $query = Product::with(['media', 'variations','categories','variations.options',
            'wishlists' => function ($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->where('is_visible', 1)->where('is_home', 1);

        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'date_asc':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'date_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
        }

        $perPage = $request->input('show', 8);
        $products = $query->paginate($perPage)->withQueryString();
        
        $products->getCollection()->transform(function ($product) {

            $mediaCollection = $product->getMedia('product_image');
            $media = $mediaCollection->firstWhere('custom_properties.is_main', true) ?? $mediaCollection->first();

            $product->image_url = $media?->getUrl();
            $product->final_price = $product->price;

            if ($product->variations && $product->variations->count()) {

                $minVariation = $product->variations->sortBy('price')->first();

                $product->final_price = $minVariation->price;
                $product->variation_name = $minVariation->variation_name;
            } else {
                $product->variation_name = '';
            }

            return $product;
        });
        return response()->json(['status'=>true, 'message'=>'Is Home products fetched successfully.','data'=>$products]);
    }

    public function featuredProducts(Request $request)
    {
        $userId = Auth::user()->id ?? null;
        $query = Product::with(['media', 'variations', 'categories','variations.options',
            'wishlists' => function ($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->where('is_visible', 1)->where('is_featured', 1);

        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'date_asc':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'date_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
        }

        $perPage = $request->input('show', 8);
        $products = $query->paginate($perPage)->withQueryString();
        
        $products->getCollection()->transform(function ($product) {

            $mediaCollection = $product->getMedia('product_image');
            $media = $mediaCollection->firstWhere('custom_properties.is_main', true) ?? $mediaCollection->first();

            $product->image_url = $media?->getUrl();
            $product->final_price = $product->price;

            if ($product->variations && $product->variations->count()) {

                $minVariation = $product->variations->sortBy('price')->first();

                $product->final_price = $minVariation->price;
                $product->variation_name = $minVariation->variation_name;
            } else {
                $product->variation_name = '';
            }

            return $product;
        });
        return response()->json(['status'=>true, 'message'=>'is featured products fetched successfully.','data'=>$products]);
    }

    public function bestSellingProducts(Request $request)
    {
        $userId = Auth::user()->id ?? null;

        // Step 1: Get top 20 best-selling product IDs
        $bestSelling = DB::table('order_items')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(20)
            ->get();

        $productIds = $bestSelling->pluck('product_id')->toArray();

        $products = Product::with([
                'media',
                'variations',
                'categories',
                'variations.options',
                'wishlists' => function ($q) use ($userId) {
                    $q->where('user_id', $userId);
                }
            ])
            ->whereIn('id', $productIds)
            ->where('is_visible', 1)
            ->get();

        $products = collect($productIds)->map(function ($id) use ($products) {
            return $products->firstWhere('id', $id);
        })->filter()->values();

        $products = $products->map(function ($product) {

            $mediaCollection = $product->getMedia('product_image');
            $media = $mediaCollection->firstWhere('custom_properties.is_main', true)
                ?? $mediaCollection->first();

            $product->image_url = $media?->getUrl();
            $product->final_price = $product->price;

            if ($product->variations && $product->variations->count()) {
                $minVariation = $product->variations->sortBy('price')->first();
                $product->final_price = $minVariation->price;
                $product->variation_name = $minVariation->variation_name;
            } else {
                $product->variation_name = '';
            }

            return $product;
        });

        return response()->json([
            'status' => true,
            'message' => 'Best selling products fetched successfully.',
            'data' => $products
        ]);
    }

}
