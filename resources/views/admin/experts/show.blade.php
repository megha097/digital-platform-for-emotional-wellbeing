{{-- resources/views/admin/experts/show.blade.php --}}

@extends('admin.layouts.admin')

@section('title', 'View Expert')

@section('content')
<div class="full-page-forest-wrapper" style="background-color: #1b4332; min-height: 100vh;">
    <div class="container-fluid py-4">
        
        {{-- Page Header --}}
        <div class="mb-4 d-flex justify-content-between align-items-center" style="max-width: 1000px; margin: 0 auto;">
            <div>
                <h2 class="fw-bold text-white mb-1 d-flex align-items-center gap-3" style="font-size: 1.75rem;">
                    <i class="bi bi-person-vcard"></i> Expert Profile
                </h2>
                <p class="text-white-50 mb-0 small">Reviewing professional details for {{ $expert->user->name }}.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.experts.index') }}" class="btn btn-outline-light rounded-pill px-4 py-2 d-flex align-items-center gap-2 back-btn shadow-sm" style="font-size: 0.9rem; border-color: rgba(255,255,255,0.3);">
                    <i class="bi bi-arrow-left"></i>
                    <span class="fw-bold">Back</span>
                </a>
                <a href="{{ route('admin.experts.edit', $expert->id) }}" class="btn btn-update rounded-pill px-4 py-2 d-flex align-items-center gap-2 shadow-sm">
                    <i class="bi bi-pencil-square"></i>
                    <span class="fw-bold">Edit Profile</span>
                </a>
            </div>
        </div>

        <div class="d-flex justify-content-center">
            <div style="width: 1000px;">
                
                {{-- Profile Header Card --}}
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-4">
                            <div class="p-1 rounded-circle border shadow-sm" style="width: 110px; height: 110px; overflow: hidden; flex-shrink: 0; background: rgba(0,0,0,0.2); border-color: rgba(255,255,255,0.2) !important;">
                                @if($expert->profile_image)
                                    <img src="{{ asset('expert_images/'.$expert->profile_image) }}" class="w-100 h-100" style="object-fit: cover;">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white-50">
                                        <i class="bi bi-person fs-1"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h3 class="fw-bold text-white mb-2">{{ $expert->user->name }}</h3>
                                <div class="d-flex gap-3 align-items-center">
                                    @if($expert->status == 'active')
                                        <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">Active</span>
                                    @else
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm">Inactive</span>
                                    @endif
                                    <span class="text-white-50 small border-start border-white-10 ps-3">ID: #{{ $expert->id }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Details Grid --}}
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
                    <div class="card-body p-5">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                            
                            {{-- Email --}}
                            <div>
                                <label class="form-label fw-bold text-white-50 small text-uppercase mb-1" style="letter-spacing: 1px;">
                                    <i class="bi bi-envelope me-1"></i> Email Address
                                </label>
                                <div class="py-2 border-bottom border-white-10 text-white">
                                    <span style="font-size: 1.05rem;">{{ $expert->user->email }}</span>
                                </div>
                            </div>

                            {{-- Phone --}}
                            <div>
                                <label class="form-label fw-bold text-white-50 small text-uppercase mb-1" style="letter-spacing: 1px;">
                                    <i class="bi bi-telephone me-1"></i> Phone Number
                                </label>
                                <div class="py-2 border-bottom border-white-10 text-white">
                                    <span style="font-size: 1.05rem;">{{ $expert->phone ?? 'Not provided' }}</span>
                                </div>
                            </div>

                            {{-- Specialization --}}
                            <div>
                                <label class="form-label fw-bold text-white-50 small text-uppercase mb-1" style="letter-spacing: 1px;">
                                    <i class="bi bi-patch-check me-1"></i> Specialization
                                </label>
                                <div class="py-2 border-bottom border-white-10">
                                    <span class="type-label rounded-pill">{{ $expert->specialization }}</span>
                                </div>
                            </div>

                            {{-- Experience --}}
                            <div>
                                <label class="form-label fw-bold text-white-50 small text-uppercase mb-1" style="letter-spacing: 1px;">
                                    <i class="bi bi-calendar3 me-1"></i> Total Experience
                                </label>
                                <div class="py-2 border-bottom border-white-10 text-white">
                                    <span style="font-size: 1.05rem;">{{ $expert->experience }} <small class="text-white-50 ms-1">Years</small></span>
                                </div>
                            </div>

                            {{-- Bio --}}
                            <div style="grid-column: span 2;">
                                <label class="form-label fw-bold text-white-50 small text-uppercase mb-3" style="letter-spacing: 1px;">
                                    <i class="bi bi-blockquote-left me-1"></i> Expert Biography
                                </label>
                                <div class="p-4 rounded-4 text-white" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.05); white-space: pre-line; line-height: 1.8; color: rgba(255,255,255,0.8) !important;">
                                    {{ $expert->bio ?? 'No biography provided.' }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body, .content-wrapper, .main-panel, .full-page-forest-wrapper { background-color: #1b4332 !important; }
    
    .border-white-10 { border-color: rgba(255,255,255,0.1) !important; }

    .type-label {
        background: rgba(0, 0, 0, 0.2);
        color: #40916c;
        padding: 5px 16px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 1px solid rgba(64, 145, 108, 0.2);
    }

    .btn-update {
        background-color: #2d6a4f;
        color: white;
        transition: all 0.3s;
        border: none;
    }

    .btn-update:hover {
        background-color: #40916c;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .back-btn { 
        transition: all 0.3s ease; 
        color: white !important; 
    }
    .back-btn:hover { 
        background-color: rgba(255, 255, 255, 0.1) !important; 
        transform: translateY(-2px); 
    }
</style>
@endsection