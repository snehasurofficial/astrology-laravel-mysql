<div class="max-w-7xl mx-auto p-6">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Email Campaigns</h1>
        <a href="{{ route('campaigns.create') }}" wire:navigate class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Campaign
        </a>
    </div>

    @if(session()->has('success'))
    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    @if(session()->has('error'))
    <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
        {{ session('error') }}
    </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex gap-4">
            <div class="flex-1">
                <input 
                    type="text" 
                    wire:model.live.debounce.300ms="search"
                    placeholder="Search campaigns..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <select wire:model.live="statusFilter" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Statuses</option>
                <option value="draft">Draft</option>
                <option value="scheduled">Scheduled</option>
                <option value="sending">Sending</option>
                <option value="sent">Sent</option>
                <option value="paused">Paused</option>
            </select>
        </div>
    </div>

    <!-- Campaigns List -->
    <div class="space-y-4">
        @forelse($campaigns as $campaign)
        <div class="bg-white rounded-lg shadow hover:shadow-lg transition p-6">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-2">
                        <h3 class="text-xl font-semibold text-gray-900">{{ $campaign->name }}</h3>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                            @if($campaign->status === 'draft') bg-gray-100 text-gray-700
                            @elseif($campaign->status === 'scheduled') bg-blue-100 text-blue-700
                            @elseif($campaign->status === 'sending') bg-yellow-100 text-yellow-700
                            @elseif($campaign->status === 'sent') bg-green-100 text-green-700
                            @elseif($campaign->status === 'paused') bg-orange-100 text-orange-700
                            @endif">
                            {{ ucfirst($campaign->status) }}
                        </span>
                    </div>

                    <p class="text-gray-600 mb-3">{{ $campaign->subject }}</p>

                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Recipients:</span>
                            <span class="font-semibold text-gray-900">{{ number_format($campaign->total_recipients) }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Sent:</span>
                            <span class="font-semibold text-gray-900">{{ number_format($campaign->sent_count) }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Opened:</span>
                            <span class="font-semibold text-green-600">{{ number_format($campaign->opened_count) }} ({{ $campaign->open_rate }}%)</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Clicked:</span>
                            <span class="font-semibold text-blue-600">{{ number_format($campaign->clicked_count) }} ({{ $campaign->click_rate }}%)</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Failed:</span>
                            <span class="font-semibold text-red-600">{{ number_format($campaign->failed_count) }}</span>
                        </div>
                    </div>

                    @if($campaign->scheduled_at)
                    <p class="text-sm text-gray-500 mt-2">
                        Scheduled for: {{ $campaign->scheduled_at->format('M d, Y g:i A') }}
                    </p>
                    @endif

                    @if($campaign->sent_at)
                    <p class="text-sm text-gray-500 mt-2">
                        Sent: {{ $campaign->sent_at->format('M d, Y g:i A') }}
                    </p>
                    @endif
                </div>

                <div class="flex flex-col gap-2 ml-4">
                    <a href="{{ route('campaigns.show', $campaign->id) }}" wire:navigate class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded hover:bg-gray-200">
                        View
                    </a>

                    @if($campaign->status === 'draft')
                    <a href="{{ route('campaigns.edit', $campaign->id) }}" wire:navigate class="px-4 py-2 bg-blue-100 text-blue-700 text-sm font-medium rounded hover:bg-blue-200">
                        Edit
                    </a>
                    @endif

                    @if(in_array($campaign->status, ['scheduled', 'sending']))
                    <button wire:click="sendCampaign({{ $campaign->id }})" class="px-4 py-2 bg-green-100 text-green-700 text-sm font-medium rounded hover:bg-green-200">
                        Send Batch
                    </button>
                    @endif

                    @if($campaign->status === 'scheduled')
                    <button wire:click="pauseCampaign({{ $campaign->id }})" class="px-4 py-2 bg-orange-100 text-orange-700 text-sm font-medium rounded hover:bg-orange-200">
                        Pause
                    </button>
                    @endif

                    @if($campaign->status === 'paused')
                    <button wire:click="resumeCampaign({{ $campaign->id }})" class="px-4 py-2 bg-blue-100 text-blue-700 text-sm font-medium rounded hover:bg-blue-200">
                        Resume
                    </button>
                    @endif

                    @if($campaign->status === 'draft')
                    <button wire:click="deleteCampaign({{ $campaign->id }})" wire:confirm="Are you sure?" class="px-4 py-2 bg-red-100 text-red-700 text-sm font-medium rounded hover:bg-red-200">
                        Delete
                    </button>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-lg shadow p-12 text-center">
            <svg class="w-20 h-20 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No campaigns yet</h3>
            <p class="text-gray-600 mb-4">Create your first email campaign to get started</p>
            <a href="{{ route('campaigns.create') }}" wire:navigate class="inline-block px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">
                Create Campaign
            </a>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($campaigns->hasPages())
    <div class="mt-6">
        {{ $campaigns->links() }}
    </div>
    @endif
</div>
