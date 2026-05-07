@extends('expert.layouts.app')

@section('title', 'My Sessions')

@section('content')

<style>
    /* 1. ADMIN TYPOGRAPHY & SPACING */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    .content, .content * {
        font-family: 'Inter', sans-serif !important;
        font-style: normal !important;
        text-transform: none !important;
    }

    /* 2. SIGNATURE EXPERT HEADER */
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

    /* 3. TABLE CARD */
    .table-card {
        background: #ffffff;
        border: none !important;
        box-shadow: 0 10px 30px rgba(90, 174, 149, 0.05) !important;
        border-radius: 0 0 20px 20px !important;
        overflow: hidden;
    }

    /* HEADER HOVER EFFECT */
    .table thead tr:hover th {
        background-color: #f1f5f9 !important;
        transition: background-color 0.2s ease;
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
    }

    /* ROW BACKGROUNDS & HOVER EFFECT (Matches Courses Page) */
    .table tbody tr:nth-child(odd) td { background-color: #F2FAF7; }
    .table tbody tr:nth-child(even) td { background-color: #E7F5F0; }

    .table tbody tr td { transition: background-color 0.2s ease; }

    .table tbody tr:hover td {
        background-color: #dcf7ec !important; /* The light green hover from Courses */
    }

    /* 4. TYPE LABEL */
    .type-label {
        background: #4a917a !important; 
        color: #ffffff !important;
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* 5. ACTIONS HOVER */
    .action-icon {
        width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #d7efe7 !important;
        color: #5aae95;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .action-icon:hover { 
        background: #5AAE95 !important; 
        color: #ffffff !important; 
        border-color: #5AAE95 !important;
        transform: translateY(-3px); 
    }

    /* 6. AUDIO PLAYER & BUTTONS */
    audio {
        height: 35px;
        width: 160px;
        filter: sepia(20%) saturate(70%) hue-rotate(100deg) contrast(90%); 
        border-radius: 30px;
    }

    .date-sub {
        display: block;
        font-size: 0.72rem;
        color: #94a3b8;
        margin-top: 2px;
    }

    /* UPLOAD BUTTON TRANSITION */
    .btn-upload {
        background: rgba(255, 255, 255, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.4) !important;
        color: white !important;
        transition: all 0.3s ease !important;
    }

    .btn-upload:hover {
        background: white !important;
        color: #5aae95 !important;
        transform: translateY(-2px);
    }

    .start-align-cell {
        padding-left: 1.25rem !important;
    }
</style>

<div class="container-fluid p-0 mt-3">
    <div class="expert-card-header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon-box">
                    <i class="bi bi-collection-play fs-4"></i>
                </div>
                <div>
                    <h5 class="header-title">My Uploaded Sessions</h5>
                    <p class="text-white-50 mb-0 small">Manage your session library and client content.</p>
                </div>
            </div>
            <a href="{{ route('expert.sessions.create') }}" class="btn btn-upload rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Upload New Session
            </a>
        </div>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 60px;" class="text-center">ID</th>
                        <th class="text-start">Title</th>
                        <th class="text-start">Description</th>
                        <th class="text-center">Type</th>
                        <th class="text-center">Media</th>
                        <th width="160" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions as $key => $session)
                    <tr>
                        <td class="text-center">
                            <span class="text-muted small fw-bold">{{ $key+1 }}</span>
                        </td>
                        <td class="text-start start-align-cell">
                            <span class="fw-semibold text-dark d-block">{{ $session->title }}</span>
                            <span class="date-sub">Created At : {{ $session->created_at->format('d M, Y') }}</span>
                        </td>
                        <td class="text-start start-align-cell">
                            <div class="text-muted small" style="max-width: 400px;">
                                {{ Str::limit($session->description, 55, '...') ?? '-' }}
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="type-label">
                                {{ ucfirst($session->session_type) }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($session->session_type == 'youtube')
                                <a href="{{ $session->youtube_link }}" target="_blank" class="btn btn-sm btn-danger rounded-pill px-3" style="font-size: 0.7rem;">
                                    <i class="bi bi-youtube me-1"></i> Watch
                                </a>
                            @elseif($session->audio_file)
                                <audio controls>
                                    <source src="{{ asset('uploads/sessions/audio/'.$session->audio_file) }}">
                                </audio>
                            @else
                                <span class="text-muted small italic">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('expert.sessions.show', $session->id) }}" class="action-icon" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                
                                <a href="{{ route('expert.sessions.edit', $session->id) }}" class="action-icon" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('expert.sessions.destroy', $session->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this session?')" class="action-icon border-0" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-5 text-center text-muted">
                            No sessions uploaded yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection