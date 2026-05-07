{{-- resources/views/admin/meditation_types/show.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'View Meditation Type')

@section('content')
<div class="full-page-forest-wrapper">
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                {{-- Header --}}
                <div class="mb-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="fw-bold text-white mb-1" style="font-size: 1.75rem;"><i class="bi bi-eye me-2"></i> View Meditation Type</h2>
                        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Reviewing the full details of this meditation category.</p>
                    </div>
                    <a href="{{ route('meditation-types.index') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold back-btn" style="font-size: 0.9rem;">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                </div>

                {{-- Details Card --}}
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
                    <div class="card-body p-4 p-md-5">
                        
                        <div class="row g-4">
                            {{-- Name --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-pencil-square me-1"></i> Meditation Type Name</label>
                                <div class="custom-input-view">
                                    <span class="mb-0 fw-bold text-white" style="font-size: 0.95rem;">{{ $type->name }}</span>
                                </div>
                            </div>

                            {{-- Status --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-toggle-on me-1"></i> Status</label>
                                <div class="custom-input-view">
                                    @if($type->status == 'active')
                                        <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.7rem;">Active</span>
                                    @else
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm" style="font-size: 0.7rem;">Inactive</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Description --}}
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-justify-left me-1"></i> Description</label>
                                <div class="custom-input-view" style="min-height: 120px; font-size: 0.95rem; line-height: 1.6;">
                                    {{ $type->description ?? 'No description provided for this category.' }}
                                </div>
                            </div>
                        </div>

                        {{-- Action Button --}}
                        <div class="mt-5 pt-4 border-top border-secondary">
                            <a href="{{ route('meditation-types.edit', $type->id) }}" class="btn px-5 py-2 rounded-pill d-flex align-items-center gap-2 shadow btn-submit d-inline-flex" style="background-color: #2d6a4f; color: white; border: none;">
                                <i class="bi bi-pencil-square fs-5"></i>
                                <span class="fw-bold" style="font-size: 0.9rem;">Edit Type</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Full Page Background - Forest Theme */
    body, .content-wrapper, .main-panel, .full-page-forest-wrapper {
        background-color: #1b4332 !important;
    }

    .full-page-forest-wrapper {
        min-height: 100vh;
        width: 100%;
    }

    /* Input View Styling */
    .custom-input-view {
        background-color: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        padding: 0.75rem 1rem;
        border-radius: 10px !important;
        width: 100%;
    }

    /* Primary Button Styling (#2d6a4f) */
    .btn-submit {
        transition: all 0.2s ease;
    }

    .btn-submit:hover {
        background-color: #40916c !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3) !important;
    }

    .back-btn {
        transition: all 0.2s ease;
    }

    .back-btn:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: white !important;
        transform: translateY(-1px);
    }

    /* Badge Customization */
    .badge {
        font-weight: 600;
        letter-spacing: 0.5px;
    }
</style>
@endsection