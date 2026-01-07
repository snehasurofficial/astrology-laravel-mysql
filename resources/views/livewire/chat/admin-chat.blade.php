<div class="flex h-screen bg-gray-100">
    <!-- Conversations List -->
    <div class="w-1/3 bg-white border-r flex flex-col">
        <!-- Header -->
        <div class="p-4 border-b">
            <h2 class="text-xl font-semibold text-gray-900">Support Chat</h2>
            <div class="flex gap-2 mt-3">
                <button 
                    wire:click="$set('statusFilter', 'active')"
                    class="px-3 py-1 text-sm rounded {{ $statusFilter === 'active' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Active ({{ $unreadCount }})
                </button>
                <button 
                    wire:click="$set('statusFilter', 'open')"
                    class="px-3 py-1 text-sm rounded {{ $statusFilter === 'open' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Open
                </button>
                <button 
                    wire:click="$set('statusFilter', 'resolved')"
                    class="px-3 py-1 text-sm rounded {{ $statusFilter === 'resolved' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Resolved
                </button>
            </div>
        </div>

        <!-- Conversations -->
        <div class="flex-1 overflow-y-auto">
            @forelse($conversations as $conv)
            <div 
                wire:click="selectConversation({{ $conv->id }})"
                class="p-4 border-b hover:bg-gray-50 cursor-pointer {{ $selectedConversation && $selectedConversation->id === $conv->id ? 'bg-blue-50 border-l-4 border-l-blue-600' : '' }}">
                <div class="flex items-start justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <h4 class="font-semibold text-gray-900">{{ $conv->user->first_name }} {{ $conv->user->last_name }}</h4>
                            @if($conv->unread_count > 0)
                            <span class="px-2 py-0.5 bg-red-500 text-white text-xs rounded-full">{{ $conv->unread_count }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600 truncate">{{ $conv->subject }}</p>
                        @if($conv->lastMessage)
                        <p class="text-xs text-gray-500 mt-1 truncate">{{ $conv->lastMessage->message }}</p>
                        @endif
                    </div>
                    <div class="text-xs text-gray-500">
                        {{ $conv->last_message_at?->diffForHumans() }}
                    </div>
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-gray-500">
                No conversations found
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t">
            {{ $conversations->links() }}
        </div>
    </div>

    <!-- Chat Area -->
    <div class="flex-1 flex flex-col">
        @if($selectedConversation)
        <!-- Chat Header -->
        <div class="bg-white border-b p-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-semibold">
                    {{ strtoupper(substr($selectedConversation->user->first_name, 0, 1)) }}
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $selectedConversation->user->first_name }} {{ $selectedConversation->user->last_name }}</h3>
                    <p class="text-sm text-gray-500">{{ $selectedConversation->user->email }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                <button 
                    wire:click="closeConversation('resolved')"
                    class="px-4 py-2 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                    Mark Resolved
                </button>
                <button 
                    wire:click="closeConversation('closed')"
                    class="px-4 py-2 bg-gray-600 text-white text-sm rounded hover:bg-gray-700">
                    Close
                </button>
            </div>
        </div>

        <!-- Messages -->
        <div class="flex-1 overflow-y-auto p-6 space-y-4 bg-gray-50" wire:poll.3s="loadMessages">
            @foreach($messages as $message)
            <div class="flex {{ $message->sender_type === 'admin' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[70%]">
                    <div class="flex items-end gap-2 {{ $message->sender_type === 'admin' ? 'flex-row-reverse' : 'flex-row' }}">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center {{ $message->sender_type === 'admin' ? 'bg-blue-100 text-blue-600' : 'bg-gray-200 text-gray-600' }} flex-shrink-0">
                            {{ strtoupper(substr($message->sender->first_name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="px-4 py-2 rounded-lg {{ $message->sender_type === 'admin' ? 'bg-blue-600 text-white' : 'bg-white text-gray-900' }} shadow-sm">
                                {{ $message->message }}
                            </div>
                            <p class="text-xs text-gray-500 mt-1 {{ $message->sender_type === 'admin' ? 'text-right' : 'text-left' }}">
                                {{ $message->created_at->format('h:i A') }}
                                @if($message->is_read) ✓✓ @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Input -->
        <div class="border-t p-4 bg-white">
            <form wire:submit="sendMessage" class="flex gap-3">
                <input 
                    type="text" 
                    wire:model="newMessage"
                    placeholder="Type your reply..."
                    class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <button 
                    type="submit"
                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Send
                </button>
            </form>
        </div>
        @else
        <div class="flex-1 flex items-center justify-center bg-gray-50">
            <div class="text-center">
                <svg class="w-24 h-24 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                <p class="text-gray-500 text-lg">Select a conversation to start chatting</p>
            </div>
        </div>
        @endif
    </div>
</div>
