@extends('admin.layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="full-page-forest-wrapper" style="background-color: #1b4332; min-height: 100vh;">
    <div class="container-fluid py-4">
        {{-- Header Section --}}
        <div class="mb-4">
            <h2 class="fw-bold text-white mb-1 d-flex align-items-center gap-3" style="font-size: 1.75rem;">
                <i class="bi bi-speedometer2"></i> Admin Dashboard
            </h2>
            <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Welcome back, Administrator. Here is what's happening today.</p>
        </div>

        {{-- Stats Cards Grid --}}
        <div class="row g-4 mb-5">
            {{-- Total Users Card --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-lg rounded-4 h-100 stat-card-glass">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-shape bg-white text-dark rounded-3 me-3 shadow-sm">
                            <i class="bi bi-people-fill fs-3"></i>
                        </div>
                        <div>
                            <h6 class="text-white-50 mb-1 fw-bold small text-uppercase" style="letter-spacing: 1px; font-size: 0.7rem;">Total Users</h6>
                            <h3 class="fw-bold mb-0 text-white" style="font-size: 1.8rem;">{{ $totalUsers }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Meditations Card --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-lg rounded-4 h-100 stat-card-glass">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-shape bg-white text-dark rounded-3 me-3 shadow-sm">
                            <i class="bi bi-flower1 fs-3"></i>
                        </div>
                        <div>
                            <h6 class="text-white-50 mb-1 fw-bold small text-uppercase" style="letter-spacing: 1px; font-size: 0.7rem;">Total Meditations</h6>
                            <h3 class="fw-bold mb-0 text-white" style="font-size: 1.8rem;">{{ $totalMeditations }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Total Feedbacks Card --}}
            <div class="col-md-4">
                <div class="card border-0 shadow-lg rounded-4 h-100 stat-card-glass">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="icon-shape bg-white text-dark rounded-3 me-3 shadow-sm">
                            <i class="bi bi-chat-heart-fill fs-3"></i>
                        </div>
                        <div>
                            <h6 class="text-white-50 mb-1 fw-bold small text-uppercase" style="letter-spacing: 1px; font-size: 0.7rem;">Total Feedbacks</h6>
                            <h3 class="fw-bold mb-0 text-white" style="font-size: 1.8rem;">{{ $totalFeedbacks }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Recent Users Table --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
                    <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center" style="background: rgba(255, 255, 255, 0.02) !important;">
                        <h5 class="fw-bold mb-0 text-white" style="font-size: 1.1rem;">Recent Users</h5>
                        <a href="{{ route('admin.users') }}" class="btn btn-sm btn-glass text-white fw-bold rounded-pill px-3" style="font-size: 0.75rem;">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead style="background: rgba(255, 255, 255, 0.03);">
                                    <tr>
                                        <th class="ps-4 py-3 text-white fw-bold border-0" style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">User Details</th>
                                        <th class="text-center py-3 text-white fw-bold border-0" style="width: 160px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Role</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @forelse ($recentUsers as $user)
                                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05) !important;">
                                            <td class="ps-4 border-0 py-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-forest-subtle text-success me-3 rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" 
                                                         style="width: 40px; height: 40px; font-size: 0.9rem; flex-shrink: 0; border: 1px solid rgba(255,255,255,0.1);">
                                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold" style="font-size: 0.95rem; color: rgba(255, 255, 255, 0.85);">{{ $user->name }}</div>
                                                        <div class="small" style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.5);">{{ $user->email }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center border-0">
                                                <span class="badge {{ $user->role == 'admin' ? 'bg-danger' : 'bg-success' }} px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                                    {{ $user->role }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center py-5 text-white-50 small border-0">No recent users found</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recent Feedback Table --}}
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
                    <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center" style="background: rgba(255, 255, 255, 0.02) !important;">
                        <h5 class="fw-bold mb-0 text-white" style="font-size: 1.1rem;">Recent Feedback</h5>
                        <a href="{{ route('admin.feedback') }}" class="btn btn-sm btn-glass text-white fw-bold rounded-pill px-3" style="font-size: 0.75rem;">View All</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead style="background: rgba(255, 255, 255, 0.03);">
                                    <tr>
                                        <th class="ps-4 py-3 text-white fw-bold border-0" style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Sender</th>
                                        <th class="text-center py-3 text-white fw-bold border-0" style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Message</th>
                                    </tr>
                                </thead>
                                <tbody class="border-0">
                                    @forelse ($recentFeedbacks as $fb)
                                        <tr style="border-bottom: 1px solid rgba(255,255,255,0.05) !important;">
                                            <td class="ps-4 fw-medium text-white-50 small border-0" style="width: 35%;">{{ $fb->email }}</td>
                                            <td class="text-center border-0 py-3">
                                                <div class="text-truncate px-3 py-2 mx-auto rounded-3" style="max-width: 250px; font-style: italic; background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.6); font-size: 0.8rem; border-left: 2px solid #ffffff;">
                                                    "{{ $fb->message }}"
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center py-5 text-white-50 small border-0">No feedback available</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body, .content-wrapper, .main-panel, .full-page-forest-wrapper { background-color: #1b4332 !important; }

    .bg-forest-subtle { background-color: #d1fae5 !important; color: #065f46 !important; }

    .stat-card-glass {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        transition: all 0.3s ease;
    }
    .stat-card-glass:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.08) !important;
        box-shadow: 0 15px 30px rgba(0,0,0,0.2) !important;
    }

    .icon-shape {
        width: 54px; height: 54px;
        display: flex; align-items: center; justify-content: center;
        transition: transform 0.3s ease;
    }
    .stat-card-glass:hover .icon-shape { transform: scale(1.1); }

    .btn-glass {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }
    .btn-glass:hover {
        background: #ffffff;
        color: #1b4332 !important;
    }

    .table { --bs-table-bg: transparent !important; }
    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; }
</style>
@endsection