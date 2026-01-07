<?php

namespace App\Livewire\Chat;

use App\Services\ChatService;
use Livewire\Component;
use Livewire\Attributes\On;

class UserChat extends Component
{
    public $conversation;
    public $messages = [];
    public $newMessage = '';
    public $isTyping = false;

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
            $this->conversation = $this->chatService->getOrCreateConversation(auth()->id());
            $this->loadMessages();
            $this->chatService->updateOnlineStatus(auth()->id(), true);
        }
    }

    public function loadMessages()
    {
        if ($this->conversation) {
            $this->messages = $this->chatService->getMessages($this->conversation->id);
            $this->chatService->markAsRead($this->conversation->id, auth()->id());
        }
    }

    #[On('echo:chat.{conversation.id},MessageSent')]
    public function messageReceived()
    {
        $this->loadMessages();
    }

    public function sendMessage()
    {
        $this->validate();

        if (!auth()->check()) {
            return;
        }

        try {
            $this->chatService->sendMessage(
                conversationId: $this->conversation->id,
                senderId: auth()->id(),
                message: $this->newMessage,
                senderType: 'user'
            );

            $this->newMessage = '';
            $this->loadMessages();
            
            $this->dispatch('message-sent');
            
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to send message');
        }
    }

    public function typing()
    {
        $this->dispatch('user-typing', conversationId: $this->conversation->id);
    }

    public function render()
    {
        return view('livewire.chat.user-chat');
    }
}
