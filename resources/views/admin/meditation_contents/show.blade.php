{{-- resources/views/admin/meditation_contents/show.blade.php --}}

@extends('admin.layouts.admin')

@section('title', 'View Meditation Content')

@section('content')
<div class="full-page-forest-wrapper">
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                {{-- Header --}}
                <div class="mb-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="fw-bold text-white mb-1" style="font-size: 1.75rem;"><i class="bi bi-eye me-2"></i> View Meditation Content</h2>
                        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Reviewing the details of this meditation session.</p>
                    </div>
                    <a href="{{ route('meditation-contents.index') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold back-btn" style="font-size: 0.9rem;">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                </div>

                {{-- Details Card --}}
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
                    <div class="card-body p-4 p-md-5">
                        
                        <div class="row g-4">
                            <div class="col-md-12">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-pencil-square me-1"></i> Title</label>
                                <div class="custom-input-view">{{ $meditation_contents->title }}</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-tag me-1"></i> Meditation Type</label>
                                <div class="custom-input-view">{{ optional($meditation_contents->meditationType)->name }}</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-clock-history me-1"></i> Duration (minutes)</label>
                                <div class="custom-input-view">{{ $meditation_contents->duration }} MIN</div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-shield-check me-1"></i> Status</label>
                                <div class="custom-input-view">
                                    @if($meditation_contents->status == 'active')
                                        <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm">Active</span>
                                    @else
                                        <span class="badge bg-secondary px-3 py-2 rounded-pill shadow-sm">Inactive</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-play-btn me-1"></i> Video URL</label>
                                <div class="custom-input-view">
                                    <a href="{{ $meditation_contents->video_url }}" target="_blank" class="text-white text-decoration-none">
                                        <i class="bi bi-link-45deg me-1"></i> {{ $meditation_contents->video_url }}
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-image me-1"></i> Cover Image</label>
                                <div class="mt-2">
                                    @if($meditation_contents->image)
                                        <img src="{{ asset('meditation_images/'.$meditation_contents->image) }}" class="rounded-3 border border-secondary shadow" style="max-width: 250px;">
                                    @else
                                        <div class="custom-input-view text-white-50">No image uploaded</div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-card-text me-1"></i> Description</label>
                                <div class="custom-input-view" style="min-height: 80px;">{{ $meditation_contents->description }}</div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-list-ol me-1"></i> Meditation Steps</label>
                                <div class="custom-input-view" style="white-space: pre-line; min-height: 150px;">{{ $meditation_contents->steps }}</div>
                            </div>
                        </div>

                        {{-- Action Button --}}
                        <div class="mt-5 pt-4 border-top border-secondary">
                            <a href="{{ route('meditation-contents.edit', $meditation_contents->id) }}" class="btn btn-save px-5 py-2 rounded-pill d-flex align-items-center gap-2 shadow btn-submit d-inline-flex">
                                <i class="bi bi-pencil-square fs-5"></i>
                                <span class="fw-bold">Edit Content</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    body, .content-wrapper, .main-panel, .full-page-forest-wrapper { background-color: #1b4332 !important; }
    .full-page-forest-wrapper { min-height: 100vh; width: 100%; }
    .custom-input-view { background-color: rgba(255, 255, 255, 0.1) !important; border: 1px solid rgba(255, 255, 255, 0.1) !important; color: white !important; padding: 0.75rem 1rem; border-radius: 10px !important; width: 100%; }

    /* Button Styling */
    .btn-save { background-color: #2d6a4f !important; color: white !important; border: none !important; transition: all 0.2s ease; }
    .btn-save:hover { background-color: #40916c !important; color: white !important; transform: translateY(-1px); box-shadow: 0 5px 15px rgba(0,0,0,0.3) !important; }
    
    .back-btn:hover { background-color: rgba(255, 255, 255, 0.1); color: white !important; transform: translateY(-1px); }
</style>
@endsection