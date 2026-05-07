@extends('expert.layouts.app')

@section('title', 'My Webinars')

@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

    .content, .content * {
        font-family: 'Inter', sans-serif !important;
        text-transform: none !important;
    }

    /* 1. SIGNATURE EXPERT HEADER */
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

    /* 2. CREATE BUTTON TRANSITION */
    .btn-create-webinar {
        background: rgba(255, 255, 255, 0.2) !important;
        border: 1px solid rgba(255, 255, 255, 0.4) !important;
        color: white !important;
        transition: all 0.3s ease !important;
    }

    .btn-create-webinar:hover {
        background: white !important;
        color: #5aae95 !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* 3. TABLE CARD */
    .table-card {
        background: #ffffff;
        border-radius: 0 0 20px 20px !important;
        box-shadow: 0 10px 30px rgba(90, 174, 149, 0.05) !important;
        overflow: hidden;
    }

    .table thead th {
        background: #f8fafc !important;
        color: #64748b !important;
        font-size: 0.75rem !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        font-weight: 700 !important;
        padding: 1rem 1.25rem !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    /* 4. ROW COLORS & HOVER */
    .table tbody tr:nth-child(odd) td { background-color: #F2FAF7; }
    .table tbody tr:nth-child(even) td { background-color: #E7F5F0; }
    
    .table tbody tr:hover td {
        background-color: #dcf7ec !important;
        transition: background-color 0.2s ease;
    }

    /* 5. STATUS BADGES */
    .status-badge {
        display: inline-flex; align-items: center;
        padding: 4px 12px; border-radius: 6px;
        font-size: 0.7rem; font-weight: 700;
        color: white;
    }
    .status-published { background: #10b981; }
    .status-draft { background: #f59e0b; }

    /* 6. ACTION ICONS */
    .action-icon {
        width: 36px; height: 36px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid #d7efe7 !important;
        color: #5aae95;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .action-icon:hover { 
        background: #5AAE95 !important; color: #ffffff !important; transform: translateY(-3px); 
    }

    .meeting-link-btn {
        font-size: 0.75rem;
        font-weight: 600;
        color: #5aae95;
        text-decoration: none;
        padding: 5px 12px;
        border: 1px solid #5aae95;
        border-radius: 50rem;
        transition: all 0.2s;
    }
    .meeting-link-btn:hover {
        background: #5aae95;
        color: white;
    }
</style>

<div class="container-fluid p-0 mt-3">
    {{-- Header Section --}}
    <div class="expert-card-header mx-0">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon-box">
                    <i class="bi bi-broadcast fs-4"></i>
                </div>
                <div>
                    <h5 class="text-white fw-bold mb-0">Webinar Management</h5>
                    <p class="text-white-50 mb-0 small">Schedule and manage your live sessions.</p>
                </div>
            </div>
            <a href="{{ route('expert.webinars.create') }}" class="btn btn-create-webinar rounded-pill px-4 fw-bold">
                <i class="bi bi-plus-lg me-1"></i> Create New Webinar
            </a>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="table-card mb-5">
        <div class="table-responsive">
            <table class="table mb-0 align-middle text-center">
                <thead>
                    <tr>
                        <th style="width: 70px;">ID</th>
                        <th class="text-start">Webinar Details</th>
                        <th>Date & Time</th>
                        <th>Meeting Link</th>
                        <th>Status</th>
                        <th style="width: 180px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($webinars as $key => $webinar)
                    <tr>
                        <td>
                            <span class="text-muted small fw-bold">#{{ $key+1 }}</span>
                        </td>
                        <td class="text-start ps-4">
                            <span class="fw-semibold text-dark d-block" style="font-size: 0.9rem;">{{ $webinar->title }}</span>
                            <span class="text-muted small">ID: {{ $webinar->id }}</span>
                        </td>
                        <td>
                            <div class="d-flex flex-column">
                                @if($webinar->date_time)
                                    <span class="fw-medium text-dark small">{{ \Carbon\Carbon::parse($webinar->date_time)->format('d M, Y') }}</span>
                                    <span class="text-muted" style="font-size: 0.72rem;">{{ \Carbon\Carbon::parse($webinar->date_time)->format('h:i A') }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($webinar->meeting_link)
                                <a href="{{ $webinar->meeting_link }}" target="_blank" class="meeting-link-btn">
                                    <i class="bi bi-link-45deg"></i> Join Link
                                </a>
                            @else
                                <span class="text-muted small">Not set</span>
                            @endif
                        </td>
                        <td>
                            <span class="status-badge {{ $webinar->status == 'published' ? 'status-published' : 'status-draft' }}">
                                {{ strtoupper($webinar->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('expert.webinars.edit', $webinar->id) }}" class="action-icon" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('expert.webinars.destroy', $webinar->id) }}" method="POST" class="d-inline">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this webinar?')" class="action-icon border-0" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-5 text-center text-muted">
                            <i class="bi bi-broadcast fs-2 d-block mb-2 opacity-50"></i>
                            No webinars found. Start by creating one!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection