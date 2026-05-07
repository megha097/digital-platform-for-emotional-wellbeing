@extends('admin.layouts.admin')

@section('title', 'Meditation Experts')

@section('content')
<div class="full-page-forest-wrapper" style="background-color: #1b4332; min-height: 100vh;">
    <div class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-white mb-1 d-flex align-items-center gap-3" style="font-size: 1.75rem;">
                    <i class="bi bi-person-badge"></i> Meditation Experts
                </h2>
                <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage your professional meditation guides and their profiles.</p>
            </div>
            <a href="{{ route('admin.experts.create') }}" class="btn btn-outline-light rounded-pill px-4 py-2 d-flex align-items-center gap-2 back-btn shadow-sm" style="font-size: 0.9rem; border-color: rgba(255,255,255,0.3);">
                <i class="bi bi-plus-lg"></i>
                <span class="fw-bold">Add New Expert</span>
            </a>
        </div>

        {{-- Search and Filters Bar --}}
        <div class="card border-0 shadow-lg rounded-4 mb-4" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
            <div class="card-body p-3">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <form method="GET" action="{{ route('admin.experts.index') }}" class="d-flex gap-2">
                            <div class="input-group">
                                <span class="input-group-text border-0 text-white-50 rounded-start-pill ps-3" style="background: rgba(255,255,255,0.08);">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-0 text-white rounded-end-pill py-2 shadow-none white-placeholder"
                                       style="font-size: 0.9rem; background: rgba(255,255,255,0.08);"
                                       placeholder="Search experts..." value="{{ request('search') }}">
                            </div>
                            <button type="submit" class="btn btn-outline-light rounded-pill px-4 fw-bold back-btn" style="font-size: 0.9rem; border-color: rgba(255,255,255,0.3);">Search</button>
                        </form>
                    </div>

                    <div class="col-md-8 text-md-end">
                        <div class="btn-group rounded-pill overflow-hidden p-1" style="background: rgba(0,0,0,0.2);">
                            <a href="{{ route('admin.experts.index', ['search' => request('search')]) }}"
                               class="btn rounded-pill px-4 border-0 fw-bold {{ !request('status') ? 'btn-active-glass' : 'text-white-50' }}"
                               style="font-size: 0.8rem;"> All </a>
                            <a href="{{ route('admin.experts.index', ['status' => 'active', 'search' => request('search')]) }}"
                               class="btn rounded-pill px-4 border-0 fw-bold {{ request('status') == 'active' ? 'btn-active-glass' : 'text-white-50' }}"
                               style="font-size: 0.8rem;"> Active </a>
                            <a href="{{ route('admin.experts.index', ['status' => 'inactive', 'search' => request('search')]) }}"
                               class="btn rounded-pill px-4 border-0 fw-bold {{ request('status') == 'inactive' ? 'btn-active-glass' : 'text-white-50' }}"
                               style="font-size: 0.8rem;"> Inactive </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table Card --}}
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="background: transparent !important;">
                    <thead style="background: rgba(255, 255, 255, 0.03);">
                        <tr>
                            <th class="py-3 text-white small fw-bold text-center border-0" style="width: 60px; letter-spacing: 1px; text-transform: uppercase;">ID</th>
                            <th class="py-3 text-white small fw-bold text-start border-0 ps-4" style="letter-spacing: 1px; text-transform: uppercase;">Expert Info</th>
                            <th class="py-3 text-white small fw-bold text-center border-0" style="letter-spacing: 1px; text-transform: uppercase;">Contact</th>
                            <th class="py-3 text-white small fw-bold text-center border-0" style="letter-spacing: 1px; text-transform: uppercase;">Specialization</th>
                            <th class="py-3 text-white small fw-bold text-center border-0" style="letter-spacing: 1px; text-transform: uppercase;">Exp.</th>
                            <th class="py-3 text-white small fw-bold text-center border-0" style="letter-spacing: 1px; text-transform: uppercase;">Status</th>
                            <th class="py-3 text-white small fw-bold text-center border-0" style="width: 140px; letter-spacing: 1px; text-transform: uppercase;">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="border-0">
                        @forelse($experts as $expert)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05) !important;">
                                <td class="text-center border-0">
                                    <span class="text-white-50 font-monospace small">#{{ $expert->id }}</span>
                                </td>

                                <td class="border-0">
                                    <div class="d-flex align-items-center justify-content-start ps-3">
                                        <div style="width: 40px; height: 40px; flex-shrink: 0;" class="me-3">
                                            @if($expert->profile_image)
                                                <img src="{{ asset('expert_images/' . $expert->profile_image) }}"
                                                     class="rounded-circle border border-white-10 shadow-sm w-100 h-100"
                                                     style="object-fit: cover;"
                                                     onerror="this.onerror=null;this.src='https://via.placeholder.com/40?text=U';">
                                            @else
                                                <div class="avatar-sm bg-forest-subtle text-success rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm w-100 h-100" 
                                                     style="font-size: 0.9rem; border: 1px solid rgba(255,255,255,0.1);">
                                                    {{ strtoupper(substr($expert->user->name, 0, 1)) }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="text-start">
                                            <div class="fw-bold text-white" style="font-size: 0.85rem; line-height: 1.2;">
                                                {{ $expert->user->name }}
                                            </div>
                                            <div class="text-white-50 small" style="font-size: 0.75rem;">{{ $expert->user->email }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center text-nowrap border-0">
                                    <span class="small text-white-50">
                                        <i class="bi bi-telephone me-1 text-white-50"></i>{{ $expert->phone }}
                                    </span>
                                </td>

                                <td class="text-center border-0">
                                    <span class="badge bg-success text-white fw-normal border-0 px-3 py-2 rounded-pill small" style="background-color: #2d6a4f !important;">
                                        {{ $expert->specialization }}
                                    </span>
                                </td>

                                <td class="text-center border-0">
                                    <div class="fw-bold text-white small">{{ $expert->experience }}<span class="fw-normal text-white-50 ms-1">y</span></div>
                                </td>

                                <td class="text-center border-0">
                                    @if($expert->status == 'active')
                                        <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.7rem;">Active</span>
                                    @else
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.7rem;">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-center border-0">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.experts.show', $expert->id) }}" class="action-icon" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.experts.edit', $expert->id) }}" class="action-icon" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.experts.destroy', $expert->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this expert?')" class="action-icon text-danger border-0 p-0" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-white-50 border-0">
                                    <i class="bi bi-person-x fs-2 d-block mb-2 opacity-50"></i>
                                    No Experts Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    body, .content-wrapper, .main-panel, .full-page-forest-wrapper { background-color: #1b4332 !important; }
    .table { --bs-table-bg: transparent !important; }
    .table-hover tbody tr:hover { background-color: rgba(255, 255, 255, 0.04) !important; }

    .back-btn { transition: all 0.3s ease; color: white !important; }
    .back-btn:hover { background-color: rgba(255, 255, 255, 0.1) !important; transform: translateY(-2px); }
    .btn-active-glass { background: rgba(255, 255, 255, 0.15) !important; color: white !important; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
    .white-placeholder::placeholder { color: rgba(255, 255, 255, 0.6) !important; opacity: 1; }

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

    .border-white-10 { border-color: rgba(255,255,255,0.1) !important; }
    .bg-forest-subtle { background-color: #d1fae5; color: #065f46 !important; }
</style>
@endsection