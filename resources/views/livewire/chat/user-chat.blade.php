<div class="bg-white rounded-lg shadow-lg flex flex-col h-[600px] max-w-4xl mx-auto">
    <!-- Header -->
    <div class="bg-blue-600 text-white px-6 py-4 rounded-t-lg flex items-center justify-between">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <div>
                <h3 class="font-semibold">Support Chat</h3>
                @if($conversation && $conversation->admin)
                <p class="text-xs text-blue-100">{{ $conversation->admin->first_name }} {{ $conversation->admin->last_name }}</p>
                @else
                <p class="text-xs text-blue-100">We'll respond shortly</p>
                @endif
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
            <span class="text-sm">Online</span>
        </div>
    </div>

    <!-- Messages Area -->
    <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50" wire:poll.5s="loadMessages">
        @forelse($messages as $message)
        <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
            <div class="max-w-[70%]">
                <div class="flex items-end gap-2 {{ $message->sender_id === auth()->id() ? 'flex-row-reverse' : 'flex-row' }}">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $message->sender_id === auth()->id() ? 'bg-blue-100 text-blue-600' : 'bg-gray-200 text-gray-600' }} flex-shrink-0">
                        {{ strtoupper(substr($message->sender->first_name ?? 'U', 0, 1)) }}
                    </div>
                    <div>
                        <div class="px-4 py-2 rounded-lg {{ $message->sender_id === auth()->id() ? 'bg-blue-600 text-white' : 'bg-white text-gray-900' }} shadow-sm">
                            {{ $message->message }}
                        </div>
                        <p class="text-xs text-gray-500 mt-1 {{ $message->sender_id === auth()->id() ? 'text-right' : 'text-left' }}">
                            {{ $message->created_at->format('h:i A') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-12">
            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <p class="text-gray-500">Start a conversation with our support team</p>
        </div>
        @endforelse
    </div>

    <!-- Input Area -->
    <div class="border-t p-4 bg-white rounded-b-lg">
        <form wire:submit="sendMessage" class="flex gap-3">
            <input 
                type="text" 
                wire:model="newMessage"
                wire:keydown="typing"
                placeholder="Type your message..."
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                autocomplete="off">
            <button 
                type="submit"
                class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                Send
            </button>
        </form>
        @error('newMessage')
            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>
</div>
