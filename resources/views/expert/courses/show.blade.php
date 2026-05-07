@extends('expert.layouts.app')

@section('title','View Course')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    .content, .content * {
        font-family: 'Inter', sans-serif !important;
        font-style: normal !important;
        text-transform: none !important;
    }

    /* SIGNATURE EXPERT HEADER */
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

    /* MAIN CARD */
    .view-card {
        background: #ffffff;
        border: none !important;
        box-shadow: 0 10px 30px rgba(90, 174, 149, 0.05) !important;
        border-radius: 0 0 20px 20px !important;
        padding: 35px;
    }

    .course-cover {
        width: 100%;
        height: 320px;
        object-fit: cover;
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .status-badge {
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
        color: white;
    }

    .status-published { background: #10b981; }
    .status-draft { background: #f59e0b; }

    .meta-text {
        font-size: 0.85rem;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .meta-text i {
        color: #5aae95;
    }

    /* RESTORED ORIGINAL SESSION CARD STYLE */
    .session-card {
        background: #F2FAF7;
        border: 1px solid #e2ece8;
        border-radius: 15px;
        padding: 15px 20px;
        transition: all 0.2s ease;
    }

    .session-card:hover {
        background: #dcf7ec;
        transform: translateY(-2px);
    }

    /* PILL BUTTONS */
    .btn-custom {
        border-radius: 50rem !important;
        padding: 10px 28px;
        font-weight: 700 !important;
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
        transform: translateY(-1px);
    }
</style>

<div class="container-fluid p-0 mt-3">

    {{-- Header --}}
    <div class="expert-card-header mx-0">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon-box">
                    <i class="bi bi-journal-bookmark fs-4"></i>
                </div>
                <div>
                    <h5 class="header-title">Course Details</h5>
                    <p class="text-white-50 mb-0 small">Complete overview of your course.</p>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('expert.courses.index') }}" class="btn btn-back btn-custom d-flex align-items-center gap-2">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
                <a href="{{ route('expert.courses.edit', $course->id) }}" class="btn btn-edit btn-custom d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square"></i> Edit Course
                </a>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="view-card mb-5">

        {{-- Cover Image --}}
        @if($course->cover_image)
            <img src="{{ asset('uploads/courses/'.$course->cover_image) }}" class="course-cover mb-4">
        @else
            <div class="course-cover d-flex align-items-center justify-content-center bg-light text-muted mb-4 border">
                <i class="bi bi-image fs-1"></i>
            </div>
        @endif

        {{-- Title --}}
        <h2 class="fw-bold text-dark mb-2">
            {{ $course->title }}
        </h2>

        {{-- Status & Meta --}}
        <div class="d-flex align-items-center gap-4 mb-4">
            <span class="status-badge {{ $course->status == 'published' ? 'status-published' : 'status-draft' }}">
                <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> {{ strtoupper($course->status) }}
            </span>

            <span class="meta-text">
                <i class="bi bi-calendar-check"></i> {{ $course->created_at->format('d M, Y') }}
            </span>

            <span class="meta-text">
                <i class="bi bi-play-circle"></i> {{ $course->sessions->count() }} Sessions
            </span>
        </div>

        {{-- Description --}}
        <div class="mb-5">
            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-info-circle me-1 text-success"></i> Course Description</h6>
            <p class="text-secondary" style="line-height:1.8; font-size: 0.95rem;">
                {{ $course->description ?? 'No description provided.' }}
            </p>
        </div>

        {{-- Sessions List --}}
        <div>
            <h5 class="fw-bold text-dark mb-3">
                <i class="bi bi-collection-play me-2 text-success"></i>Included Sessions
            </h5>

            @forelse($course->sessions as $session)
                <div class="session-card mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi bi-play-circle-fill text-success fs-5"></i>
                            <div>
                                <h6 class="fw-semibold mb-1 text-dark">{{ $session->title }}</h6>
                                <small class="text-muted">
                                    Created {{ $session->created_at->format('d M, Y') }}
                                </small>
                            </div>
                        </div>

                        <a href="{{ route('expert.sessions.show', $session->id) }}" 
                           class="btn btn-sm btn-outline-success rounded-pill px-4 fw-bold">
                            View
                        </a>
                    </div>
                </div>
            @empty
                <p class="text-muted italic">No sessions added to this course yet.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection