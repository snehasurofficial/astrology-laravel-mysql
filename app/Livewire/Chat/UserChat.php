<?php

namespace App\Livewire\Chat;

use App\Services\ChatService;
use Livewire\Component;
use Livewire\Attributes\On;

class UserChat extends Component
{
    public $conversation;
    public int $conversationId = 0;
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
            $this->conversationId = (int) ($this->conversation?->id ?? 0);
            $this->loadMessages();
            $this->chatService->updateOnlineStatus(auth()->id(), true);
        }
    }

    public function loadMessages()
    {
        if ($this->conversationId > 0) {
            $this->messages = $this->chatService->getMessages($this->conversationId);
            $this->chatService->markAsRead($this->conversationId, auth()->id());
        }
    }

    #[On('echo:chat.{conversationId},MessageSent')]
    public function messageReceived()
    {
        if ($this->conversationId > 0) {
            $this->loadMessages();
        }
    }

    public function sendMessage()
    {
        $this->validate();

        if (!auth()->check()) {
            return;
        }

        try {
            $this->chatService->sendMessage(
                conversationId: $this->conversationId,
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
        if ($this->conversationId > 0) {
            $this->dispatch('user-typing', conversationId: $this->conversationId);
        }
    }

    public function render()
    {
        return view('livewire.chat.user-chat');
    }
}
