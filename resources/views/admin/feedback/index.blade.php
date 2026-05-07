@extends('admin.layouts.admin')

@section('title', 'User Feedback')

@section('content')
<div class="full-page-forest-wrapper" style="background-color: #1b4332; min-height: 100vh;">
    <div class="container-fluid py-4">
        {{-- Page Header --}}
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-white mb-1 d-flex align-items-center gap-3" style="font-size: 1.75rem;">
                    <i class="bi bi-chat-left-heart"></i> Feedback Management
                </h2>
                <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Listen to your community and manage their suggestions.</p>
            </div>

            <div class="bg-white-10 px-3 py-2 rounded-pill shadow-sm border border-white-10">
                <span class="text-white fw-bold small">Total :</span>
                <span class="text-white fw-bold ms-1">{{ $feedbacks->total() }}</span>
            </div>
        </div>
        {{-- Feedback Table Card --}}
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="background: transparent !important;">
                    <thead style="background: rgba(255, 255, 255, 0.03);">
                        <tr>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 80px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">ID</th>
                            <th class="text-start py-3 text-white fw-bold border-0" style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Sender</th>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 45%; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Message</th>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 150px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Date</th>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 120px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Action</th>
                        </tr>
                    </thead>
                    <tbody class="border-0">
                        @forelse($feedbacks as $fb)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05) !important;">
                                <td class="text-center border-0">
                                    <span class="text-white-50 font-monospace" style="font-size: 0.85rem;">#{{ $fb->id }}</span>
                                </td>
                                <td class="text-start border-0">
                                    <div class="fw-bold mb-0" style="font-size: 0.95rem; color: rgba(255, 255, 255, 0.85);">{{ $fb->email }}</div>
                                </td>
                                <td class="text-center border-0">
                                    <div class="py-2 px-3 rounded-3 mx-auto" style="background: rgba(255,255,255,0.03); border-left: 3px solid #2dce89; max-width: 90%;">
                                        <p class="mb-0 small text-white-50 text-start" style="line-height: 1.5; font-style: italic;">"{{ $fb->message }}"</p>
                                    </div>
                                </td>
                                <td class="text-center border-0">
                                    <div class="text-white-50 small mb-1">{{ $fb->created_at->format('M d, Y') }}</div>
                                    <div class="fw-bold" style="font-size: 0.7rem; color: rgba(255,255,255,0.3);">{{ $fb->created_at->format('H:i') }}</div>
                                </td>
                                <td class="text-center border-0">
                                    <form action="{{ route('admin.feedback.delete', $fb->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-icon text-danger border-0 p-0" 
                                                onclick="return confirm('Delete this feedback permanently?')" 
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-white-50 border-0">No feedback messages yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="mt-4 d-flex justify-content-center">
            <div class="pagination-wrapper">
                {{ $feedbacks->links() }}
            </div>
        </div>
    </div>
</div>

<style>
    body, .content-wrapper, .main-panel, .full-page-forest-wrapper { background-color: #1b4332 !important; }
    
    .bg-white-10 { background-color: rgba(255,255,255,0.1); }
    .border-white-10 { border-color: rgba(255,255,255,0.1) !important; }

    .table { --bs-table-bg: transparent !important; }
    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; }

    .action-icon {
        width: 36px; height: 36px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255,255,255,0.08) !important;
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .action-icon:hover { 
        background: #ffffff !important; 
        color: #1b4332 !important; 
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .text-danger { color: #ff6b6b !important; }
    .action-icon:hover.text-danger { color: #1b4332 !important; }

    .pagination-wrapper nav svg { width: 18px; }
    .pagination-wrapper nav div:first-child { display: none; }
    .pagination-wrapper nav span, .pagination-wrapper nav a {
        border: none !important;
        background-color: rgba(255,255,255,0.1) !important;
        color: rgba(255,255,255,0.7) !important; 
        padding: 8px 14px !important;
        margin: 0 3px;
        border-radius: 50px !important; 
        text-decoration: none;
    }
    .pagination-wrapper nav a:hover { background-color: #ffffff !important; color: #1b4332 !important; }
</style>
@endsection