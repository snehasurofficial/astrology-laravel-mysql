<?php

namespace App\Livewire\Chat;

use App\Models\ChatConversation;
use App\Services\ChatService;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class AdminChat extends Component
{
    use WithPagination;

    public $selectedConversation;
    public int $selectedConversationId = 0;
    public $messages = [];
    public $newMessage = '';
    public $statusFilter = 'active';

    protected $rules = [
        'newMessage' => 'required|string|max:1000',
    ];

    protected ChatService $chatService;

    public function boot(ChatService $chatService)
    {
        $this->chatService = $chatService;
    }

    public function mount()
    {
        if (auth()->check()) {
            $this->chatService->updateOnlineStatus(auth()->id(), true);
        }
    }

    public function selectConversation($conversationId)
    {
        $this->selectedConversation = ChatConversation::with('user')->find($conversationId);
        $this->selectedConversationId = (int) ($this->selectedConversation?->id ?? 0);
        
        if ($this->selectedConversation) {
            $this->loadMessages();
            
            // Assign admin if not assigned
            if (!$this->selectedConversation->admin_id) {
                $this->chatService->assignAdmin($conversationId, auth()->id());
            }
        }
    }

    public function loadMessages()
    {
        if ($this->selectedConversationId > 0) {
            $this->messages = $this->chatService->getMessages($this->selectedConversationId);
            $this->chatService->markAsRead($this->selectedConversationId, auth()->id());
        }
    }

    #[On('echo:chat.{selectedConversationId},MessageSent')]
    public function messageReceived()
    {
        if ($this->selectedConversationId > 0) {
            $this->loadMessages();
        }
    }

    public function sendMessage()
    {
        $this->validate();

        if ($this->selectedConversationId <= 0) {
            return;
        }

        try {
            $this->chatService->sendMessage(
                conversationId: $this->selectedConversationId,
                senderId: auth()->id(),
                message: $this->newMessage,
                senderType: 'admin'
            );

            $this->newMessage = '';
            $this->loadMessages();
            
            $this->dispatch('message-sent');
            
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to send message');
        }
    }

    public function closeConversation($status = 'resolved')
    {
        if ($this->selectedConversationId > 0) {
            $this->chatService->closeConversation($this->selectedConversationId, $status);
            $this->selectedConversation = null;
            $this->selectedConversationId = 0;
            $this->messages = [];
        }
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $conversations = $this->chatService->getAdminConversations(
            auth()->id(),
            $this->statusFilter
        );

        $unreadCount = $this->chatService->getUnreadCount(auth()->id(), true);

        return view('livewire.chat.admin-chat', [
            'conversations' => $conversations,
            'unreadCount' => $unreadCount,
        ]);
    }
}
