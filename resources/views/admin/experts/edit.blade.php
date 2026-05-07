{{-- resources/views/admin/experts/edit.blade.php --}}

@extends('admin.layouts.admin')

@section('title', 'Edit Expert')

@section('content')
<div class="full-page-forest-wrapper" style="background-color: #1b4332; min-height: 100vh;">
    <div class="container-fluid py-4">
        
        {{-- Page Header --}}
        <div class="mb-4 d-flex justify-content-between align-items-center" style="max-width: 1000px; margin: 0 auto;">
            <div>
                <h2 class="fw-bold text-white mb-1 d-flex align-items-center gap-3" style="font-size: 1.75rem;">
                    <i class="bi bi-person-gear"></i> Edit Meditation Expert
                </h2>
                <p class="text-white-50 mb-0 small">Modify the professional profile and credentials for this expert.</p>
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
                        <form action="{{ route('admin.experts.update', $expert->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                                
                                {{-- Name --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-person me-1"></i> Expert Name</label>
                                    <input type="text" name="name" value="{{ old('name', $expert->user->name) }}" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white" required>
                                </div>

                                {{-- Email --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-envelope me-1"></i> Email Address</label>
                                    <input type="email" name="email" value="{{ old('email', $expert->user->email) }}" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white" required>
                                </div>

                                {{-- Phone --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-telephone me-1"></i> Phone</label>
                                    <input type="text" name="phone" value="{{ old('phone', $expert->phone) }}" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white">
                                </div>

                                {{-- Specialization --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-patch-check me-1"></i> Specialization</label>
                                    <input type="text" name="specialization" value="{{ old('specialization', $expert->specialization) }}" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white">
                                </div>

                                {{-- Experience --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-calendar3 me-1"></i> Experience</label>
                                    <div class="input-group">
                                        <input type="number" name="experience" value="{{ old('experience', $expert->experience) }}" 
                                               class="form-control glass-input border-0 rounded-start-3 py-2 text-white" min="3" max="50">
                                        <span class="input-group-text border-0 rounded-end-3 text-white-50 small" style="background: rgba(255,255,255,0.08);">years</span>
                                    </div>
                                </div>

                                {{-- Password --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-shield-lock me-1"></i> Password <span class="text-lowercase fw-normal">(Leave blank to keep same)</span></label>
                                    <input type="password" name="password" 
                                           class="form-control glass-input border-0 rounded-3 py-2 text-white" 
                                           placeholder="••••••••">
                                </div>

                                {{-- Profile Image & Preview --}}
                                <div style="grid-column: span 2;">
                                    <div class="p-3 rounded-4 border d-flex align-items-center gap-4" style="background: rgba(255,255,255,0.03); border-color: rgba(255,255,255,0.1) !important;">
                                        <div class="p-1 rounded-circle border shadow-sm position-relative" style="width: 80px; height: 80px; overflow: hidden; flex-shrink: 0; background: rgba(0,0,0,0.2); border-color: rgba(255,255,255,0.2) !important;">
                                            @if($expert->profile_image)
                                                <img src="{{ asset('expert_images/'.$expert->profile_image) }}" class="w-100 h-100" style="object-fit: cover;">
                                            @else
                                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white-50">
                                                    <i class="bi bi-image" style="font-size: 1.5rem;"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1">
                                            <label class="form-label fw-bold text-white-50 small text-uppercase mb-1"><i class="bi bi-camera me-1"></i> Change Profile Image</label>
                                            <input type="file" name="profile_image" class="form-control glass-input border-0 rounded-3 py-1 text-white">
                                            <div class="form-text text-white-50 small mt-1">Select a new file only if you want to replace the current photo.</div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Status --}}
                                <div>
                                    <label class="form-label fw-bold text-white-50 small text-uppercase mb-2"><i class="bi bi-activity me-1"></i> Expert Status</label>
                                    <div class="d-flex gap-4 mt-1">
                                        <div class="form-check custom-radio">
                                            <input class="form-check-input" type="radio" name="status" id="statusActive" value="active" {{ $expert->status == 'active' ? 'checked' : '' }}>
                                            <label class="form-check-label text-white fw-semibold" for="statusActive">
                                                Active
                                            </label>
                                        </div>
                                        <div class="form-check custom-radio">
                                            <input class="form-check-input" type="radio" name="status" id="statusInactive" value="inactive" {{ $expert->status == 'inactive' ? 'checked' : '' }}>
                                            <label class="form-check-label text-white fw-semibold" for="statusInactive">
                                                Inactive
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                {{-- Bio --}}
                                <div style="grid-column: span 2;">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase"><i class="bi bi-blockquote-left me-1"></i> Biography / About</label>
                                    <textarea name="bio" rows="4" 
                                    class="form-control glass-input border-0 rounded-3 text-white">{{ old('bio', $expert->bio) }}</textarea>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="mt-5 pt-4 border-top border-white-10 d-flex gap-2">
                                <button type="submit" class="btn btn-update px-4 py-2 rounded-pill shadow-sm d-flex align-items-center gap-2">
                                    <i class="bi bi-arrow-repeat fs-5"></i>
                                    <span class="fw-bold">Update Expert Profile</span>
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
        color: white !important;
        outline: none;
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