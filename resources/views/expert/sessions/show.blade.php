@extends('expert.layouts.app')

@section('title', 'View Session')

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
        margin-bottom: 10px;
        font-size: 0.9rem;
    }

    .expert-label-view i {
        color: #5aae95 !important;
        font-size: 1.1rem;
    }

    .type-badge {
        background: #e2f2ed;
        color: #4a917a;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .media-wrapper {
        border-radius: 20px;
        overflow: hidden;
        border: 1.5px solid #e2ece8;
        background: #f8faf9;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
    }

    iframe {
        width: 100%;
        height: 500px;
        border: none;
        display: block;
    }

    audio {
        width: 100%;
        max-width: 800px;
        height: 54px;
    }

    /* UPDATED BUTTON STYLES WITH PILL RADIUS & TRANSITION */
    .btn-custom {
        border-radius: 50rem !important; /* Exact Pill Radius */
        padding: 10px 25px;
        font-weight: 700;
        transition: all 0.3s ease !important; /* Transition */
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

    .session-description {
        background: #fcfdfd;
        border-left: 4px solid #7bc9a7;
        padding: 25px;
        border-radius: 0 12px 12px 0;
        color: #4a5568;
        line-height: 1.8;
        font-size: 1.05rem;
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
                    <h5 class="header-title">Session Details</h5>
                    <p class="text-white-50 mb-0 small">Viewing professional session content.</p>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('expert.sessions.index') }}" class="btn btn-back btn-custom shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back to List
                </a>

                <a href="{{ route('expert.sessions.edit', $session->id) }}" class="btn btn-edit btn-custom shadow-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit Session
                </a>
            </div>
        </div>
    </div>

    <div class="view-card shadow-sm mb-5">
        <div class="card-body p-4 p-lg-5">

            <div class="row">
                <div class="col-12">
                    <div class="mb-4">
                        <div class="mb-2">
                             <span class="type-badge">
                                <i class="bi bi-tag-fill me-1"></i> {{ ucfirst($session->session_type) }}
                            </span>
                        </div>
                        <h2 class="fw-bold text-dark mb-1">{{ $session->title }}</h2>
                        <p class="text-muted small">
                            <i class="bi bi-calendar3 me-1"></i> Created on {{ $session->created_at->format('d M, Y') }} at {{ $session->created_at->format('h:i A') }}
                        </p>
                    </div>

                    <div class="mb-5">
                        <label class="expert-label-view"><i class="bi bi-justify-left"></i> Professional Description</label>
                        <div class="session-description">
                            {{ $session->description ?? 'No detailed description provided for this session.' }}
                        </div>
                    </div>

                    <label class="expert-label-view"><i class="bi bi-play-circle-fill"></i> Session Content</label>
                    <div class="media-wrapper">

                        @if($session->session_type == 'youtube' && $session->youtube_link)
                            @php
                                preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&]+)/', $session->youtube_link, $matches);
                                $videoId = $matches[1] ?? null;
                            @endphp

                            @if($videoId)
                                <iframe src="https://www.youtube.com/embed/{{ $videoId }}" allowfullscreen></iframe>
                            @else
                                <div class="p-5 text-center">
                                    <a href="{{ $session->youtube_link }}" target="_blank" class="btn btn-danger btn-custom shadow-sm">
                                        <i class="bi bi-youtube me-2"></i> Watch on YouTube
                                    </a>
                                </div>
                            @endif

                        @elseif($session->session_type == 'audio' && $session->audio_file)
                            <div class="p-5 text-center text-white" style="background: linear-gradient(180deg, #7bc9a7, #5aae95); border-radius: 20px;">
                                <div class="mb-4">
                                    <i class="bi bi-music-note-beamed text-dark" style="font-size: 3.5rem;"></i>
                                    <h5 class="fw-bold mt-2">Audio Session Player</h5>
                                    <p class="text-muted small">{{ $session->audio_file }}</p>
                                </div>
                                <div class="d-flex justify-content-center">
                                    <audio controls controlsList="nodownload">
                                        <source src="{{ asset('uploads/sessions/audio/'.$session->audio_file) }}" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                </div>
                            </div>
                        @else
                            <div class="p-5 text-center bg-light">
                                <i class="bi bi-slash-circle text-muted fs-1"></i>
                                <p class="text-muted mt-2">No media content attached to this session.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection