<div class="nxl-content">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-header-left d-flex align-items-center">
            <div class="page-header-title">
                <h5 class="m-b-10">Support Chat</h5>
            </div>
            <ul class="breadcrumb ms-3">
                <li class="breadcrumb-item">Chat</li>
                <li class="breadcrumb-item">Support</li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <div class="row">
            <div class="col-lg-12">

                <style>
                    .uc-chat-wrap {
                        height: 650px;
                    }

                    .uc-messages {
                        background: #f8f9fa;
                    }

                    .uc-avatar {
                        width: 34px;
                        height: 34px;
                        border-radius: 999px;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        font-weight: 700;
                        font-size: 0.85rem;
                        flex: 0 0 auto;
                    }

                    .uc-bubble {
                        padding: .55rem .75rem;
                        border-radius: .75rem;
                        box-shadow: 0 .125rem .25rem rgba(0,0,0,.06);
                        white-space: pre-wrap;
                        word-break: break-word;
                    }

                    .uc-bubble-me {
                        background: #0d6efd;
                        color: #fff;
                        border-top-right-radius: .35rem;
                    }

                    .uc-bubble-them {
                        background: #fff;
                        color: #212529;
                        border-top-left-radius: .35rem;
                        border: 1px solid rgba(0,0,0,.06);
                    }

                    .uc-jump-btn {
                        position: sticky;
                        bottom: .75rem;
                        display: flex;
                        justify-content: center;
                        pointer-events: none;
                        z-index: 5;
                    }

                    .uc-jump-btn > button {
                        pointer-events: auto;
                    }
                </style>

                <div class="card stretch stretch-full uc-chat-wrap">
                    <div class="card-header bg-primary text-white d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                            <i class="feather-message-circle"></i>
                            <div>
                                <div class="fw-semibold">Support Chat</div>
                                @if($conversation && $conversation->admin)
                                    <div class="small text-white-50">
                                        {{ $conversation->admin->first_name }} {{ $conversation->admin->last_name }}
                                    </div>
                                @else
                                    <div class="small text-white-50">We'll respond shortly</div>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 small">
                            <span class="badge bg-success-subtle text-success border">
                                <i class="feather-wifi me-1"></i>Online
                            </span>
                            <span wire:loading class="spinner-border spinner-border-sm text-white" role="status" aria-hidden="true"></span>
                        </div>
                    </div>

                    <!-- Messages Area -->
                    <div id="ucMessages" class="card-body uc-messages overflow-auto" wire:poll.5s="loadMessages">
                        @forelse($messages as $message)
                            @php $isMe = $message->sender_id === auth()->id(); @endphp
                            <div class="d-flex {{ $isMe ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                                <div class="d-flex align-items-end gap-2" style="max-width: 78%;">
                                    @if(!$isMe)
                                        <div class="uc-avatar bg-light text-secondary border">
                                            {{ strtoupper(substr($message->sender->first_name ?? 'U', 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <div class="uc-bubble {{ $isMe ? 'uc-bubble-me' : 'uc-bubble-them' }}">
                                            {{ $message->message }}
                                        </div>
                                        <div class="small text-muted mt-1 {{ $isMe ? 'text-end' : '' }}">
                                            {{ $message->created_at->format('h:i A') }}
                                        </div>
                                    </div>

                                    @if($isMe)
                                        <div class="uc-avatar" style="background: rgba(13,110,253,.12); color: #0d6efd; border: 1px solid rgba(13,110,253,.15);">
                                            {{ strtoupper(substr(auth()->user()->first_name ?? 'U', 0, 1)) }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="feather-message-circle d-block mb-2" style="font-size: 28px; color: #adb5bd;"></i>
                                <div class="text-muted">Start a conversation with our support team.</div>
                            </div>
                        @endforelse

                        <div class="uc-jump-btn">
                            <button id="ucScrollToBottom" type="button" class="btn btn-sm btn-primary" style="display:none;">
                                <i class="feather-arrow-down me-2"></i>Jump to latest
                            </button>
                        </div>
                    </div>

                    <!-- Input Area -->
                    <div class="card-footer bg-white">
                        <form wire:submit="sendMessage">
                            <div class="input-group">
                                <input
                                    type="text"
                                    wire:model="newMessage"
                                    wire:keydown="typing"
                                    placeholder="Type your message..."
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

                            @error('newMessage')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </form>
                    </div>
                </div>

                <script>
                    (function () {
                        const THRESHOLD_PX = 120;

                        function getMessagesEl() {
                            return document.getElementById('ucMessages');
                        }

                        function getJumpBtn() {
                            return document.getElementById('ucScrollToBottom');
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

                        function init() {
                            const el = getMessagesEl();
                            const btn = getJumpBtn();
                            if (!el || !btn) return;

                            // Initial scroll
                            requestAnimationFrame(() => scrollToBottom(el));

                            btn.addEventListener('click', () => {
                                scrollToBottom(el);
                                showJump(false);
                            });

                            el.addEventListener('scroll', () => {
                                if (isNearBottom(el)) showJump(false);
                            });

                            // Livewire v3 hook: after any commit, scroll if user was near bottom.
                            document.addEventListener('livewire:init', () => {
                                if (!window.Livewire || !Livewire.hook) return;

                                Livewire.hook('commit', ({ succeed }) => {
                                    const wasNear = isNearBottom(el);
                                    succeed(() => {
                                        const elAfter = getMessagesEl();
                                        if (!elAfter) return;
                                        requestAnimationFrame(() => {
                                            if (wasNear) {
                                                scrollToBottom(elAfter);
                                                showJump(false);
                                            } else {
                                                // New messages may have arrived while user is reading older ones.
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

            </div>
        </div>
    </div>

</div>
