<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Get all products
     */
    public function index(Request $request)
    {
        $query = Product::where('is_visible', true);

        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        if ($request->has('category_id')) {
            $query->where('product_category_id', $request->category_id);
        }

        if ($request->has('brand_id')) {
            $query->where('product_brand_id', $request->brand_id);
        }

        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->with(['category', 'brand'])
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Get product details
     */
    public function show($id)
    {
        $product = Product::with(['category', 'brand'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Get featured products
     */
    public function featured()
    {
        $products = Product::where('is_visible', true)
            ->where('is_featured', true)
            ->with(['category', 'brand'])
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Get product categories
     */
    public function categories()
    {
        $categories = \App\Models\ProductCategory::all();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Get product brands
     */
    public function brands()
    {
        $brands = \App\Models\ProductBrand::all();

        return response()->json([
            'success' => true,
            'data' => $brands
        ]);
    }
}
