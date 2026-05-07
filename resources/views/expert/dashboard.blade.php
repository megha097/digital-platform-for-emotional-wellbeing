@extends('expert.layouts.app')

@section('title', 'Expert Dashboard')

@section('content')

<style>
    /* Premium Dashboard Styles */
    .welcome-card {
        background: linear-gradient(135deg, #ffffff 0%, #f0f7f4 100%);
        border: 1px solid #e2ece8 !important;
        border-left: 5px solid #5aae95 !important;
    }

    .stat-card {
        border: none !important;
        border-radius: 20px !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #ffffff;
        box-shadow: 0 4px 15px rgba(90, 174, 149, 0.05) !important;
        overflow: hidden;
        position: relative;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, rgba(123, 201, 167, 0.05) 0%, rgba(90, 174, 149, 0.05) 100%);
        border-radius: 0 0 0 100%;
        z-index: 0;
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(90, 174, 149, 0.12) !important;
    }

    .icon-shape {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        margin-bottom: 20px;
        z-index: 1;
        position: relative;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: #1e293b;
        letter-spacing: -1px;
    }

    .stat-label {
        color: #64748b;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase !important;
        letter-spacing: 0.5px;
    }

    /* Action Buttons */
    .btn-action-pill {
        background: #ffffff;
        color: #4a5568 !important;
        border: 1.5px solid #e2ece8 !important;
        padding: 12px 28px;
        border-radius: 50rem; /* Perfect Pill */
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-action-pill:hover {
        background: #5aae95 !important;
        color: #ffffff !important;
        border-color: #5aae95 !important;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(90, 174, 149, 0.2);
    }

    .btn-action-pill i {
        font-size: 1.1rem;
    }

    .date-badge {
        background: #ffffff;
        color: #5aae95;
        border: 1px solid #e2ece8;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 8px 20px;
        border-radius: 50rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.02);
    }
</style>

<div class="container-fluid p-0">
    
    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h3 class="fw-bold mb-1" style="color: #1e293b;">
                Welcome back, {{ Auth::user()->name }} <span class="ms-1">👋</span>
            </h3>
            <p class="text-muted mb-0">Here's a quick look at your platform's performance.</p>
        </div>
        <div class="date-badge">
            <i class="bi bi-calendar3 me-2"></i> {{ date('D, M j, Y') }}
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="row g-4">
        {{-- Sessions --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body p-4">
                    <div class="icon-shape bg-success-subtle text-success">
                        <i class="bi bi-play-circle-fill fs-3"></i>
                    </div>
                    <h6 class="stat-label mb-1">Total Sessions</h6>
                    <h2 class="stat-value mb-0">{{ $sessions }}</h2>
                </div>
            </div>
        </div>

        {{-- Courses --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body p-4">
                    <div class="icon-shape bg-primary-subtle text-primary">
                        <i class="bi bi-journal-bookmark-fill fs-3"></i>
                    </div>
                    <h6 class="stat-label mb-1">Active Courses</h6>
                    <h2 class="stat-value mb-0">{{ $courses }}</h2>
                </div>
            </div>
        </div>

        {{-- Drafts --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body p-4">
                    <div class="icon-shape bg-warning-subtle text-warning">
                        <i class="bi bi-pencil-square fs-3"></i>
                    </div>
                    <h6 class="stat-label mb-1">Course Drafts</h6>
                    <h2 class="stat-value mb-0">{{ $draft_courses }}</h2>
                </div>
            </div>
        </div>

        {{-- Webinars --}}
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card stat-card">
                <div class="card-body p-4">
                    <div class="icon-shape bg-danger-subtle text-danger">
                        <i class="bi bi-broadcast fs-3"></i>
                    </div>
                    <h6 class="stat-label mb-1">Webinars</h6>
                    <h2 class="stat-value mb-0">{{ $upcoming_webinar }}</h2>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="mt-5">
        <h5 class="fw-bold mb-4" style="color: #1e293b;">🚀 Quick Actions</h5>
        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('expert.sessions.index') }}" class="btn btn-action-pill">
                <i class="bi bi-cloud-arrow-up"></i> Upload Session
            </a>
            <a href="{{ route('expert.courses.index') }}" class="btn btn-action-pill">
                <i class="bi bi-plus-circle"></i> Create New Course
            </a>
            <a href="{{ route('expert.webinars.index') }}" class="btn btn-action-pill">
                <i class="bi bi-calendar-plus"></i> Schedule Webinar
            </a>
            <a href="{{ route('expert.blogs.index') }}" class="btn btn-action-pill">
                <i class="bi bi-vector-pen"></i> Write a Blog
            </a>
            <a href="{{ route('expert.messages.index') }}" class="btn btn-action-pill">
                <i class="bi bi-chat-dots"></i> View Messages
            </a>
        </div>
    </div>

</div>

@endsection