<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Expert Panel</title>

    {{-- Typography & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- Alpine.js for consistent responsive logic --}}
    @vite(['resources/js/app.js'])

    <style>
        /* Global Reset & Typography */
        * {
            font-style: normal !important;
            text-transform: none !important;
        }

        body {
            background: #f8fafc;
            font-family: 'Inter', sans-serif;
            color: #2d3748;
        }

        /* SIDEBAR - Signature Gradient */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #7bc9a7, #5aae95);
            padding: 30px 20px;
            color: #ffffff;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 4px 0 15px rgba(90, 174, 149, 0.1);
            transition: transform 0.3s ease;
        }

        .sidebar h5 {
            margin-bottom: 35px;
            font-weight: 800;
            font-size: 1.3rem;
            letter-spacing: -0.5px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-left: 10px;
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 14px 18px;
            border-radius: 14px;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar a i {
            font-size: 1.25rem;
            margin-right: 12px;
            transition: transform 0.3s ease;
        }

        .sidebar a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }

        .sidebar a.active {
            background: #ffffff !important;
            color: #5aae95 !important;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        }

        /* CONTENT AREA */
        .content {
            margin-left: 260px;
            padding: 24px 40px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* TOPBAR - Clean White */
        .topbar {
            background: #ffffff;
            padding: 16px 28px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(90, 174, 149, 0.06);
            margin-bottom: 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(226, 236, 232, 0.5);
        }

        /* Responsive Topbar for Mobile */
        .mobile-top-nav {
            display: none;
            background: #ffffff;
            padding: 15px 20px;
            border-bottom: 1px solid #edf2f7;
            position: sticky;
            top: 0;
            z-index: 1001;
        }

        /* User Identity */
        .user-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0;
        }

        /* LOGOUT BUTTON - Pill Style */
        .btn-logout {
            background-color: #fff1f2;
            color: #e11d48;
            border: 1px solid #ffe4e6;
            padding: 10px 24px;
            border-radius: 50rem;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background-color: #e11d48;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(225, 29, 72, 0.15);
        }

        /* Responsive Breakpoints */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .content {
                margin-left: 0;
                padding: 20px;
            }
            .mobile-top-nav {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .topbar {
                display: none;
            }
        }

        /* MESSAGE COUNT BADGE */
        .msg-count {
            position: absolute;
            top: 10px;
            right: 15px;
            background: #ef4444;
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
            height: 20px;
            display: flex;                /* ✅ center trick */
            align-items: center;          /* vertical center */
            justify-content: center;      /* horizontal center */
            padding: 0 6px;
            border-radius: 50px;
            min-width: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .active .msg-count {
            background: #ef4444;
            color: #ffffff;
        }

        .vr-custom {
            height: 45px; 
            opacity: 0.1; 
            width: 1.5px; 
            background-color: #64748b;
        }

        /* CUSTOM ALERT DESIGN */
        .custom-alert {
            border: none;
            border-radius: 16px;
            padding: 18px 24px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 10px 25px rgba(90, 174, 149, 0.08);
            border: 1px solid #a7f3d0;
        }

        .alert-success { 
            background: #ecfdf5;   /* softer green */
            color: #047857;        /* same as user side */
        }

        .alert-danger { 
            background: #fef2f2; 
            color: #b91c1c;        /* same as user side */
        }
        .animate-fade-in {
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body x-data="{ open: false }">

    {{-- Mobile Header: Only shows on mobile --}}
    <div class="mobile-top-nav">
        <h5 class="m-0 fw-bold text-success" style="font-size: 1.1rem;">Expert Panel</h5>
        <button @click="open = !open" class="btn btn-light border-0 text-success">
            <i class="bi" :class="open ? 'bi-x-lg' : 'bi-list'" style="font-size: 1.5rem;"></i>
        </button>
    </div>

    {{-- sidebar --}}
    <div class="sidebar" :class="open ? 'show' : ''">
        <h5><i class="bi bi-grid-1x2-fill"></i> Expert Panel</h5>

        <a href="{{ route('expert.dashboard') }}" class="{{ request()->routeIs('expert.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="{{ route('expert.sessions.index') }}" class="{{ request()->routeIs('expert.sessions.*') ? 'active' : '' }}">
            <i class="bi bi-camera-video"></i> Sessions
        </a>

        <a href="{{ route('expert.courses.index') }}" class="{{ request()->routeIs('expert.courses.*') ? 'active' : '' }}">
            <i class="bi bi-journal-bookmark"></i> Courses
        </a>

        <a href="{{ route('expert.webinars.index') }}" class="{{ request()->routeIs('expert.webinars.*') ? 'active' : '' }}">
            <i class="bi bi-broadcast"></i> Webinars
        </a>

        <a href="{{ route('expert.blogs.index') }}" class="{{ request()->routeIs('expert.blogs.*') ? 'active' : '' }}">
            <i class="bi bi-pen"></i> Blogs
        </a>

        @php
            $expertPendingMessage = \App\Models\Message::where('expert_id', auth()->id())
                ->where('sender_type', 'user')
                ->where('seen_by_expert', false)
                ->count();
        @endphp

        <a href="{{ route('expert.messages.index') }}" class="position-relative {{ request()->routeIs('expert.messages.*') ? 'active' : '' }}">
            <i class="bi bi-chat-left-dots"></i> 
            <span>Messages</span>
            @if($expertPendingMessage > 0)
                <span class="msg-count">
                    {{ $expertPendingMessage > 99 ? '99+' : $expertPendingMessage }}
                </span>
            @endif
        </a>

        <a href="{{ route('expert.profile.edit') }}" class="{{ request()->routeIs('expert.profile.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> Profile Settings
        </a>

        {{-- Mobile Logout --}}
        <div class="d-lg-none mt-4 pt-4 border-top border-white border-opacity-25">
             <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-100 text-start bg-transparent border-0 text-white fw-bold py-2 ps-3">
                    <i class="bi bi-power me-2"></i> Logout
                </button>
            </form>
        </div>
    </div>

    {{-- content area --}}
    <div class="content">

        <div class="topbar">
            <div>
                <span class="page-label" style="text-transform: uppercase !important;">Overview</span>
                <h6 class="mb-0">@yield('title')</h6>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="text-end me-3">
                    <p class="user-name">{{ Auth::user()->name }}</p>
                    <span class="badge bg-success-subtle text-success border border-success-subtle fw-bold" style="font-size: 0.65rem;">VERIFIED EXPERT</span>
                </div>

                <div class="vr-custom"></div>

                <form method="POST" action="{{ route('logout') }}" class="ms-3">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="bi bi-power"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        {{-- Notifications --}}
        @if(session('success'))
            <div class="alert alert-success custom-alert" id="status-alert">
                <i class="bi bi-check-circle-fill me-2" style="font-size:18px;"></i>
                <div class="fw-bold">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger custom-alert" id="status-alert">
                <i class="bi bi-exclamation-triangle-fill fs-5" style="font-size:18px;"></i>
                <div class="fw-bold">{{ session('error') }}</div>
            </div>
        @endif

        <div class="animate-fade-in">
            @yield('content')
        </div>

    </div>

    <script>
        setTimeout(function() {
            let alert = document.getElementById('status-alert');
            if (alert) {
                alert.style.transition = "all 0.5s ease";
                alert.style.opacity = "0";
                alert.style.transform = "translateY(-10px)";
                setTimeout(() => alert.remove(), 500);
            }
        }, 4000);
    </script>
</body>
</html>