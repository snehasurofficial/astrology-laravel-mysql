<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Support Chat</h5>
            </div>
            <ul class="breadcrumb ms-3">
                <li class="breadcrumb-item">Chat</li>
                <li class="breadcrumb-item">Admin</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">

                <style>
                    .ac-wrap {
                        height: calc(100vh - 220px);
                        min-height: 640px;
                    }

                    .ac-pane {
                        height: 100%;
                        display: flex;
                        flex-direction: column;
                    }

                    .ac-scroll {
                        overflow: auto;
                    }

                    .ac-jump-btn {
                        position: sticky;
                        bottom: .75rem;
                        display: flex;
                        justify-content: center;
                        pointer-events: none;
                        z-index: 5;
                    }

                    .ac-jump-btn > button {
                        pointer-events: auto;
                    }

                    .ac-avatar {
                        width: 34px;
                        height: 34px;
                        border-radius: 999px;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        font-weight: 700;
                        font-size: .85rem;
                        flex: 0 0 auto;
                    }

                    .ac-bubble {
                        padding: .55rem .75rem;
                        border-radius: .75rem;
                        box-shadow: 0 .125rem .25rem rgba(0,0,0,.06);
                        white-space: pre-wrap;
                        word-break: break-word;
                    }

                    .ac-bubble-me {
                        background: #0d6efd;
                        color: #fff;
                        border-top-right-radius: .35rem;
                    }

                    .ac-bubble-them {
                        background: #fff;
                        color: #212529;
                        border-top-left-radius: .35rem;
                        border: 1px solid rgba(0,0,0,.06);
                    }
                </style>

                <div class="card stretch stretch-full ac-wrap">
                    <div class="card-body p-0">
                        <div class="row g-0 h-100">

                            <!-- Conversations -->
                            <div class="col-lg-4 border-end ac-pane">
                                <div class="p-4 border-bottom">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <h6 class="fw-bold mb-1">Conversations</h6>
                                            <div class="text-muted small">Filter by status and reply quickly</div>
                                        </div>
                                        <span class="badge bg-light text-dark border">Unread: {{ $unreadCount }}</span>
                                    </div>

                                    <div class="btn-group w-100 mt-3" role="group" aria-label="Filter conversations">
                                        <button
                                            type="button"
                                            wire:click="$set('statusFilter', 'active')"
                                            class="btn btn-sm {{ $statusFilter === 'active' ? 'btn-primary' : 'btn-outline-primary' }}"
                                        >
                                            Active
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="$set('statusFilter', 'open')"
                                            class="btn btn-sm {{ $statusFilter === 'open' ? 'btn-primary' : 'btn-outline-primary' }}"
                                        >
                                            Open
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="$set('statusFilter', 'resolved')"
                                            class="btn btn-sm {{ $statusFilter === 'resolved' ? 'btn-primary' : 'btn-outline-primary' }}"
                                        >
                                            Resolved
                                        </button>
                                    </div>
                                </div>

                                <div class="ac-scroll">
                                    <div class="list-group list-group-flush">
                                        @forelse($conversations as $conv)
                                            @php $isSelected = $selectedConversation && $selectedConversation->id === $conv->id; @endphp
                                            <button
                                                type="button"
                                                wire:click="selectConversation({{ $conv->id }})"
                                                class="list-group-item list-group-item-action p-4 {{ $isSelected ? 'active' : '' }}"
                                                style="border-left: {{ $isSelected ? '4px solid #0d6efd' : '4px solid transparent' }};"
                                            >
                                                <div class="d-flex align-items-start justify-content-between gap-2">
                                                    <div class="flex-grow-1" style="min-width: 0;">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <div class="fw-semibold {{ $isSelected ? 'text-white' : '' }}">
                                                                {{ $conv->user->first_name }} {{ $conv->user->last_name }}
                                                            </div>
                                                            @if($conv->unread_count > 0)
                                                                <span class="badge bg-danger">{{ $conv->unread_count }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="small {{ $isSelected ? 'text-white-50' : 'text-muted' }} text-truncate">
                                                            {{ $conv->subject }}
                                                        </div>
                                                        @if($conv->lastMessage)
                                                            <div class="small {{ $isSelected ? 'text-white-50' : 'text-muted' }} text-truncate mt-1">
                                                                {{ $conv->lastMessage->message }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div class="small {{ $isSelected ? 'text-white-50' : 'text-muted' }} text-nowrap">
                                                        {{ $conv->last_message_at?->diffForHumans() }}
                                                    </div>
                                                </div>
                                            </button>
                                        @empty
                                            <div class="p-5 text-center text-muted">
                                                <i class="feather-inbox d-block mb-2" style="font-size: 24px;"></i>
                                                No conversations found
                                            </div>
                                        @endforelse
                                    </div>
                                </div>

                                <div class="p-3 border-top">
                                    {{ $conversations->links() }}
                                </div>
                            </div>

                            <!-- Chat -->
                            <div class="col-lg-8 ac-pane">
                                @if($selectedConversation)
                                    <div class="p-4 border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="ac-avatar" style="background: rgba(13,110,253,.12); color: #0d6efd; border: 1px solid rgba(13,110,253,.15);">
                                                {{ strtoupper(substr($selectedConversation->user->first_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $selectedConversation->user->first_name }} {{ $selectedConversation->user->last_name }}</div>
                                                <div class="text-muted small">{{ $selectedConversation->user->email }}</div>
                                            </div>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button
                                                type="button"
                                                wire:click="closeConversation('resolved')"
                                                class="btn btn-success btn-sm"
                                                wire:loading.attr="disabled"
                                                wire:target="closeConversation"
                                            >
                                                <i class="feather-check-circle me-2"></i>Mark Resolved
                                            </button>
                                            <button
                                                type="button"
                                                wire:click="closeConversation('closed')"
                                                class="btn btn-secondary btn-sm"
                                                wire:loading.attr="disabled"
                                                wire:target="closeConversation"
                                            >
                                                <i class="feather-x-circle me-2"></i>Close
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Messages -->
                                    <div id="acMessages" class="ac-scroll p-4" style="background:#f8f9fa;" wire:poll.3s="loadMessages">
                                        @foreach($messages as $message)
                                            @php $isMe = $message->sender_type === 'admin'; @endphp
                                            <div class="d-flex {{ $isMe ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                                                <div class="d-flex align-items-end gap-2" style="max-width: 78%;">
                                                    @if(!$isMe)
                                                        <div class="ac-avatar bg-light text-secondary border">
                                                            {{ strtoupper(substr($message->sender->first_name, 0, 1)) }}
                                                        </div>
                                                    @endif

                                                    <div>
                                                        <div class="ac-bubble {{ $isMe ? 'ac-bubble-me' : 'ac-bubble-them' }}">
                                                            {{ $message->message }}
                                                        </div>
                                                        <div class="small text-muted mt-1 {{ $isMe ? 'text-end' : '' }}">
                                                            {{ $message->created_at->format('h:i A') }}
                                                            @if($message->is_read) ✓✓ @endif
                                                        </div>
                                                    </div>

                                                    @if($isMe)
                                                        <div class="ac-avatar" style="background: rgba(13,110,253,.12); color: #0d6efd; border: 1px solid rgba(13,110,253,.15);">
                                                            {{ strtoupper(substr($message->sender->first_name, 0, 1)) }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach

                                        <div class="ac-jump-btn">
                                            <button id="acScrollToBottom" type="button" class="btn btn-sm btn-primary" style="display:none;">
                                                <i class="feather-arrow-down me-2"></i>Jump to latest
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Input -->
                                    <div class="p-4 border-top bg-white">
                                        <form wire:submit="sendMessage">
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    wire:model="newMessage"
                                                    placeholder="Type your reply..."
                                                    class="form-control"
                                                    autocomplete="off"
                                                >
                                                <button
                                                    type="submit"
                                                    class="btn btn-primary"
                                                    wire:loading.attr="disabled"
                                                    wire:target="sendMessage"
                                                >
                                                    <span wire:loading wire:target="sendMessage" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                                    <i wire:loading.remove wire:target="sendMessage" class="feather-send me-2"></i>
                                                    Send
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @else
                                    <div class="ac-pane" style="background:#f8f9fa;">
                                        <div class="d-flex align-items-center justify-content-center flex-grow-1 p-5 text-center">
                                            <div>
                                                <i class="feather-message-circle d-block mb-2" style="font-size: 28px; color: #adb5bd;"></i>
                                                <div class="text-muted">Select a conversation to start chatting</div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>

<script>
    (function () {
        const THRESHOLD_PX = 120;

        function getMessagesEl() {
            return document.getElementById('acMessages');
        }

        function getJumpBtn() {
            return document.getElementById('acScrollToBottom');
        }

        function isNearBottom(el) {
            return (el.scrollHeight - el.scrollTop - el.clientHeight) <= THRESHOLD_PX;
        }

        function scrollToBottom(el) {
            el.scrollTop = el.scrollHeight;
        }

        function showJump(show) {
            const btn = getJumpBtn();
            if (!btn) return;
            btn.style.display = show ? '' : 'none';
        }

        function bindIfPresent() {
            const el = getMessagesEl();
            const btn = getJumpBtn();
            if (!el || !btn) return;

            if (!btn.dataset.bound) {
                btn.dataset.bound = '1';
                btn.addEventListener('click', () => {
                    const elNow = getMessagesEl();
                    if (!elNow) return;
                    scrollToBottom(elNow);
                    showJump(false);
                });
            }

            if (!el.dataset.bound) {
                el.dataset.bound = '1';
                el.addEventListener('scroll', () => {
                    const elNow = getMessagesEl();
                    if (!elNow) return;
                    if (isNearBottom(elNow)) showJump(false);
                });
            }

            // Initial scroll when messages area appears (e.g., after selecting conversation)
            requestAnimationFrame(() => {
                const elNow = getMessagesEl();
                if (!elNow) return;
                scrollToBottom(elNow);
                showJump(false);
            });
        }

        function init() {
            bindIfPresent();

            document.addEventListener('livewire:init', () => {
                if (!window.Livewire || !Livewire.hook) return;

                Livewire.hook('commit', ({ succeed }) => {
                    const elBefore = getMessagesEl();
                    const wasNear = elBefore ? isNearBottom(elBefore) : true;

                    succeed(() => {
                        bindIfPresent();
                        const elAfter = getMessagesEl();
                        if (!elAfter) return;
                        requestAnimationFrame(() => {
                            if (wasNear) {
                                scrollToBottom(elAfter);
                                showJump(false);
                            } else {
                                showJump(true);
                            }
                        });
                    });
                });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
</script>
