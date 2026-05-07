@extends('expert.layouts.app')

@section('title', 'My Blogs')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    .content, .content * {
        font-family: 'Inter', sans-serif !important;
        text-transform: none !important;
    }

    /* 1. HEADER SECTION */
    .expert-card-header {
        background: linear-gradient(180deg, #7bc9a7, #5aae95) !important;
        border-radius: 20px 20px 0 0 !important;
        padding: 30px 35px !important;
    }

    .btn-create-course {
        transition: all 0.3s ease !important;
    }

    .btn-create-course:hover {
        background: white !important;
        color: #5aae95 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* 2. TABLE CARD */
    .table-card {
        background: #ffffff;
        border-radius: 0 0 20px 20px !important;
        box-shadow: 0 10px 30px rgba(90, 174, 149, 0.05) !important;
        overflow: hidden;
    }

    .table thead th {
        background: #f8fafc !important;
        color: #64748b !important;
        font-size: 0.75rem !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        font-weight: 700 !important;
        padding: 1rem 1.25rem !important;
        border-bottom: 1px solid #e2e8f0 !important;
        white-space: nowrap;
    }

    /* 3. ROW COLORS & HOVER */
    .table tbody tr:nth-child(odd) td { background-color: #F2FAF7; }
    .table tbody tr:nth-child(even) td { background-color: #E7F5F0; }
    
    .table tbody tr:hover td {
        background-color: #dcf7ec !important;
        transition: background-color 0.2s ease;
    }

    /* 4. TITLE PROTECTION - INCREASED WIDTH */
    .course-title-cell {
        min-width: 350px !important; /* Increased from 280px for more space */
        white-space: normal;
        word-break: break-word;
    }

    /* 5. DESCRIPTION ALIGNMENT */
    .start-align-cell {
        padding-left: 1.25rem !important;
    }

    /* 6. STATUS & ACTIONS */
    .status-badge {
        display: inline-flex; align-items: center;
        padding: 4px 12px; border-radius: 6px;
        font-size: 0.7rem; font-weight: 700;
        color: white;
    }
    .status-published { background: #10b981; }
    .status-draft { background: #f59e0b; }

    .action-icon {
        width: 36px; height: 36px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #d7efe7 !important;
        color: #5aae95;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .action-icon:hover { 
        background: #5AAE95 !important; color: #ffffff !important; transform: translateY(-3px); 
    }
</style>

<div class="container-fluid p-0 mt-3">
    <div class="expert-card-header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon-box" style="width: 45px; height: 45px; background: rgba(255, 255, 255, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="bi bi-journal-text fs-4"></i>
                </div>
                <div>
                    <h5 class="text-white fw-bold mb-0">My Uploaded Blogs</h5>
                    <p class="text-white-50 mb-0 small">Everything exactly as it should be.</p>
                </div>
            </div>
            <a href="{{ route('expert.blogs.create') }}" class="btn btn-outline-light btn-create-course rounded-pill px-4 fw-bold">
                <i class="bi bi-plus-lg me-1"></i> Upload New Blog
            </a>
        </div>
    </div>

    <div class="table-card mb-5">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">ID</th>
                        <th class="text-start" style="width: 35%;">Title</th> <th class="text-start" style="width: 35%;">Description</th> <th style="width: 100px;" class="text-center">Status</th>
                        <th style="width: 70px;" class="text-center">Like</th>
                        <th style="width: 70px;" class="text-center">Views</th>
                        <th class="text-center" style="width: 150px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $key => $blog)
                    <tr>
                        <td class="text-center">
                            <span class="text-muted small fw-bold">{{ $key+1 }}</span>
                        </td>

                        <td class="text-start course-title-cell ps-4">
                            <div class="d-flex align-items-center">
                                <div style="width: 60px; height: 42px; flex-shrink: 0;" class="me-3">
                                    @if($blog->image)
                                        <img src="{{ asset('uploads/blogs/'.$blog->image) }}" class="rounded shadow-sm w-100 h-100" style="object-fit: cover;">
                                    @else
                                        <div class="rounded bg-light border d-flex align-items-center justify-content-center w-100 h-100 text-muted"><i class="bi bi-image"></i></div>
                                    @endif
                                </div>
                                <div>
                                    <span class="fw-semibold text-dark d-block" style="font-size: 0.9rem;">
                                        {{ $blog->title }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <td class="text-start start-align-cell">
                            <div class="text-muted small" style="max-width: 400px;">
                                {{ $blog->description ? Str::limit($blog->description, 55, '...') : '-' }}
                            </div>
                        </td>

                        <td class="text-center">
                            <span class="status-badge {{ $blog->status=='published' ? 'status-published' : 'status-draft' }}">
                                {{ strtoupper($blog->status) }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="fw-bold text-muted small">{{$blog->likes_count}}</span>
                        </td>

                        <td class="text-center">
                            <span class="fw-bold text-muted small">{{$blog->views_count}}</span>
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('expert.blogs.show', $blog->id) }}" class="action-icon"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('expert.blogs.edit', $blog->id) }}" class="action-icon"><i class="bi bi-pencil"></i></a>
                                
                                <form action="{{ route('expert.blogs.destroy', $blog->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this blog?')" class="action-icon border-0"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-5 text-center text-muted">No Blogs Uploaded Yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection