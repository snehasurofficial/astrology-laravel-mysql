<div class="max-w-7xl mx-auto p-6">
    <div class="flex flex-col lg:flex-row gap-6">
        <!-- Filters Sidebar -->
        <div class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow p-6 sticky top-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Filters</h3>
                    @if($search || $category_id || $brand_id || $min_price || $max_price || $in_stock)
                    <button 
                        wire:click="resetFilters"
                        class="text-sm text-blue-600 hover:text-blue-700">
                        Clear all
                    </button>
                    @endif
                </div>

                <div class="space-y-6">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                        <input 
                            type="text" 
                            wire:model.live.debounce.500ms="search"
                            placeholder="Product name..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select 
                            wire:model.live="category_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Brand -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Brand</label>
                        <select 
                            wire:model.live="brand_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Brands</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
                        <div class="flex gap-2">
                            <input 
                                type="number" 
                                wire:model.live.debounce.500ms="min_price"
                                placeholder="Min"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <input 
                                type="number" 
                                wire:model.live.debounce.500ms="max_price"
                                placeholder="Max"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>

                    <!-- Availability -->
                    <div>
                        <label class="flex items-center gap-2">
                            <input 
                                type="checkbox" 
                                wire:model.live="in_stock"
                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm text-gray-700">In Stock Only</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="flex-1">
            <!-- Sort & Count -->
            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-600">
                        Found <span class="font-semibold">{{ $products->total() }}</span> products
                    </p>

                    <div class="flex items-center gap-3">
                        <label class="text-sm text-gray-700">Sort by:</label>
                        <select 
                            wire:model.live="sort_by"
                            class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="created_at">Newest</option>
                            <option value="name">Name</option>
                            <option value="price">Price</option>
                            <option value="stock_quantity">Stock</option>
                        </select>

                        <select 
                            wire:model.live="sort_order"
                            class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="asc">Ascending</option>
                            <option value="desc">Descending</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            @if($products->count() > 0)
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                @foreach($products as $product)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
                    <!-- Image -->
                    <div class="aspect-square bg-gray-200 rounded-t-lg overflow-hidden">
                        @if($product->image)
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                        @endif
                    </div>

                    <!-- Details -->
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 mb-2">{{ $product->name }}</h3>
                        
                        @if($product->short_description)
                        <p class="text-sm text-gray-600 mb-3">{{ Str::limit($product->short_description, 80) }}</p>
                        @endif

                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold text-blue-600">₹{{ number_format($product->price, 2) }}</span>
                            
                            @if($product->stock_quantity > 0)
                            <span class="text-xs text-green-600 font-medium">In Stock ({{ $product->stock_quantity }})</span>
                            @else
                            <span class="text-xs text-red-600 font-medium">Out of Stock</span>
                            @endif
                        </div>

                        <a href="{{ route('products.show', $product->id) }}" 
                           class="block w-full mt-4 px-4 py-2 bg-blue-600 text-white text-center font-semibold rounded-md hover:bg-blue-700 transition">
                            View Details
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $products->links() }}
            </div>

            @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No products found</h3>
                <p class="text-gray-600 mb-4">Try adjusting your search or filters</p>
                <button 
                    wire:click="resetFilters"
                    class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Reset Filters
                </button>
            </div>
            @endif
        </div>
    </div>
</div>
