@extends('expert.layouts.app')

@section('title', 'Edit Profile')

@section('content')

<style>
    /* 1. THE EXPERT RULES: No Italics, No All-Caps, No Pure Black */
    .content, .content * {
        font-style: normal !important;
        text-transform: none !important;
        font-family: 'Inter', sans-serif;
    }

    /* 2. CARD DESIGN */
    .expert-card {
        border: none !important;
        border-radius: 20px !important;
        background: #ffffff !important;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03) !important;
        overflow: hidden;
    }

    /* 3. THE HEADER: MATCHED TO SIDEBAR GRADIENT */
    .expert-card-header {
        background: linear-gradient(180deg, #7bc9a7, #5aae95) !important;
        border-bottom: none !important;
        padding: 35px !important;
    }

    .header-icon-box {
        width: 45px;
        height: 45px;
        background: rgba(255, 255, 255, 0.2) !important;
        color: #ffffff !important;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .header-title {
        color: #ffffff !important;
        font-weight: 700 !important;
        margin-bottom: 2px;
    }

    .header-subtitle {
        color: rgba(255, 255, 255, 0.9) !important;
        font-size: 0.9rem;
        margin-bottom: 0;
    }

    /* 4. LABELS & ICONS: UPDATED TO SIDEBAR GREEN (#5aae95) */
    .expert-label {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #4a5568 !important;
        margin-bottom: 10px;
        font-size: 0.9rem;
    }

    .expert-label i {
        color: #5aae95 !important; /* Matches your sidebar main green */
        font-size: 1.1rem; /* Slightly larger to make the color visible */
    }

    /* 5. INPUTS WITH PERFECT SHADOW FEATURE */
    .expert-input {
        border-radius: 12px !important;
        padding: 14px 18px !important;
        border: 1.5px solid #e2e8f0 !important;
        color: #2d3748 !important;
        font-size: 0.95rem;
        transition: all 0.3s ease !important;
        background-color: #ffffff !important;
    }

    .expert-input:focus {
        border-color: #7BC9A7 !important;
        /* THE PERFECT SHADOW FEATURE ADDED BELOW */
        box-shadow: 0 8px 20px rgba(123, 201, 167, 0.25) !important;
        outline: none;
    }

    .expert-input-readonly {
        background-color: #f8fafc !important;
        color: #718096 !important;
        border-color: #edf2f7 !important;
        cursor: not-allowed;
    }

    .expert-input-readonly:focus {
        box-shadow: none !important;
        border-color: #edf2f7 !important;
    }

    /* 6. THE BUTTON */
    .btn-expert-save {
        background-color: #5aae95 !important;
        color: #ffffff !important;
        border: none !important;
        padding: 14px 35px !important;
        border-radius: 12px !important;
        font-weight: 700 !important;
        transition: all 0.3s ease !important;
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .btn-expert-save:hover {
        background-color: #4a917c !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(90, 174, 149, 0.2) !important;
    }

    .profile-img-preview {
        border: 4px solid #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-radius: 15px;
        object-fit: cover;
    }
</style>

<div class="container-fluid p-0">
    <div class="card expert-card">

        <div class="expert-card-header">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon-box">
                    <i class="bi bi-person-vcard-fill fs-4"></i>
                </div>
                <div>
                    <h5 class="header-title">Personal Information</h5>
                    <p class="header-subtitle">Update your professional details and profile photo to keep your public presence accurate and engaging.</p>
                </div>
            </div>
        </div>

        <div class="card-body p-4 p-md-5">
            <form method="POST" action="{{ route('expert.profile.update') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    {{-- Name --}}
                    <div class="col-md-6">
                        <label class="expert-label"><i class="bi bi-person-check"></i> Full name</label>
                        <input type="text" name="name" class="form-control expert-input" value="{{ $expert->user->name }}" required>
                    </div>

                    {{-- Email --}}
                    <div class="col-md-6">
                        <label class="expert-label"><i class="bi bi-envelope-at"></i> Email address</label>
                        <input type="email" class="form-control expert-input expert-input-readonly" value="{{ $expert->user->email }}" readonly>
                    </div>

                    {{-- Phone --}}
                    <div class="col-md-6">
                        <label class="expert-label"><i class="bi bi-telephone"></i> Phone number</label>
                        <input type="text" name="phone" class="form-control expert-input" value="{{ $expert->phone }}">
                    </div>

                    {{-- Specialization --}}
                    <div class="col-md-6">
                        <label class="expert-label"><i class="bi bi-patch-check"></i> Specialization</label>
                        <input type="text" name="specialization" class="form-control expert-input" value="{{ $expert->specialization }}" required>
                    </div>

                    {{-- Experience --}}
                    <div class="col-md-6">
                        <label class="expert-label"><i class="bi bi-hourglass-split"></i> Experience (years)</label>
                        <input type="number" name="experience" class="form-control expert-input" value="{{ $expert->experience }}" min="0" max="80" required>
                    </div>

                    {{-- Profile Image --}}
                    <div class="col-md-6">
                        <label class="expert-label"><i class="bi bi-camera"></i> Profile photo</label>
                        <input type="file" name="profile_image" class="form-control expert-input">
                    </div>

                    {{-- Bio --}}
                    <div class="col-md-12">
                        <label class="expert-label"><i class="bi bi-journal-text"></i> Professional bio</label>
                        <textarea name="bio" class="form-control expert-input" rows="5" placeholder="Provide a brief overview of your professional background and expertise...">{{ $expert->bio }}</textarea>
                    </div>

                    {{-- Image Preview --}}
                    @if($expert->profile_image)
                    <div class="col-md-12">
                        <label class="expert-label"><i class="bi bi-image"></i> Current photo</label>
                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-4 border border-dashed">
                            <img src="{{ asset('expert_images/'.$expert->profile_image) }}" width="80" height="80" class="profile-img-preview">
                            <div>
                                <p class="mb-0 fw-bold small text-dark">Currently active photo</p>
                                <p class="mb-0 text-muted extra-small">This image is displayed on your public expert profile.</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="mt-5">
                    <button type="submit" class="btn-expert-save">
                        <i class="bi bi-check2-circle me-2"></i> Save profile changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection