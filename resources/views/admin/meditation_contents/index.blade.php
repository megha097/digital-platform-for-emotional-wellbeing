@extends('admin.layouts.admin')

@section('title', 'Meditation Content')

@section('content')
<div class="full-page-forest-wrapper" style="background-color: #1b4332; min-height: 100vh;">
    <div class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-white mb-1 d-flex align-items-center gap-3" style="font-size: 1.75rem;">
                    <i class="fas fa-leaf"></i> Meditation Contents
                </h2>
                <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage your library of sessions and guided meditations.</p>
            </div>
            <a href="{{ route('meditation-contents.create') }}" class="btn btn-outline-light rounded-pill px-4 py-2 d-flex align-items-center gap-2 back-btn shadow-sm" style="font-size: 0.9rem; border-color: rgba(255,255,255,0.3);">
                <i class="fas fa-plus"></i>
                <span class="fw-bold">Add New Content</span>
            </a>
        </div>

        {{-- Search and Filters Bar --}}
        <div class="card border-0 shadow-lg rounded-4 mb-4" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
            <div class="card-body p-3">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <form method="GET" action="{{ route('meditation-contents.index') }}" class="d-flex gap-2">
                            <div class="input-group">
                                <span class="input-group-text border-0 text-white-50 rounded-start-pill ps-3" style="background: rgba(255,255,255,0.08);">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-0 text-white rounded-end-pill py-2 shadow-none white-placeholder"
                                       style="font-size: 0.9rem; background: rgba(255,255,255,0.08);"
                                       placeholder="Search by title..." value="{{ request('search') }}">
                            </div>
                            <button type="submit" class="btn btn-outline-light rounded-pill px-4 fw-bold back-btn" style="font-size: 0.9rem; border-color: rgba(255,255,255,0.3);">Search</button>
                        </form>
                    </div>

                    <div class="col-md-8 text-md-end">
                        <div class="btn-group rounded-pill overflow-hidden p-1" style="background: rgba(0,0,0,0.2);">
                            <a href="{{ route('meditation-contents.index', ['search' => request('search')]) }}"
                               class="btn rounded-pill px-4 border-0 fw-bold {{ !request('status') ? 'btn-active-glass' : 'text-white-50' }}"
                               style="font-size: 0.8rem;"> All </a>
                            <a href="{{ route('meditation-contents.index', ['status' => 'active', 'search' => request('search')]) }}"
                               class="btn rounded-pill px-4 border-0 fw-bold {{ request('status') == 'active' ? 'btn-active-glass' : 'text-white-50' }}"
                               style="font-size: 0.8rem;"> Active </a>
                            <a href="{{ route('meditation-contents.index', ['status' => 'inactive', 'search' => request('search')]) }}"
                               class="btn rounded-pill px-4 border-0 fw-bold {{ request('status') == 'inactive' ? 'btn-active-glass' : 'text-white-50' }}"
                               style="font-size: 0.8rem;"> Inactive </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- THE TABLE CARD --}}
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="background: transparent !important;">
                    <thead style="background: rgba(255, 255, 255, 0.03);">
                        <tr>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 80px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">ID</th>
                            <th class="ps-4 py-3 text-white fw-bold border-0" style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Content Detail</th>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 140px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Type</th>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 120px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Duration</th>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 160px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Status</th>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 160px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="border-0">
                        @forelse($meditation_contents as $content)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05) !important;">
                                <td class="text-center border-0">
                                    <span class="text-white-50 font-monospace" style="font-size: 0.85rem;">#{{ $content->id }}</span>
                                </td>

                                <td class="ps-4 border-0">
                                    <div class="d-flex align-items-center">
                                        <div style="width: 55px; height: 40px; flex-shrink: 0;" class="me-3">
                                            @if($content->image)
                                                <img src="{{ asset('meditation_images/'.$content->image) }}"
                                                     class="rounded-2 border border-white-10 shadow-sm w-100 h-100"
                                                     style="object-fit: cover; opacity: 0.9;">
                                            @else
                                                <div class="rounded-2 bg-dark border border-white-10 d-flex align-items-center justify-content-center w-100 h-100 text-white-50">
                                                    <i class="bi bi-play-circle"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-bold mb-0" style="font-size: 0.90rem; color: rgba(255, 255, 255, 0.85);">{{ $content->title }}</div>
                                            <div class="small" style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.5);">Created: {{ $content->created_at->format('M d, Y') }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center border-0">
                                    <span class="type-label rounded-pill">{{ optional($content->meditationType)->name }}</span>
                                </td>

                                <td class="text-center border-0">
                                    <div class="fw-semibold" style="font-size: 0.9rem; color: rgba(255, 255, 255, 0.85);">{{ $content->duration }} <span class="fw-normal" style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.5);">min</span></div>
                                </td>

                                <td class="text-center border-0">
                                    <form method="POST" action="{{ route('meditation-contents.toggle-status', $content->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="bg-transparent border-0 p-0 shadow-none">
                                            @if($content->status == 'active')
                                                <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">Active</span>
                                            @else
                                                <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm">Inactive</span>
                                            @endif
                                        </button>
                                    </form>
                                </td>

                                <td class="text-center border-0">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('meditation-contents.show', $content->id) }}" class="action-icon" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('meditation-contents.edit', $content->id) }}" class="action-icon" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('meditation-contents.destroy', $content->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this content?')" class="action-icon text-danger border-0 p-0" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-white-50 border-0"> No Meditation Content Found </td>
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
    .border-white-10 { border-color: rgba(255,255,255,0.1) !important; }

    .white-placeholder::placeholder {
        color: rgba(255, 255, 255, 0.6) !important;
        opacity: 1;
    }

    /* ONLY CHANGE HERE: Green Background & White Text */
    .type-label {
        background: #2d6a4f !important;
        color: #ffffff !important;
        padding: 5px 16px;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
    }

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
</style>
@endsection
