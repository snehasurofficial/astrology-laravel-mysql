<div class="max-w-4xl mx-auto p-6">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Create Email Campaign</h1>
        <p class="text-gray-600">Send bulk emails to your subscribers</p>
    </div>

    <form wire:submit="schedule" class="space-y-6">
        <!-- Campaign Name -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Campaign Details</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Campaign Name*</label>
                    <input 
                        type="text" 
                        wire:model="name"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="e.g., Summer Sale 2026">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Subject*</label>
                    <input 
                        type="text" 
                        wire:model="subject"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        placeholder="e.g., Get 50% Off - Limited Time!">
                    @error('subject') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Content* (HTML)</label>
                    <textarea 
                        wire:model="content"
                        rows="12"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono text-sm"
                        placeholder="<h1>Hello {{name}}</h1><p>Your email content here...</p>"></textarea>
                    @error('content') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    <p class="text-sm text-gray-500 mt-1">Available variables: {{name}}, {{email}}</p>
                </div>
            </div>
        </div>

        <!-- Recipients -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recipients</h3>

            <div class="space-y-4">
                <div>
                    <label class="flex items-center gap-3 p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input 
                            type="radio" 
                            wire:model.live="recipientType" 
                            value="all"
                            class="text-blue-600 focus:ring-blue-500">
                        <div>
                            <p class="font-medium text-gray-900">All Active Subscribers</p>
                            <p class="text-sm text-gray-600">Send to all subscribers in your list</p>
                        </div>
                    </label>
                </div>

                <div>
                    <label class="flex items-center gap-3 p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input 
                            type="radio" 
                            wire:model.live="recipientType" 
                            value="tags"
                            class="text-blue-600 focus:ring-blue-500">
                        <div>
                            <p class="font-medium text-gray-900">By Tags</p>
                            <p class="text-sm text-gray-600">Send to subscribers with specific tags</p>
                        </div>
                    </label>

                    @if($recipientType === 'tags')
                    <div class="mt-3 ml-8">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Tags</label>
                        <div class="flex flex-wrap gap-2">
                            @forelse($availableTags as $tag)
                            <label class="flex items-center gap-2 px-3 py-2 border border-gray-300 rounded-full cursor-pointer hover:bg-gray-50">
                                <input 
                                    type="checkbox" 
                                    wire:model="selectedTags" 
                                    value="{{ $tag }}"
                                    class="rounded text-blue-600 focus:ring-blue-500">
                                <span class="text-sm">{{ $tag }}</span>
                            </label>
                            @empty
                            <p class="text-sm text-gray-500">No tags available</p>
                            @endforelse
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Schedule -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Schedule</h3>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Send At (Optional)</label>
                <input 
                    type="datetime-local" 
                    wire:model="scheduled_at"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <p class="text-sm text-gray-500 mt-1">Leave empty to send immediately after scheduling</p>
                @error('scheduled_at') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center gap-3">
            <button 
                type="submit"
                class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Schedule Campaign
            </button>

            <button 
                type="button"
                wire:click="saveDraft"
                class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300">
                Save as Draft
            </button>

            <a href="{{ route('campaigns.index') }}" wire:navigate class="px-6 py-3 text-gray-600 hover:text-gray-900">
                Cancel
            </a>
        </div>
    </form>
</div>
