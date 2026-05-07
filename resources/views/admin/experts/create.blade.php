{{-- resources/views/admin/experts/create.blade.php --}}

@extends('admin.layouts.admin')

@section('title', 'Add Expert')

@section('content')
<div class="full-page-forest-wrapper" style="background-color: #1b4332; min-height: 100vh;">
    <div class="container-fluid py-4">
        
        {{-- Page Header --}}
        <div class="mb-4 d-flex justify-content-between align-items-center" style="max-width: 1000px; margin: 0 auto;">
            <div>
                <h2 class="fw-bold text-white mb-1 d-flex align-items-center gap-3" style="font-size: 1.75rem;">
                    <i class="bi bi-person-plus"></i> Add Meditation Expert
                </h2>
                <p class="text-white-50 mb-0 small">Create a new professional profile for your meditation guides.</p>
            </div>
            <a href="{{ route('admin.experts.index') }}" class="btn btn-outline-light rounded-pill px-4 py-2 d-flex align-items-center gap-2 back-btn shadow-sm" style="font-size: 0.9rem; border-color: rgba(255,255,255,0.3);">
                <i class="bi bi-arrow-left"></i>
                <span class="fw-bold">Back to List</span>
            </a>
        </div>

        <div class="d-flex justify-content-center">
            <div style="width: 1000px;">
                
                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-lg rounded-4 mb-4" style="background: rgba(220, 53, 69, 0.2); color: #ffb3b3;">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li><i class="bi bi-exclamation-circle me-2"></i>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form Card --}}
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
                    <div class="card-body p-5">
                        <form action="{{ route('admin.experts.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                                
                                {{-- Name --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-person me-1"></i> Expert Name</label>
                                    <input type="text" name="name" value="{{ old('name') }}" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white" 
                                           placeholder="Enter full name" required>
                                </div>

                                {{-- Email --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-envelope me-1"></i> Email Address</label>
                                    <input type="email" name="email" value="{{ old('email') }}" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white" 
                                           placeholder="expert@example.com" required>
                                </div>

                                {{-- Phone --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-telephone me-1"></i> Phone</label>
                                    <input type="text" name="phone" value="{{ old('phone') }}" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white" 
                                           placeholder="+1 234 567 890">
                                </div>

                                {{-- Specialization --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-patch-check me-1"></i> Specialization</label>
                                    <input type="text" name="specialization" value="{{ old('specialization') }}" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white" 
                                           placeholder="e.g. Zen Meditation, Yoga">
                                </div>

                                {{-- Experience --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-calendar3 me-1"></i> Experience (Years)</label>
                                    <div class="input-group">
                                        <input type="number" name="experience" value="{{ old('experience') }}" 
                                               class="form-control glass-input border-0 rounded-start-3 py-2 text-white" 
                                               placeholder="e.g. 3" min="3" max="50">
                                        <span class="input-group-text border-0 rounded-end-3 text-white-50 small" style="background: rgba(255,255,255,0.08);">years</span>
                                    </div>
                                </div>

                                {{-- Password --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-shield-lock me-1"></i> Account Password</label>
                                    <input type="password" name="password" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white" 
                                           placeholder="Minimum 8 characters" required>
                                </div>

                                {{-- Profile Image --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-camera me-1"></i> Profile Image</label>
                                    <input type="file" name="profile_image" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white">
                                </div>

                                {{-- Status --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase mb-2"><i class="bi bi-activity me-1"></i> Expert Status</label>
                                    <div class="d-flex gap-4 mt-1">
                                        <div class="form-check custom-radio">
                                            <input class="form-check-input" type="radio" name="status" id="statusActive" value="active" checked>
                                            <label class="form-check-label text-white fw-semibold" for="statusActive">Active</label>
                                        </div>
                                        <div class="form-check custom-radio">
                                            <input class="form-check-input" type="radio" name="status" id="statusInactive" value="inactive">
                                            <label class="form-check-label text-white fw-semibold" for="statusInactive">Inactive</label>
                                        </div>
                                    </div>
                                </div>

                                {{-- Bio - Spans full width --}}
                                <div style="grid-column: span 2;">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-blockquote-left me-1"></i> Biography / About</label>
                                    <textarea name="bio" rows="4" 
                                              class="form-control glass-input border-0 rounded-3 text-white" 
                                              placeholder="Describe the expert's background and teaching style...">{{ old('bio') }}</textarea>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="mt-5 pt-4 border-top border-white-10 d-flex gap-2">
                                <button type="submit" class="btn btn-save px-4 py-2 rounded-pill shadow-sm d-flex align-items-center gap-2">
                                    <i class="bi bi-check-lg"></i>
                                    <span class="fw-bold">Save Expert</span>
                                </button>
                                
                                <a href="{{ route('admin.experts.index') }}" class="btn btn-outline-light px-4 py-2 rounded-pill border shadow-xs back-btn" style="border-color: rgba(255,255,255,0.3);">
                                    <i class="bi bi-x-lg me-1"></i> <span>Cancel</span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body, .content-wrapper, .main-panel, .full-page-forest-wrapper { background-color: #1b4332 !important; }
    
    .border-white-10 { border-color: rgba(255,255,255,0.1) !important; }

    .glass-input {
        background: rgba(255, 255, 255, 0.08) !important;
        transition: all 0.3s ease;
    }

    .glass-input:focus {
        background: rgba(255, 255, 255, 0.12) !important;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.1);
        outline: none;
    }

    .glass-input::placeholder {
        color: rgba(255, 255, 255, 0.4) !important;
    }

    .btn-save {
        background-color: #2d6a4f;
        color: white;
        transition: all 0.3s;
    }

    .btn-save:hover {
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

    .form-check-input {
        background-color: rgba(255,255,255,0.1);
        border-color: rgba(255,255,255,0.3);
    }

    .form-check-input:checked {
        background-color: #2d6a4f;
        border-color: #40916c;
    }
</style>
@endsection