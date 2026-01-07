<div>
    @if($canReview)
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        @if(!$showForm)
        <button 
            wire:click="toggleForm"
            class="w-full px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
            Write a Review
        </button>
        @else
        <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Write Your Review</h3>
            
            @if($isVerified)
            <div class="mb-4 p-3 bg-green-50 border border-green-200 rounded text-sm text-green-800">
                ✓ You are writing as a verified purchaser
            </div>
            @endif

            <form wire:submit="submit">
                <!-- Rating -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Rating *</label>
                    <div class="flex gap-2">
                        @for($i = 1; $i <= 5; $i++)
                        <button 
                            type="button"
                            wire:click="$set('rating', {{ $i }})"
                            class="transition">
                            <svg class="w-8 h-8 {{ $i <= $rating ? 'text-yellow-400' : 'text-gray-300' }} hover:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </button>
                        @endfor
                        <span class="ml-2 text-gray-600">{{ $rating }} star{{ $rating > 1 ? 's' : '' }}</span>
                    </div>
                    @error('rating') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Title -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Review Title (Optional)</label>
                    <input 
                        type="text" 
                        wire:model="title" 
                        placeholder="e.g., Excellent product!"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @error('title') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Comment -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Your Review * (min 20 characters)</label>
                    <textarea 
                        wire:model="comment" 
                        rows="5"
                        placeholder="Share your experience..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    <div class="text-sm text-gray-500 mt-1">{{ strlen($comment) }} / 1000 characters</div>
                    @error('comment') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <!-- Actions -->
                <div class="flex gap-3">
                    <button 
                        type="submit"
                        class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition">
                        Submit Review
                    </button>
                    <button 
                        type="button"
                        wire:click="toggleForm"
                        class="px-6 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>
    @elseif($reason === 'already_reviewed')
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <p class="text-blue-800">You have already reviewed this item</p>
    </div>
    @elseif($reason === 'no_purchase')
    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <p class="text-yellow-800">You need to purchase/book this item before you can review it</p>
    </div>
    @endif

    @if(session()->has('success'))
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
        <p class="text-green-800">{{ session('success') }}</p>
    </div>
    @endif

    @if(session()->has('error'))
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <p class="text-red-800">{{ session('error') }}</p>
    </div>
    @endif
</div>
