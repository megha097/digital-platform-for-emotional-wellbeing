@extends('expert.layouts.app')

@section('title','Edit Course')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    .content, .content * {
        font-family: 'Inter', sans-serif !important;
        font-style: normal !important;
        text-transform: none !important;
    }

    /* SIGNATURE EXPERT HEADER */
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

    /* FORM CARD */
    .table-card {
        background: #ffffff;
        border: none !important;
        box-shadow: 0 10px 30px rgba(90, 174, 149, 0.05) !important;
        border-radius: 0 0 20px 20px !important;
        padding: 30px 35px;
    }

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

    /* INPUT STYLING WITH SESSION MODULE SHADOW */
    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1.5px solid #e2ece8;
        background-color: #f8faf9;
        transition: all 0.3s ease; /* Fast, smooth transition */
    }

    .form-control:focus, .form-select:focus {
        background-color: #ffffff;
        border-color: #7bc9a7 !important;
        outline: none;
        box-shadow: 0 8px 20px rgba(123, 201, 167, 0.25) !important; /* Added Session Module Shadow */
    }

    /* PILL BUTTONS */
    .btn-custom {
        border-radius: 50rem !important;
        padding: 10px 28px;
        font-weight: 700 !important;
        transition: all 0.3s ease !important; /* Unified Transition speed */
    }

    .btn-update {
        background: #5aae95 !important;
        color: white !important;
        border: none !important;
    }

    .btn-update:hover {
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
        transform: translateY(-1px);
    }

    .btn-cancel {
        background: #f8faf9 !important;
        border: 1.5px solid #e2ece8 !important;
        color: #64748b !important;
    }

    .btn-cancel:hover {
        background: #f1f5f9 !important;
        color: #334155 !important;
        transform: translateY(-1px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05) !important;
    }

    .session-box {
        background: #F2FAF7;
        border: 1.5px solid #e2ece8;
        border-radius: 15px;
        padding: 20px;
        max-height: 250px;
        overflow-y: auto;
    }

    .form-check {
        background: #ffffff;
        border: 1px solid #e2ece8;
        border-radius: 10px;
        padding: 10px 15px;
        transition: all 0.2s ease;
    }

    .course-img-preview {
        width: 120px;
        height: 80px;
        object-fit: cover;
        border-radius: 12px;
        border: 2px solid #e2ece8;
    }

    .expert-divider {
        border: 0;
        height: 1px;
        background: #7bc9a7 !important;
        opacity: 0.3;
        margin: 30px 0;
    }
</style>

<div class="container-fluid p-0 mt-3">

    {{-- Header --}}
    <div class="expert-card-header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon-box">
                    <i class="bi bi-pencil-square fs-4"></i>
                </div>
                <div>
                    <h5 class="header-title">Edit Course</h5>
                    <p class="text-white-50 mb-0 small">Update your course details and session list.</p>
                </div>
            </div>
            <a href="{{ route('expert.courses.index') }}" class="btn btn-back btn-custom d-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="table-card mb-5">
        <form action="{{ route('expert.courses.update', $course->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-12 mb-4">
                    <label><i class="bi bi-fonts"></i> Course Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $course->title) }}" required>
                    @error('title') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-12 mb-4">
                    <label><i class="bi bi-justify-left"></i> Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $course->description) }}</textarea>
                    @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-12 mb-4">
                    <label><i class="bi bi-collection-play"></i> Select Sessions</label>
                    <div class="session-box d-flex flex-wrap gap-3">
                        @foreach($sessions as $session)
                            <div class="form-check d-flex align-items-center">
                                <input class="form-check-input me-2" type="checkbox" name="sessions[]" value="{{ $session->id }}" id="session{{ $session->id }}" {{ in_array($session->id, $selectedSessions) ? 'checked' : '' }}>
                                <label class="form-check-label mb-0 text-dark" style="text-transform: none; font-weight: 500;" for="session{{ $session->id }}">
                                    {{ $session->title }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <label><i class="bi bi-image"></i> Cover Image</label>
                    <input type="file" name="cover_image" class="form-control" accept="image/*">
                    @if($course->cover_image)
                        <div class="mt-3">
                            <p class="small text-muted mb-2">Current Cover:</p>
                            <img src="{{ asset('uploads/courses/'.$course->cover_image) }}" class="course-img-preview shadow-sm">
                        </div>
                    @endif
                    @error('cover_image') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-6 mb-4">
                    <label><i class="bi bi-toggle-on"></i> Status</label>
                    <select name="status" class="form-select" required>
                        <option value="draft" {{ old('status', $course->status)=='draft'?'selected':'' }}>Draft</option>
                        <option value="published" {{ old('status', $course->status)=='published'?'selected':'' }}>Published</option>
                    </select>
                </div>
            </div>

            <hr class="expert-divider">

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-update btn-custom shadow-sm">
                    <i class="bi bi-check2-circle me-2"></i> Update Course
                </button>
                <a href="{{ route('expert.courses.index') }}" class="btn btn-cancel btn-custom shadow-sm d-flex align-items-center gap-2">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection