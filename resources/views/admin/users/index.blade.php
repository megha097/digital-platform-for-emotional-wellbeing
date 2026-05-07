@extends('admin.layouts.admin')

@section('title', 'User Management')

@section('content')
<div class="full-page-forest-wrapper" style="background-color: #1b4332; min-height: 100vh;">
    <div class="container-fluid py-4">
        {{-- Page Header --}}
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-white mb-1 d-flex align-items-center gap-3" style="font-size: 1.75rem;">
                    <i class="bi bi-people"></i> Users
                </h2>
                <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage and monitor platform members.</p>
            </div>
            <div class="bg-white-10 px-3 py-2 rounded-pill shadow-sm border border-white-10">
                <span class="text-white fw-bold small">Total :</span>
                <span class="text-white fw-bold ms-1">{{ $users->total() }}</span>
            </div>
        </div>

        {{-- Users Table Card --}}
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="background: transparent !important;">
                    <thead style="background: rgba(255, 255, 255, 0.03);">
                        <tr>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 80px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">ID</th>
                            <th class="ps-4 py-3 text-white fw-bold border-0" style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">User Detail</th>
                            <th class="text-start py-3 text-white fw-bold border-0" style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Email Address</th>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 160px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Role</th>
                        </tr>
                    </thead>
                    <tbody class="border-0">
                        @forelse($users as $user)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05) !important;">
                                <td class="text-center border-0">
                                    <span class="text-white-50 font-monospace" style="font-size: 0.85rem;">#{{ $user->id }}</span>
                                </td>
                                <td class="ps-4 border-0">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-forest-subtle text-success me-3 rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" 
                                             style="width: 40px; height: 40px; font-size: 0.9rem; flex-shrink: 0; border: 1px solid rgba(255,255,255,0.1);">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold mb-0" style="font-size: 0.95rem; color: rgba(255, 255, 255, 0.85);">{{ $user->name }}</div>
                                            <div class="small" style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.5);">Member since: {{ $user->created_at->format('M Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-start border-0">
                                    <span class="small" style="color: rgba(255, 255, 255, 0.65);">{{ $user->email }}</span>
                                </td>
                                <td class="text-center border-0">
                                    <span class="badge {{ $user->role == 'admin' ? 'bg-danger' : 'bg-success' }} px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                        {{ $user->role }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-white-50 border-0">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-center">
            <div class="pagination-wrapper">{{ $users->links() }}</div>
        </div>
    </div>
</div>

<style>
    body, .content-wrapper, .main-panel, .full-page-forest-wrapper { background-color: #1b4332 !important; }
    .bg-white-10 { background-color: rgba(255,255,255,0.1); }
    .border-white-10 { border-color: rgba(255,255,255,0.1) !important; }
    .bg-forest-subtle { background-color: #d1fae5; color: #065f46 !important; }
    .table { --bs-table-bg: transparent !important; }
    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; }
    
    /* Pagination Styling */
    .pagination-wrapper nav svg { width: 18px; }
    .pagination-wrapper nav div:first-child { display: none; }
    .pagination-wrapper nav span, .pagination-wrapper nav a {
        border: none !important;
        background-color: rgba(255,255,255,0.1) !important;
        color: rgba(255,255,255,0.7) !important;
        padding: 8px 14px !important;
        margin: 0 3px;
        border-radius: 50px !important;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    .pagination-wrapper nav a:hover { background-color: #ffffff !important; color: #1b4332 !important; }
    .pagination-wrapper nav span[aria-current="page"] span {
        background-color: #ffffff !important; color: #1b4332 !important;
        padding: 8px 14px !important; border-radius: 50px !important;
    }
</style>
@endsection