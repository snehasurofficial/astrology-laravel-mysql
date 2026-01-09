<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Course;
use App\Models\Astrologer;
use App\Models\Order;
use App\Models\Booking;
use Illuminate\Support\Collection;

class SearchService
{
    /**
     * Global search across all entities
     */
    public function globalSearch(string $query, array $types = [], int $limit = 10): array
    {
        $results = [];

        if (empty($types) || in_array('products', $types)) {
            $results['products'] = $this->searchProducts($query, $limit);
        }

        if (empty($types) || in_array('courses', $types)) {
            $results['courses'] = $this->searchCourses($query, $limit);
        }

        if (empty($types) || in_array('astrologers', $types)) {
            $results['astrologers'] = $this->searchAstrologers($query, $limit);
        }

        if (empty($types) || in_array('orders', $types)) {
            $results['orders'] = $this->searchOrders($query, $limit);
        }

        if (empty($types) || in_array('bookings', $types)) {
            $results['bookings'] = $this->searchBookings($query, $limit);
        }

        return $results;
    }

    /**
     * Search products
     */
    public function searchProducts(string $query, int $limit = 20): Collection
    {
        return Product::where(function($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('long_description', 'like', "%{$query}%")
              ->orWhere('sort_description', 'like', "%{$query}%")
              ->orWhere('sku', 'like', "%{$query}%");
        })
        ->where('is_visible', true)
        ->limit($limit)
        ->get();
    }

    /**
     * Search courses
     */
    public function searchCourses(string $query, int $limit = 20): Collection
    {
        return Course::where(function($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('summary', 'like', "%{$query}%");
             // ->orWhere('short_description', 'like', "%{$query}%")
        })
        ->where('status', 'published')
        ->limit($limit)
        ->get();
    }

    /**
     * Search astrologers
     */
    public function searchAstrologers(string $query, int $limit = 20): Collection
    {
                return Astrologer::where(function($q) use ($query) {
                        $q->where('name', 'like', "%{$query}%");
                          //  ->orWhere('specialization', 'like', "%{$query}%")
                           // ->orWhere('bio', 'like', "%{$query}%");
                })
                ->where('is_active', true)
                ->limit($limit)
                ->get();
    }

    /**
     * Search orders
     */
    public function searchOrders(string $query, int $limit = 20): Collection
    {
        return Order::where(function($q) use ($query) {
            $q->where('order_number', 'like', "%{$query}%")
              ->orWhereHas('user', function($uq) use ($query) {
                  $uq->where('first_name', 'like', "%{$query}%")
                     ->orWhere('last_name', 'like', "%{$query}%")
                     ->orWhere('email', 'like', "%{$query}%");
              });
        })
        ->with('user')
        ->orderByDesc('created_at')
        ->limit($limit)
        ->get();
    }

    /**
     * Search bookings
     */
    public function searchBookings(string $query, int $limit = 20): Collection
    {
        return Booking::where(function($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('phone', 'like', "%{$query}%")
              ->orWhere('email', 'like', "%{$query}%")
              ->orWhereHas('astrologer', function($aq) use ($query) {
                  $aq->where('name', 'like', "%{$query}%");
              });
        })
        ->with(['astrologer', 'user'])
        ->orderByDesc('created_at')
        ->limit($limit)
        ->get();
    }

    /**
     * Advanced product search with filters
     */
    public function advancedProductSearch(array $filters)
    {
        $query = Product::query();

        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'like', "%{$filters['search']}%")
                  ->orWhere('description', 'like', "%{$filters['search']}%");
            });
        }

        if (!empty($filters['category_id'])) {
            $query->where('product_category_id', $filters['category_id']);
        }

        if (!empty($filters['brand_id'])) {
            $query->where('product_brand_id', $filters['brand_id']);
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['in_stock'])) {
            $query->where('stock_quantity', '>', 0);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';

        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($filters['per_page'] ?? 20);
    }

    /**
     * Advanced course search with filters
     */
    public function advancedCourseSearch(array $filters)
    {
        $query = Course::query();

        if (!empty($filters['search'])) {
            $query->where(function($q) use ($filters) {
                $q->where('title', 'like', "%{$filters['search']}%")
                  ->orWhere('description', 'like', "%{$filters['search']}%");
            });
        }

        if (!empty($filters['category_id'])) {
            $query->where('course_category_id', $filters['category_id']);
        }

        if (!empty($filters['instructor_id'])) {
            $query->where('instructor_id', $filters['instructor_id']);
        }

        if (!empty($filters['level'])) {
            $query->where('level', $filters['level']);
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';

        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($filters['per_page'] ?? 20);
    }

    /**
     * Get search suggestions
     */
    public function getSuggestions(string $query, string $type = 'all', int $limit = 5): array
    {
        $suggestions = [];

        if ($type === 'all' || $type === 'products') {
            $suggestions['products'] = Product::where('name', 'like', "%{$query}%")
                ->where('is_visible', true)
                ->limit($limit)
                ->pluck('name')
                ->toArray();
        }

        if ($type === 'all' || $type === 'courses') {
            $suggestions['courses'] = Course::where('title', 'like', "%{$query}%")
                ->where('status', 'published')
                ->limit($limit)
                ->pluck('title')
                ->toArray();
        }

        if ($type === 'all' || $type === 'astrologers') {
            $suggestions['astrologers'] = Astrologer::where('name', 'like', "%{$query}%")
                ->where('is_active', true)
                ->limit($limit)
                ->pluck('name')
                ->toArray();
        }

        return $suggestions;
    }
}
