<div class="max-w-7xl mx-auto p-6">
    <div class="flex flex-col lg:flex-row gap-6">
        <!-- Filters Sidebar -->
        <div class="lg:w-64 flex-shrink-0">
            <div class="bg-white rounded-lg shadow p-6 sticky top-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Filters</h3>
                    @if($search || $category_id || $instructor_id || $level || $min_price || $max_price)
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
                            placeholder="Course title..."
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

                    <!-- Instructor -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Instructor</label>
                        <select 
                            wire:model.live="instructor_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Instructors</option>
                            @foreach($instructors as $instructor)
                            <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Level -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Level</label>
                        <select 
                            wire:model.live="level"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Levels</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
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
                </div>
            </div>
        </div>

        <!-- Courses Grid -->
        <div class="flex-1">
            <!-- Sort & Count -->
            <div class="bg-white rounded-lg shadow p-4 mb-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-600">
                        Found <span class="font-semibold">{{ $courses->total() }}</span> courses
                    </p>

                    <div class="flex items-center gap-3">
                        <label class="text-sm text-gray-700">Sort by:</label>
                        <select 
                            wire:model.live="sort_by"
                            class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="created_at">Newest</option>
                            <option value="title">Title</option>
                            <option value="price">Price</option>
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

            <!-- Courses List -->
            @if($courses->count() > 0)
            <div class="space-y-6 mb-6">
                @foreach($courses as $course)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition">
                    <div class="flex gap-6 p-6">
                        <!-- Thumbnail -->
                        <div class="w-48 h-32 bg-gray-200 rounded-lg flex-shrink-0 overflow-hidden">
                            @if($course->thumbnail)
                            <img src="{{ $course->thumbnail }}" alt="{{ $course->title }}" class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            @endif
                        </div>

                        <!-- Details -->
                        <div class="flex-1">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900">{{ $course->title }}</h3>
                                    @if($course->instructor)
                                    <p class="text-sm text-gray-600 mt-1">by {{ $course->instructor->name }}</p>
                                    @endif
                                </div>
                                <span class="text-2xl font-bold text-blue-600">₹{{ number_format($course->price, 2) }}</span>
                            </div>

                            @if($course->short_description)
                            <p class="text-gray-700 mb-3">{{ Str::limit($course->short_description, 150) }}</p>
                            @endif

                            <div class="flex items-center gap-4 mb-4">
                                <span class="px-3 py-1 bg-blue-100 text-blue-700 text-xs font-semibold rounded-full">
                                    {{ ucfirst($course->level) }}
                                </span>
                                @if($course->duration)
                                <span class="flex items-center gap-1 text-sm text-gray-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $course->duration }}
                                </span>
                                @endif
                            </div>

                            <a href="{{ route('courses.show', $course->id) }}" 
                               class="inline-block px-6 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition">
                                View Course
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $courses->links() }}
            </div>

            @else
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No courses found</h3>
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
