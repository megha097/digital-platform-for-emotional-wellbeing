@extends('expert.layouts.app')

@section('title', 'Upload Blog')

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

    .form-control:focus, .form-select:focus {
        background-color: #ffffff;
        box-shadow: 0 8px 20px rgba(123, 201, 167, 0.25) !important;
        border-color: #7BC9A7 !important;
        outline: none;
    }

    /* 6. CUSTOM BUTTONS */
    .btn-expert {
        background: #5aae95 !important;
        color: white !important;
        border: none !important;
        padding: 12px 35px;
        border-radius: 50rem !important;
        font-weight: 700 !important;
        transition: all 0.3s ease !important;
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
        border-radius: 50rem !important;
        transition: all 0.3s ease !important;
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
                    <i class="bi bi-journal-plus fs-4"></i>
                </div>
                <div>
                    <h5 class="header-title">Upload New Blog</h5>
                    <p class="text-white-50 mb-0 small">Share your insights and stories with your audience.</p>
                </div>
            </div>
            <a href="{{ route('expert.blogs.index') }}" class="btn btn-back px-4 fw-bold shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to List
            </a>
        </div>
    </div>

    <div class="form-card shadow-sm mb-5">
        <div class="card-body p-4 p-lg-5">
            <form method="POST" action="{{ route('expert.blogs.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    {{-- Title --}}
                    <div class="col-md-12 mb-4">
                        <label><i class="bi bi-type-h1"></i> Blog Title</label>
                        <input type="text" name="title" class="form-control" 
                               placeholder="Catchy and descriptive title..."
                               value="{{ old('title') }}" required>
                    </div>

                    {{-- Description --}}
                    <div class="col-md-12 mb-4">
                        <label><i class="bi bi-textarea-t"></i> Description</label>
                        <textarea name="description" class="form-control" rows="5" 
                                  placeholder="Write the main content of your blog here...">{{ old('description') }}</textarea>
                    </div>

                    {{-- Image Upload --}}
                    <div class="col-md-6 mb-4">
                        <label><i class="bi bi-image"></i> Cover Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted mt-2 d-block">Recommended size: 1200x800px (JPG, PNG)</small>
                    </div>

                    {{-- Status Select --}}
                    <div class="col-md-6 mb-4">
                        <label><i class="bi bi-eye"></i> Publication Status</label>
                        <select name="status" class="form-select" required>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published (Live)</option>
                        </select>
                    </div>
                </div>

                <hr class="admin-divider">

                <div class="mt-2 text-start">
                    <button type="submit" class="btn btn-expert shadow-sm">
                        <i class="bi bi-cloud-arrow-up me-2"></i> Post Blog Now
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection