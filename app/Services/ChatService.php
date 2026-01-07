<?php

namespace App\Services;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\UserOnlineStatus;
use Illuminate\Support\Facades\DB;

class ChatService
{
    /**
     * Create or get existing conversation
     */
    public function getOrCreateConversation(int $userId, ?string $subject = null): ChatConversation
    {
        // Check for existing open/active conversation
        $conversation = ChatConversation::where('user_id', $userId)
            ->active()
            ->first();

        if (!$conversation) {
            $conversation = ChatConversation::create([
                'user_id' => $userId,
                'subject' => $subject ?? 'Support Request',
                'status' => 'open',
                'last_message_at' => now(),
            ]);

            // Notify admins
            app(NotificationService::class)->sendToAdmins(
                title: 'New Chat Conversation',
                message: "A new support conversation has been started",
                type: 'chat',
                relatedId: $conversation->id,
                relatedType: 'App\Models\ChatConversation'
            );
        }

        return $conversation;
    }

    /**
     * Send a message
     */
    public function sendMessage(
        int $conversationId,
        int $senderId,
        string $message,
        string $senderType = 'user',
        ?string $attachment = null
    ): ChatMessage {
        DB::beginTransaction();

        try {
            $conversation = ChatConversation::findOrFail($conversationId);

            $chatMessage = ChatMessage::create([
                'conversation_id' => $conversationId,
                'sender_id' => $senderId,
                'sender_type' => $senderType,
                'message' => $message,
                'attachment' => $attachment,
            ]);

            // Update conversation
            $conversation->update([
                'last_message_at' => now(),
                'status' => $senderType === 'admin' ? 'active' : $conversation->status,
            ]);

            // If admin replies, assign them to conversation
            if ($senderType === 'admin' && !$conversation->admin_id) {
                $conversation->update(['admin_id' => $senderId]);
            }

            // Send notification to recipient
            $recipientId = $senderType === 'admin' ? $conversation->user_id : $conversation->admin_id;
            
            if ($recipientId) {
                app(NotificationService::class)->send(
                    userId: $recipientId,
                    title: 'New Chat Message',
                    message: substr($message, 0, 50) . (strlen($message) > 50 ? '...' : ''),
                    type: 'chat',
                    relatedId: $conversationId,
                    relatedType: 'App\Models\ChatConversation'
                );
            }

            DB::commit();

            return $chatMessage;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get conversation messages
     */
    public function getMessages(int $conversationId, int $limit = 50)
    {
        return ChatMessage::where('conversation_id', $conversationId)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Mark messages as read
     */
    public function markAsRead(int $conversationId, int $userId): int
    {
        return ChatMessage::where('conversation_id', $conversationId)
            ->where('sender_id', '!=', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    /**
     * Assign admin to conversation
     */
    public function assignAdmin(int $conversationId, int $adminId): ChatConversation
    {
        $conversation = ChatConversation::findOrFail($conversationId);
        
        $conversation->update([
            'admin_id' => $adminId,
            'status' => 'active',
        ]);

        // Notify user
        app(NotificationService::class)->send(
            userId: $conversation->user_id,
            title: 'Support Agent Assigned',
            message: 'A support agent has been assigned to your conversation',
            type: 'chat',
            relatedId: $conversationId,
            relatedType: 'App\Models\ChatConversation'
        );

        return $conversation->fresh();
    }

    /**
     * Close conversation
     */
    public function closeConversation(int $conversationId, string $status = 'resolved'): ChatConversation
    {
        $conversation = ChatConversation::findOrFail($conversationId);
        
        $conversation->update(['status' => $status]);

        // Notify user
        app(NotificationService::class)->send(
            userId: $conversation->user_id,
            title: 'Conversation ' . ucfirst($status),
            message: "Your support conversation has been marked as {$status}",
            type: 'chat',
            relatedId: $conversationId,
            relatedType: 'App\Models\ChatConversation'
        );

        return $conversation;
    }

    /**
     * Get admin conversations
     */
    public function getAdminConversations(int $adminId, string $status = 'all')
    {
        $query = ChatConversation::with(['user', 'lastMessage'])
            ->when($status !== 'all', fn($q) => $q->where('status', $status))
            ->orderByDesc('last_message_at');

        return $query->paginate(20);
    }

    /**
     * Get user conversations
     */
    public function getUserConversations(int $userId)
    {
        return ChatConversation::where('user_id', $userId)
            ->with(['admin', 'lastMessage'])
            ->orderByDesc('last_message_at')
            ->get();
    }

    /**
     * Update user online status
     */
    public function updateOnlineStatus(int $userId, bool $isOnline): void
    {
        UserOnlineStatus::updateStatus($userId, $isOnline);
    }

    /**
     * Check if user is online
     */
    public function isUserOnline(int $userId): bool
    {
        $status = UserOnlineStatus::where('user_id', $userId)->first();
        
        if (!$status) {
            return false;
        }

        // Consider online if last seen within 5 minutes
        if ($status->is_online) {
            return $status->last_seen_at->gt(now()->subMinutes(5));
        }

        return false;
    }

    /**
     * Get unread count for user
     */
    public function getUnreadCount(int $userId, bool $isAdmin = false): int
    {
        if ($isAdmin) {
            return ChatMessage::whereHas('conversation', function($q) use ($userId) {
                $q->where('admin_id', $userId)->orWhereNull('admin_id');
            })
            ->where('sender_type', 'user')
            ->where('is_read', false)
            ->count();
        }

        return ChatMessage::whereHas('conversation', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->where('sender_type', 'admin')
        ->where('is_read', false)
        ->count();
    }
}
