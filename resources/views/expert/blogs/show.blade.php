@extends('expert.layouts.app')

@section('title', 'View Blog')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    .content, .content * {
        font-family: 'Inter', sans-serif !important;
        font-style: normal !important;
        text-transform: none !important;
    }

    /* HEADER */
    .expert-card-header {
        background: linear-gradient(180deg, #7bc9a7, #5aae95) !important;
        border-radius: 20px 20px 0 0 !important;
        padding: 30px 35px !important;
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
        font-size: 1.25rem !important;
        font-weight: 700 !important;
        margin-bottom: 2px;
    }

    /* CARD BODY */
    .view-card {
        background: #ffffff;
        border: none !important;
        box-shadow: 0 10px 30px rgba(90, 174, 149, 0.05) !important;
        border-radius: 0 0 20px 20px !important;
    }

    .expert-label-view {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600 !important;
        color: #4a5568 !important;
        margin-bottom: 12px;
        font-size: 0.9rem;
    }

    .expert-label-view i {
        color: #5aae95 !important;
        font-size: 1.1rem;
    }

    /* REFINED TITLE FONT */
    .blog-main-title {
        font-size: 1.75rem !important; /* Adjusted from H1 to a cleaner size */
        font-weight: 700 !important;
        color: #2d3748 !important;
        line-height: 1.3;
        margin-bottom: 8px;
    }

    .status-badge {
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-published { background: #e2f2ed; color: #4a917a; }
    .badge-draft { background: #fff4e5; color: #b07d31; }

    .media-wrapper {
        border-radius: 20px;
        overflow: hidden;
        border: 1.5px solid #e2ece8;
        background: #f8faf9;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
        margin-bottom: 35px;
    }

    .blog-view-img {
        width: 100%;
        max-height: 480px;
        object-fit: cover;
        display: block;
    }

    /* BUTTON STYLES */
    .btn-custom {
        border-radius: 50rem !important;
        padding: 10px 25px;
        font-weight: 700;
        transition: all 0.3s ease !important;
    }

    .btn-edit {
        background: #5aae95 !important;
        color: white !important;
        border: none !important;
    }

    .btn-edit:hover {
        background: #4a917a !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(90, 174, 149, 0.2) !important;
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.4) !important;
        color: white !important;
    }

    .btn-back:hover {
        background: white !important;
        color: #5aae95 !important;
        transform: translateY(-2px);
    }

    .blog-description {
        background: #fcfdfd;
        border-left: 4px solid #7bc9a7;
        padding: 25px;
        border-radius: 0 12px 12px 0;
        color: #4a5568;
        line-height: 1.8;
        font-size: 1.05rem;
        white-space: pre-line;
    }

    .stat-pill {
        background: #f0f7f4;
        color: #5aae95;
        padding: 5px 15px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.85rem;
        border: 1px solid #e2ece8;
    }
</style>

<div class="container-fluid p-0 mt-3">

    <div class="expert-card-header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon-box">
                    <i class="bi bi-eye fs-4"></i>
                </div>
                <div>
                    <h5 class="header-title">View Blog Details</h5>
                    <p class="text-white-50 mb-0 small">Previewing your professional blog post.</p>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('expert.blogs.index') }}" class="btn btn-back btn-custom shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to List
                </a>

                <a href="{{ route('expert.blogs.edit', $blog->id) }}" class="btn btn-edit btn-custom shadow-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit Blog
                </a>
            </div>
        </div>
    </div>

    <div class="view-card shadow-sm mb-5">
        <div class="card-body p-4 p-lg-5">

            <div class="row">
                <div class="col-12">
                    
                    {{-- 1. TITLE & META SECTION --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="status-badge {{ $blog->status == 'published' ? 'badge-published' : 'badge-draft' }}">
                                <i class="bi bi-tag-fill me-1"></i> {{ ucfirst($blog->status) }}
                            </span>
                            <span class="stat-pill">
                                <i class="bi bi-heart-fill me-1"></i> {{ $blog->likes_count }} Likes
                            </span>
                            <span class="stat-pill">
                                <i class="bi bi-eye-fill me-1"></i> {{ $blog->views_count }} Views
                            </span>
                        </div>
                        <h2 class="blog-main-title">{{ $blog->title }}</h2>
                        <p class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i> Published on {{ $blog->created_at->format('d M, Y') }}
                        </p>
                    </div>

                    {{-- 2. IMAGE SECTION --}}
                    <div class="media-wrapper">
                        @if($blog->image)
                            <img src="{{ asset('uploads/blogs/'.$blog->image) }}" class="blog-view-img">
                        @else
                            <div class="p-5 text-center bg-light">
                                <i class="bi bi-image text-muted fs-1"></i>
                                <p class="text-muted mt-2">No image attached to this blog post.</p>
                            </div>
                        @endif
                    </div>

                    {{-- 3. CONTENT SECTION --}}
                    <div class="mb-4">
                        <label class="expert-label-view"><i class="bi bi-justify-left"></i> Blog Content</label>
                        <div class="blog-description">
                            {{ $blog->description ?? 'No content provided for this blog.' }}
                        </div>
                    </div>

                </div>
            </div>
            
        </div>
    </div>
</div>

@endsection