{{-- resources/views/admin/meditation_contents/create.blade.php --}}

@extends('admin.layouts.admin')

@section('title', 'Add Meditation Content')

@section('content')
<div class="full-page-forest-wrapper">
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                {{-- Header --}}
                <div class="mb-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="fw-bold text-white mb-1" style="font-size: 1.75rem;"><i class="bi bi-plus-circle me-2"></i> Add Meditation Content</h2>
                        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Fill in the details to publish a new session to the library.</p>
                    </div>
                    <a href="{{ route('meditation-contents.index') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold back-btn" style="font-size: 0.9rem;">
                        <i class="bi bi-arrow-left me-1"></i> Back to List
                    </a>
                </div>

                {{-- Validation Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 bg-danger text-white">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
                            <ul class="margin-0 mb-0 ps-0 list-unstyled" style="font-size: 0.9rem;">
                                @foreach ($errors->all() as $error)
                                    <li><strong>Error:</strong> {{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                {{-- Form Card --}}
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden" style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1) !important;">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('meditation-contents.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row g-4">
                                {{-- Title --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-pencil-square me-1"></i> Title</label>
                                    <input type="text" name="title" class="form-control custom-input" 
                                           placeholder="e.g. Morning Mindfulness" value="{{ old('title') }}" required>
                                </div>

                                {{-- Type --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-tag me-1"></i> Meditation Type</label>
                                    <select name="type_id" class="form-select custom-input" required>
                                        <option value="" class="text-dark">Select Type</option>
                                        @foreach($types as $type)
                                            <option value="{{ $type->id }}" class="text-dark" {{ old('type_id') == $type->id ? 'selected' : '' }}>
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Duration --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-clock-history me-1"></i> Duration (minutes)</label>
                                    <div class="input-group">
                                        <input type="number" name="duration" class="form-control custom-input border-end-0" 
                                               placeholder="15" value="{{ old('duration') }}" min="5" max="60">
                                        <span class="input-group-text custom-input-addon text-white-50 fw-bold" style="font-size: 0.75rem;">MIN</span>
                                    </div>
                                </div>

                                {{-- Video URL --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-play-btn me-1"></i> Video URL</label>
                                    <div class="input-group">
                                        <span class="input-group-text custom-input-addon text-white-50"><i class="bi bi-link-45deg"></i></span>
                                        <input type="text" name="video_url" class="form-control custom-input" 
                                               placeholder="YouTube or Vimeo link" value="{{ old('video_url') }}">
                                    </div>
                                </div>

                                {{-- Image --}}
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-image me-1"></i> Cover Image</label>
                                    <input type="file" name="image" class="form-control custom-input file-input">
                                </div>

                                {{-- Status --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase mb-3" style="letter-spacing: 1px;"><i class="bi bi-eye me-1"></i> Visibility Status</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check custom-radio-dark">
                                            <input class="form-check-input" type="radio" name="status" id="statusActive" value="active" checked>
                                            <label class="form-check-label text-white fw-bold" for="statusActive">Active</label>
                                        </div>
                                        <div class="form-check custom-radio-dark">
                                            <input class="form-check-input" type="radio" name="status" id="statusInactive" value="inactive">
                                            <label class="form-check-label text-white fw-bold" for="statusInactive">Inactive</label>
                                        </div>
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-card-text me-1"></i> Description</label>
                                    <textarea name="description" rows="3" class="form-control custom-input" 
                                              placeholder="A brief overview...">{{ old('description') }}</textarea>
                                </div>

                                {{-- Steps --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-list-ol me-1"></i> Meditation Steps</label>
                                    <textarea name="steps" rows="5" class="form-control custom-input" 
                                              placeholder="Step 1... Step 2...">{{ old('steps') }}</textarea>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="mt-5 pt-4 border-top border-secondary d-flex gap-3">
                                <button type="submit" class="btn btn-save px-5 py-2 rounded-pill d-flex align-items-center gap-2 shadow btn-submit">
                                    <i class="bi bi-check-lg fs-5"></i>
                                    <span class="fw-bold">Save Content</span>
                                </button>
                                
                                <a href="{{ route('meditation-contents.index') }}" class="btn btn-outline-light px-5 py-2 rounded-pill d-flex align-items-center gap-2 border-secondary text-white-50 btn-cancel">
                                    <i class="bi bi-x-lg"></i>
                                    <span>Cancel</span>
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
    /* Full Page Background */
    body, .content-wrapper, .main-panel, .full-page-forest-wrapper {
        background-color: #1b4332 !important; /* Deep Forest Green */
    }

    .full-page-forest-wrapper {
        min-height: 100vh;
        width: 100%;
    }

    /* Input Styling */
    .custom-input {
        background-color: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white !important;
        padding: 0.75rem 1rem;
        border-radius: 10px !important;
        transition: all 0.3s ease;
    }

    .custom-input::placeholder { color: rgba(255, 255, 255, 0.3); }
    
    .custom-input:focus {
        background-color: rgba(255, 255, 255, 0.15) !important;
        border-color: #52b788 !important;
        box-shadow: 0 0 0 4px rgba(82, 183, 136, 0.2) !important;
    }

    .custom-input-addon {
        background-color: rgba(255, 255, 255, 0.1) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: white;
    }

    /* Buttons with TranslateY */
    .btn-submit, .btn-cancel, .back-btn {
        transition: all 0.2s ease;
    }

    /* Matched to Experts Show Page .btn-update color */
    .btn-save {
        background-color: #2d6a4f !important;
        color: white !important;
        border: none !important;
    }

    .btn-save:hover {
        background-color: #40916c !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.3) !important;
    }

    .btn-cancel:hover, .back-btn:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: white !important;
        transform: translateY(-1px);
    }

    /* Custom Radio */
    .custom-radio-dark .form-check-input {
        background-color: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.3);
    }

    .custom-radio-dark .form-check-input:checked {
        background-color: #52b788 !important;
        border-color: #52b788 !important;
    }

    .file-input {
        line-height: 1.2;
    }
</style>
@endsection