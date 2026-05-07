@extends('expert.layouts.app')

@section('title','My Messages')

@section('content')

<style>
    /* 1. THE EXPERT RULES */
    .content, .content * {
        font-style: normal !important;
        text-transform: none !important;
        font-family: 'Inter', sans-serif;
    }

    /* 2. THE NEW PERFECTED HEADER (Matched to Profile) */
    .expert-card-header {
        background: linear-gradient(180deg, #7bc9a7, #5aae95) !important;
        border-radius: 20px 20px 0 0 !important;
        padding: 35px !important;
    }

    .header-icon-box {
        width: 45px;
        height: 45px;
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .header-title {
        color: #ffffff !important;
        font-weight: 700 !important;
        margin-bottom: 2px;
    }

    .header-subtitle {
        color: rgba(255, 255, 255, 0.85) !important;
        font-size: 0.9rem;
        margin-bottom: 0;
    }

    /* 3. CHAT WRAPPER */
    .chat-wrapper {
        height: 75vh;
        background: #ffffff;
        border: none !important;
        box-shadow: 0 10px 30px rgba(45, 55, 72, 0.05) !important;
        border-radius: 0 0 20px 20px !important;
        overflow: hidden;
    }

    /* 4. PANELS & HEADERS */
    .header-theme {
        background: #f8fafc !important;
        color: #2d3748 !important;
        font-weight: 700;
        border-bottom: 1px solid #edf2f7;
        padding: 20px !important;
    }

    .header-theme i {
        color: #5aae95 !important;
    }

    .hover-bg:hover {
        background: #f8fafc;
        transition: 0.2s;
    }

    /* 5. CHAT BUBBLES */
    .chat-bubble {
        max-width: 75%;
        padding: 12px 16px;
        border-radius: 15px;
        word-break: break-word;
        font-size: 0.95rem;
        line-height: 1.5;

        /* ✅ ADDED */
        min-height: 40px;
        display: flex;
        align-items: center;
    }

    .bubble-expert {
        background: linear-gradient(135deg, #7BC9A7, #5AAE95);
        color: #fff;
        border-bottom-right-radius: 2px;
    }

    .bubble-user {
        background: #f1f5f9;
        color: #2d3748;
        border: 1px solid #e2e8f0;
        border-bottom-left-radius: 2px;
    }

    /* 6. INPUT BAR & YOUR ORIGINAL SEND BUTTON LOGIC */
    .send-bar {
        background: #fff;
        border-top: 1px solid #edf2f7;
        padding: 20px !important;
    }

    .expert-message-input {
        border-radius: 12px !important;
        padding: 12px 20px !important;
        border: 2px solid #e2e8f0 !important;
        background: #ffffff !important;
        height: 54px;
    }

    .expert-message-input:focus {
        border-color: #5AAE95 !important;
        box-shadow: none !important;
    }

    .btn-send {
        width: 54px;
        height: 54px;
        background: #5AAE95 !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 12px !important;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease !important;
        box-shadow: 0 4px 12px rgba(90, 174, 149, 0.2);
    }

    .btn-send:hover {
        background: #4a917c !important;
        transform: scale(1.05);
    }

    .btn-send i {
        font-size: 1.2rem;
        transition: transform 0.2s ease;
    }

    .btn-send:hover i {
        transform: translate(2px, -2px);
    }

    .overflow-y-auto::-webkit-scrollbar { width: 5px; }
    .overflow-y-auto::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }

    /* ✅ ADDED: Equal row height */
    #chatBody .d-flex.mb-4 {
        min-height: 60px;
        align-items: flex-end;
    }
</style>

<div class="container-fluid p-0">
    <div class="expert-card-header">
        <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box">
                <i class="bi bi-chat-dots-fill fs-4"></i>
            </div>
            <div>
                <h5 class="header-title">Message & Support</h5>
                <p class="header-subtitle">Connect with your clients, answer queries, and manage your professional conversations in one place.</p>
            </div>
        </div>
    </div>

    <div class="row chat-wrapper g-0">

        <div class="col-md-4 border-end d-flex flex-column bg-white h-100">
            <div class="p-3 header-theme">
                <i class="bi bi-chat-dots me-2"></i> Conversations
            </div>

            <div class="flex-grow-1 overflow-y-auto">
                @forelse($conversations as $chat)
                <a href="{{ route('expert.messages.show', $chat->user->id) }}"
                   class="d-flex align-items-center gap-3 p-3 border-bottom text-decoration-none text-dark hover-bg">

                    <img src="https://ui-avatars.com/api/?name={{ urlencode($chat->user->name) }}&background=5AAE95&color=fff&bold=true"
                         class="rounded-circle border" width="48" height="48">

                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-bold d-flex justify-content-between align-items-center mb-1">
                            <span class="text-truncate me-2" style="color: #2d3748;">
                                {{ $chat->user->name }}
                            </span>
                            @if($chat->unread_count > 0)
                            <span class="badge bg-danger rounded-pill small">
                                {{ $chat->unread_count }}
                            </span>
                            @endif
                        </div>
                        <div class="text-muted small text-truncate">
                            {{ \Illuminate\Support\Str::limit(trim($chat->messages), 45, '...') }}
                        </div>
                    </div>
                </a>
                @empty
                <div class="p-5 text-muted text-center">
                    <i class="bi bi-chat-square-text d-block mb-2 fs-2"></i>
                    No conversations yet
                </div>
                @endforelse
            </div>
        </div>

        <div class="col-md-8 d-flex flex-column bg-white h-100">
            @if(isset($messages) && $messages->count())
            <div class="p-3 header-theme d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width: 35px; height: 35px; background-color: #5AAE95 !important;">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <span class="fw-bold">{{ $user->name }}</span>
            </div>

            <div class="flex-grow-1 overflow-y-auto overflow-x-hidden p-4 bg-light" id="chatBody" style="background-color: #fbfcfb !important;">
                @foreach($messages as $msg)
                <div class="d-flex mb-4 {{ $msg->sender_type == 'user' ? 'justify-content-start' : 'justify-content-end' }}">
                    <div class="d-flex flex-column {{ $msg->sender_type == 'user' ? 'align-items-start' : 'align-items-end' }}">
                        <div class="chat-bubble {{ $msg->sender_type == 'user' ? 'bubble-expert' : 'bubble-user' }}">
                            {{ trim($msg->messages) }}
                        </div>
                        <div class="extra-small text-muted mt-1" style="font-size: 0.75rem;">
                            {{ $msg->created_at->format('h:i A') }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <form action="{{ route('expert.messages.store') }}" method="POST" class="p-3 d-flex gap-2 send-bar align-items-center">
                @csrf
                <input type="hidden" name="user_id" value="{{ $user->id }}">
                <div class="flex-grow-1">
                    <input type="text" name="message" class="form-control expert-message-input"
                           placeholder="Write your message..." required autocomplete="off">
                </div>
                <button type="submit" class="btn btn-send">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>

            @else
            <div class="d-flex flex-column justify-content-center align-items-center h-100 text-muted">
                <i class="bi bi-chat-left-text mb-3 fs-1 opacity-25"></i>
                <p>Select a contact to view the conversation</p>
            </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const chatBody = document.getElementById("chatBody");
    if ( chatBody ) {
        chatBody.scrollTop = chatBody.scrollHeight;
    }
});
</script>

@endsection