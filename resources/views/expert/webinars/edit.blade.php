@extends('expert.layouts.app')

@section('title', 'Edit Webinar')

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

    /* INPUT STYLING */
    .form-control, .form-select {
        border-radius: 12px;
        padding: 12px 15px;
        border: 1.5px solid #e2ece8;
        background-color: #f8faf9;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        background-color: #ffffff !important;
        border-color: #7bc9a7 !important;
        outline: none !important;
        box-shadow: 0 8px 20px rgba(123, 201, 167, 0.25) !important;
    }

    /* PILL BUTTONS */
    .btn-custom {
        border-radius: 50rem !important;
        padding: 10px 28px;
        font-weight: 700 !important;
        transition: all 0.3s ease !important;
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
        transition: all 0.3s ease !important;
    }

    .btn-back:hover {
        background: white !important;
        color: #5aae95 !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
                    <h5 class="header-title">Edit Webinar</h5>
                    <p class="text-white-50 mb-0 small">Modify your live session details.</p>
                </div>
            </div>
            <a href="{{ route('expert.webinars.index') }}" class="btn btn-back btn-custom d-flex align-items-center gap-2">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="table-card mb-5">
        <form action="{{ route('expert.webinars.update', $webinar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                {{-- Title --}}
                <div class="col-md-12 mb-4">
                    <label><i class="bi bi-fonts"></i> Webinar Title</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $webinar->title) }}" required>
                    @error('title')
                        <small class="text-danger ps-2">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Date & Time --}}
                <div class="col-md-6 mb-4">
                    <label><i class="bi bi-calendar-event"></i> Date & Time</label>
                    <input type="datetime-local" name="date_time" class="form-control" value="{{ old('date_time', date('Y-m-d\TH:i', strtotime($webinar->date_time))) }}" required>
                    @error('date_time')
                        <small class="text-danger ps-2">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="col-md-6 mb-4">
                    <label><i class="bi bi-toggle-on"></i> Status</label>
                    <select name="status" class="form-select" required>
                        <option value="draft" {{ old('status', $webinar->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $webinar->status) == 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                    @error('status')
                        <small class="text-danger ps-2">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Meeting Link --}}
                <div class="col-md-12 mb-4">
                    <label><i class="bi bi-link-45deg"></i> Meeting Link</label>
                    <input type="url" name="meeting_link" class="form-control" value="{{ old('meeting_link', $webinar->meeting_link) }}" placeholder="https://zoom.us/j/..." required>
                    @error('meeting_link')
                        <small class="text-danger ps-2">{{ $message }}</small>
                    @enderror
                </div>
            </div>

            <hr class="expert-divider">

            {{-- Actions --}}
            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-update btn-custom shadow-sm">
                    <i class="bi bi-check2-circle me-2"></i> Update Webinar
                </button>
                <a href="{{ route('expert.webinars.index') }}" class="btn btn-cancel btn-custom shadow-sm d-flex align-items-center gap-2">
                    <i class="bi bi-x-circle"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection