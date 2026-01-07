<div class="max-w-7xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Subscribers</h1>
    </div>

    @if(session()->has('success'))
    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    <!-- Add Subscriber Form -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Add New Subscriber</h3>
        <form wire:submit="addSubscriber" class="grid md:grid-cols-4 gap-4">
            <div>
                <input 
                    type="email" 
                    wire:model="newEmail"
                    placeholder="Email*"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                @error('newEmail') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <input 
                    type="text" 
                    wire:model="newName"
                    placeholder="Name (optional)"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <input 
                    type="text" 
                    wire:model="newTags"
                    placeholder="Tags (comma-separated)"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">
                Add Subscriber
            </button>
        </form>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex gap-4">
            <div class="flex-1">
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search by email or name..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <select wire:model.live="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Statuses</option>
                <option value="active">Active</option>
                <option value="unsubscribed">Unsubscribed</option>
                <option value="bounced">Bounced</option>
            </select>
        </div>
    </div>

    <!-- Subscribers Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subscriber</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tags</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subscribed</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($subscribers as $subscriber)
                <tr>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $subscriber->email }}</div>
                        @if($subscriber->name)
                        <div class="text-sm text-gray-500">{{ $subscriber->name }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap gap-1">
                            @if($subscriber->tags)
                            @foreach($subscriber->tags as $tag)
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded">{{ $tag }}</span>
                            @endforeach
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            @if($subscriber->status === 'active') bg-green-100 text-green-700
                            @elseif($subscriber->status === 'unsubscribed') bg-gray-100 text-gray-700
                            @else bg-red-100 text-red-700
                            @endif">
                            {{ ucfirst($subscriber->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $subscriber->subscribed_at ? $subscriber->subscribed_at->format('M d, Y') : '-' }}
                    </td>
                    <td class="px-6 py-4 text-right text-sm space-x-2">
                        @if($subscriber->status === 'active')
                        <button wire:click="unsubscribe({{ $subscriber->id }})" class="text-orange-600 hover:text-orange-900">
                            Unsubscribe
                        </button>
                        @else
                        <button wire:click="resubscribe({{ $subscriber->id }})" class="text-green-600 hover:text-green-900">
                            Reactivate
                        </button>
                        @endif
                        <button wire:click="deleteSubscriber({{ $subscriber->id }})" wire:confirm="Are you sure?" class="text-red-600 hover:text-red-900">
                            Delete
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        No subscribers found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($subscribers->hasPages())
    <div class="mt-6">
        {{ $subscribers->links() }}
    </div>
    @endif
</div>
