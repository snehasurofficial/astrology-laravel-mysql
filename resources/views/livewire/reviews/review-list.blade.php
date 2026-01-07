<div class="space-y-6">
    <!-- Filters and Sorting -->
    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="flex flex-wrap gap-4 items-center">
            <div>
                <label class="text-sm font-medium text-gray-700 mr-2">Sort by:</label>
                <select wire:model.live="sortBy" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="recent">Most Recent</option>
                    <option value="helpful">Most Helpful</option>
                    <option value="rating_high">Highest Rating</option>
                    <option value="rating_low">Lowest Rating</option>
                </select>
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700 mr-2">Filter:</label>
                <select wire:model.live="filterRating" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">All Ratings</option>
                    <option value="5">5 Stars</option>
                    <option value="4">4 Stars</option>
                    <option value="3">3 Stars</option>
                    <option value="2">2 Stars</option>
                    <option value="1">1 Star</option>
                </select>
            </div>

            <div class="flex items-center">
                <input type="checkbox" wire:model.live="verifiedOnly" id="verified" class="mr-2">
                <label for="verified" class="text-sm text-gray-700">Verified Purchases Only</label>
            </div>
        </div>
    </div>

    <!-- Reviews List -->
    <div class="space-y-4">
        @forelse($reviews as $review)
        <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between mb-3">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-semibold">
                        {{ strtoupper(substr($review->user->first_name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">{{ $review->user->first_name ?? 'Anonymous' }} {{ $review->user->last_name ?? '' }}</div>
                        <div class="flex items-center gap-2 text-sm text-gray-500">
                            <span>{{ $review->created_at->diffForHumans() }}</span>
                            @if($review->is_verified_purchase)
                            <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded text-xs font-medium">✓ Verified Purchase</span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Star Rating -->
                <div class="flex items-center gap-1">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
            </div>

            @if($review->title)
            <h4 class="font-semibold text-gray-900 mb-2">{{ $review->title }}</h4>
            @endif

            <p class="text-gray-700 mb-4">{{ $review->comment }}</p>

            @if($review->admin_response)
            <div class="mt-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="font-semibold text-blue-900">Admin Response</span>
                </div>
                <p class="text-blue-800">{{ $review->admin_response }}</p>
            </div>
            @endif

            <!-- Helpfulness Buttons -->
            <div class="flex items-center gap-4 mt-4 pt-4 border-t">
                <span class="text-sm text-gray-600">Was this review helpful?</span>
                <div class="flex gap-2">
                    <button 
                        wire:click="markHelpful({{ $review->id }})"
                        class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-gray-50 transition">
                        👍 Yes ({{ $review->helpful_count }})
                    </button>
                    <button 
                        wire:click="markNotHelpful({{ $review->id }})"
                        class="px-3 py-1 text-sm border border-gray-300 rounded hover:bg-gray-50 transition">
                        👎 No ({{ $review->not_helpful_count }})
                    </button>
                </div>
                @if($review->helpful_count + $review->not_helpful_count > 0)
                <span class="text-xs text-gray-500">{{ $review->helpfulness_score }}% found helpful</span>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow-sm p-12 text-center">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
            </svg>
            <p class="text-gray-500">No reviews yet. Be the first to review!</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $reviews->links() }}
    </div>
</div>
