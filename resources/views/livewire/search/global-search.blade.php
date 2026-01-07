<div class="max-w-6xl mx-auto p-6">
    <!-- Search Bar -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <form wire:submit="search" class="relative">
            <div class="flex gap-3">
                <div class="flex-1 relative">
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="query"
                        placeholder="Search products, courses, astrologers..."
                        class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-lg"
                        autocomplete="off">
                    
                    @if($query)
                    <button 
                        type="button"
                        wire:click="clearSearch"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                    @endif

                    <!-- Suggestions Dropdown -->
                    @if(!empty($suggestions) && !$showResults)
                    <div class="absolute z-10 w-full bg-white mt-2 rounded-lg shadow-lg border">
                        @foreach($suggestions as $type => $items)
                        @if(!empty($items))
                        <div class="p-2">
                            <p class="text-xs font-semibold text-gray-500 uppercase px-3 py-1">{{ ucfirst($type) }}</p>
                            @foreach($items as $item)
                            <button 
                                type="button"
                                wire:click="$set('query', '{{ $item }}')"
                                class="w-full text-left px-3 py-2 hover:bg-gray-100 rounded text-gray-700">
                                {{ $item }}
                            </button>
                            @endforeach
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @endif
                </div>

                <button 
                    type="submit"
                    class="px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Search
                </button>
            </div>

            <!-- Filters -->
            <div class="flex gap-3 mt-4">
                <label class="flex items-center gap-2">
                    <input type="checkbox" wire:model="selectedTypes" value="products" class="rounded">
                    <span class="text-sm text-gray-700">Products</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" wire:model="selectedTypes" value="courses" class="rounded">
                    <span class="text-sm text-gray-700">Courses</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="checkbox" wire:model="selectedTypes" value="astrologers" class="rounded">
                    <span class="text-sm text-gray-700">Astrologers</span>
                </label>
            </div>
        </form>
    </div>

    <!-- Results -->
    @if($showResults)
    <div class="space-y-6">
        <!-- Products -->
        @if(!empty($results['products']) && $results['products']->isNotEmpty())
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Products ({{ $results['products']->count() }})</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($results['products'] as $product)
                <a href="{{ route('products.show', $product->id) }}" class="flex gap-4 p-4 border rounded-lg hover:shadow-md transition">
                    @if($product->image)
                    <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-20 h-20 object-cover rounded">
                    @else
                    <div class="w-20 h-20 bg-gray-200 rounded flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    @endif
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-900">{{ $product->name }}</h4>
                        <p class="text-sm text-gray-600">₹{{ number_format($product->price, 2) }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Courses -->
        @if(!empty($results['courses']) && $results['courses']->isNotEmpty())
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Courses ({{ $results['courses']->count() }})</h3>
            <div class="space-y-4">
                @foreach($results['courses'] as $course)
                <a href="{{ route('courses.show', $course->id) }}" class="flex gap-4 p-4 border rounded-lg hover:shadow-md transition">
                    <div>
                        <h4 class="font-semibold text-gray-900">{{ $course->title }}</h4>
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($course->short_description, 100) }}</p>
                        <div class="flex items-center gap-3 mt-2">
                            <span class="text-blue-600 font-semibold">₹{{ number_format($course->price, 2) }}</span>
                            <span class="text-xs text-gray-500">{{ $course->level }}</span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Astrologers -->
        @if(!empty($results['astrologers']) && $results['astrologers']->isNotEmpty())
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-semibold text-gray-900 mb-4">Astrologers ({{ $results['astrologers']->count() }})</h3>
            <div class="grid md:grid-cols-2 gap-4">
                @foreach($results['astrologers'] as $astrologer)
                <a href="{{ route('astrologers.show', $astrologer->id) }}" class="flex gap-4 p-4 border rounded-lg hover:shadow-md transition">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 font-semibold text-xl">
                        {{ strtoupper(substr($astrologer->name, 0, 1)) }}
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">{{ $astrologer->name }}</h4>
                        <p class="text-sm text-gray-600">{{ $astrologer->specialization }}</p>
                        @if($astrologer->rate)
                        <p class="text-sm text-blue-600 mt-1">₹{{ $astrologer->rate }}/session</p>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        @if(empty($results) || (
            (!empty($results['products']) && $results['products']->isEmpty()) &&
            (!empty($results['courses']) && $results['courses']->isEmpty()) &&
            (!empty($results['astrologers']) && $results['astrologers']->isEmpty())
        ))
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No results found</h3>
            <p class="text-gray-600">Try adjusting your search or filters</p>
        </div>
        @endif
    </div>
    @endif
</div>
