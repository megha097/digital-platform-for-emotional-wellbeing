{{-- resources/views/admin/meditation_types/edit.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'Edit Meditation Type')

@section('content')
<div class="full-page-forest-wrapper">
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                {{-- Header --}}
                <div class="mb-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h2 class="fw-bold text-white mb-1" style="font-size: 1.75rem;"><i class="bi bi-pencil-square me-2"></i> Edit Meditation Type</h2>
                        <p class="text-white-50 mb-0" style="font-size: 0.875rem;">Update the category details for "{{ $type->name }}"</p>
                    </div>
                    <a href="{{ route('meditation-types.index') }}" class="btn btn-outline-light rounded-pill px-4 py-2 fw-bold back-btn" style="font-size: 0.9rem;">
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
                        <form action="{{ route('meditation-types.update', $type->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">
                                {{-- Name --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-pencil-square me-1"></i> Meditation Type Name</label>
                                    <input type="text" name="name" class="form-control custom-input" 
                                           value="{{ old('name', $type->name) }}" required>
                                </div>

                                {{-- Status --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase mb-3" style="letter-spacing: 1px;"><i class="bi bi-toggle-on me-1"></i> Status</label>
                                    <div class="d-flex gap-4">
                                        <div class="form-check custom-radio-dark">
                                            <input class="form-check-input" type="radio" name="status" id="statusActive" value="active" {{ $type->status == 'active' ? 'checked' : '' }}>
                                            <label class="form-check-label text-white fw-bold" for="statusActive">Active</label>
                                        </div>
                                        <div class="form-check custom-radio-dark">
                                            <input class="form-check-input" type="radio" name="status" id="statusInactive" value="inactive" {{ $type->status == 'inactive' ? 'checked' : '' }}>
                                            <label class="form-check-label text-white fw-bold" for="statusInactive">Inactive</label>
                                        </div>
                                    </div>
                                </div>

                                {{-- Description --}}
                                <div class="col-md-12">
                                    <label class="form-label fw-bold text-white-50 small text-uppercase" style="letter-spacing: 1px;"><i class="bi bi-justify-left me-1"></i> Description</label>
                                    <textarea name="description" rows="4" class="form-control custom-input" 
                                              placeholder="Briefly describe this category...">{{ old('description', $type->description) }}</textarea>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="mt-5 pt-4 border-top border-secondary d-flex gap-3">
                                <button type="submit" class="btn btn-submit px-5 py-2 rounded-pill d-flex align-items-center gap-2 shadow" style="background-color: #2d6a4f; color: white; border: none;">
                                    <i class="bi bi-arrow-repeat fs-5"></i>
                                    <span class="fw-bold">Update Type</span>
                                </button>
                                
                                <a href="{{ route('meditation-types.index') }}" class="btn btn-outline-light px-5 py-2 rounded-pill d-flex align-items-center gap-2 border-secondary text-white-50 btn-cancel">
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
        background-color: #1b4332 !important;
    }

    .full-page-forest-wrapper {
        min-height: 100vh;
        width: 100%;
    }

    /* Input Styling matching Content Edit */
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

    /* Button Animations and Colors */
    .btn-submit {
        transition: all 0.2s ease;
    }

    .btn-submit:hover {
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

    /* Custom Radio styling */
    .custom-radio-dark .form-check-input {
        background-color: rgba(255, 255, 255, 0.1);
        border-color: rgba(255, 255, 255, 0.3);
    }

    .custom-radio-dark .form-check-input:checked {
        background-color: #52b788 !important;
        border-color: #52b788 !important;
    }
</style>
@endsection