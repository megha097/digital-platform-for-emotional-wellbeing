@extends('admin.layouts.admin')

@section('title', 'Meditation Types')

@section('content')
<div class="full-page-forest-wrapper" style="background-color: #1b4332; min-height: 100vh;">
    <div class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold text-white mb-1 d-flex align-items-center gap-3" style="font-size: 1.75rem;">
                    <i class="bi bi-tags"></i> Meditation Types
                </h2>
                <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Manage categories and styles of meditation sessions.</p>
            </div>
            <a href="{{ route('meditation-types.create') }}" class="btn btn-outline-light rounded-pill px-4 py-2 d-flex align-items-center gap-2 back-btn shadow-sm" style="font-size: 0.9rem; border-color: rgba(255,255,255,0.3);">
                <i class="bi bi-plus-lg"></i>
                <span class="fw-bold">Add New Type</span>
            </a>
        </div>

        {{-- THE TABLE CARD --}}
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="background: transparent !important;">
                    <thead style="background: rgba(255, 255, 255, 0.03);">
                        <tr>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 80px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">ID</th>
                            <th class="ps-4 py-3 text-white fw-bold border-0" style="font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Name</th>
                            <th class="py-3 text-white fw-bold border-0" style=" width: 260px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Description</th>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 140px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Status</th>
                            <th class="text-center py-3 text-white fw-bold border-0" style="width: 160px; font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="border-0">
                        @forelse($types as $type)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05) !important;">
                                <td class="text-center border-0">
                                    <span class="text-white-50 font-monospace" style="font-size: 0.85rem;">#{{ $type->id }}</span>
                                </td>

                                <td class="ps-4 border-0">
                                    <div class="fw-bold mb-0" style="font-size: 0.90rem; color: rgba(255, 255, 255, 0.85);">{{ $type->name }}</div>
                                </td>

                                <td class="border-0">
                                    <p class="mb-0 small text-truncate" style="color: rgba(255, 255, 255, 0.6);">
                                        {{ Str::limit($type->description, 60) ?? '—' }}
                                    </p>
                                </td>

                                <td class="text-center border-0">
                                    @if($type->status == 'active')
                                        <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">Active</span>
                                    @else
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-center border-0">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('meditation-types.show', $type->id) }}" class="action-icon" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('meditation-types.edit', $type->id) }}" class="action-icon" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('meditation-types.destroy', $type->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Delete this type?')" class="action-icon text-danger border-0 p-0" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-white-50 border-0"> No Meditation Types Found </td>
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