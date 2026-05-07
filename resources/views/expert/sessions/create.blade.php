@extends('expert.layouts.app')

@section('title', 'Upload Session')

@section('content')

<style>
    /* 1. THEME TYPOGRAPHY */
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

    /* 3. FORM CARD */
    .form-card {
        background: #ffffff;
        border: none !important;
        box-shadow: 0 10px 30px rgba(90, 174, 149, 0.05) !important;
        border-radius: 0 0 20px 20px !important;
    }

    /* 4. LABEL & ICON STYLE */
    label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600 !important;
        color: #4a5568 !important;
        margin-bottom: 10px;
        font-size: 0.9rem;
    }
    
    label i {
        color: #5aae95 !important;
        font-size: 1.1rem;
    }

    /* 5. INPUT STYLING */
    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1.5px solid #e2ece8;
        background-color: #f8faf9;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        background-color: #ffffff;
        box-shadow: 0 8px 20px rgba(123, 201, 167, 0.25) !important;
        border-color: #7BC9A7 !important;
        outline: none;
    }

    /* 6. CUSTOM BUTTONS - UPDATED WITH PILL RADIUS & TRANSITION */
    .btn-expert {
        background: #5aae95 !important;
        color: white !important;
        border: none !important;
        padding: 12px 35px;
        border-radius: 50rem !important; /* Pill Radius */
        font-weight: 700 !important;
        transition: all 0.3s ease !important; /* Transition */
    }

    .btn-expert:hover {
        background: #4a917a !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(90, 174, 149, 0.2) !important;
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.4) !important;
        color: white !important;
        border-radius: 50rem !important; /* Pill Radius */
        transition: all 0.3s ease !important; /* Transition */
    }

    .btn-back:hover {
        background: white !important;
        color: #5aae95 !important;
        transform: translateY(-2px);
    }

    .admin-divider {
        border: 0;
        height: 1px;
        background: #7bc9a7 !important;
        opacity: 0.6;
        margin: 30px 0;
    }
</style>

<div class="container-fluid p-0 mt-3">
    
    @if ($errors->any())
        <div class="alert alert-danger mt-3 rounded-4 shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="expert-card-header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon-box">
                    <i class="bi bi-collection-play fs-4"></i>
                </div>
                <div>
                    <h5 class="header-title">Upload New Session</h5>
                    <p class="text-white-50 mb-0 small">Manage your session library and client content.</p>
                </div>
            </div>
            <a href="{{ route('expert.sessions.index') }}" class="btn btn-back px-4 fw-bold shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

    <div class="form-card shadow-sm mb-5">
        <div class="card-body p-4 p-lg-5">
            <form method="POST" action="{{ route('expert.sessions.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-12 mb-4">
                        <label><i class="bi bi-fonts"></i> Session Title</label>
                        <input type="text" name="title" class="form-control" 
                               placeholder="Enter the session title here..."
                               value="{{ old('title') }}" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label><i class="bi bi-justify-left"></i> Description</label>
                        <textarea name="description" class="form-control" rows="3" 
                                  placeholder="Provide a brief overview of the session content...">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-md-6 mb-4">
                        <label><i class="bi bi-layers"></i> Session Type</label>
                        <select name="session_type" class="form-select" id="sessionType" required>
                            <option value="">-- Select Type --</option>
                            <option value="youtube" {{ old('session_type') == 'youtube' ? 'selected' : '' }}>YouTube Link</option>
                            <option value="audio" {{ old('session_type') == 'audio' ? 'selected' : '' }}>Audio File</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-4" id="youtubeField" style="display:none;">
                        <label><i class="bi bi-youtube"></i> YouTube Link</label>
                        <input type="url" name="youtube_link" class="form-control" 
                               placeholder="Paste the YouTube video URL here..."
                               value="{{ old('youtube_link') }}">
                    </div>

                    <div class="col-md-6 mb-4" id="audioField" style="display:none;">
                        <label><i class="bi bi-mic"></i> Upload Audio</label>
                        <input type="file" name="audio_file" class="form-control" accept=".mp3,.wav">
                    </div>
                </div>

                <hr class="admin-divider">

                <div class="mt-2 text-start">
                    <button type="submit" class="btn btn-expert shadow-sm">
                        <i class="bi bi-check2-circle me-2"></i> Save & Upload Session
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('sessionType');
        const youtubeField = document.getElementById('youtubeField');
        const audioField = document.getElementById('audioField');

        function toggleFields(val) {
            if(val === 'youtube'){
                youtubeField.style.display='block';
                audioField.style.display='none';
            } else if(val === 'audio'){
                youtubeField.style.display='none';
                audioField.style.display='block';
            } else {
                youtubeField.style.display='none';
                audioField.style.display='none';
            }
        }

        typeSelect.addEventListener('change', function() {
            toggleFields(this.value);
        });

        if(typeSelect.value) {
            toggleFields(typeSelect.value);
        }
    });
</script>

@endsection