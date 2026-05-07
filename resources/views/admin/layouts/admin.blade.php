<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | @yield('title')</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --forest-deep: #064e3b;
            --forest-mid: #047857;
            --forest-light: #059669;
            --forest-bg: #ecfdf5;
        }

        body {
            background-color: var(--forest-bg);
            font-family: 'Inter', 'Segoe UI', sans-serif;
            color: #1f2937;
            overflow-x: hidden; /* Added to prevent side-scrolling on mobile */
        }

        /* --- Sidebar Redesign --- */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(180deg, var(--forest-deep), var(--forest-mid));
            padding: 24px 16px;
            color: white;
            z-index: 1100; /* Increased to stay above overlay */
            transition: all 0.3s ease;
            box-shadow: 4px 0 20px rgba(6, 78, 59, 0.1);
        }

        /* --- RESPONSIVE SIDEBAR ADDITION --- */
        @media (max-width: 991.98px) {
            .sidebar {
                left: -250px; /* Hide by default on mobile */
            }
            .sidebar.active {
                left: 0; /* Show when active */
            }
            .content {
                margin-left: 0 !important; /* Full width on mobile */
                padding: 15px !important;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 1050;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }

        .sidebar h5 {
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: -0.5px;
            padding: 0 12px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .sidebar a i {
            font-size: 1.2rem;
            margin-right: 12px;
            opacity: 0.9;
        }

        .sidebar a:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }

        .sidebar a.active {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(4px);
        }

        .content {
            margin-left: 260px;
            padding: 24px 32px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .topbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            padding: 14px 24px;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h6 {
            font-weight: 600;
            color: var(--forest-deep);
            margin: 0;
        }

        .btn-logout {
            background-color: var(--forest-light);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .btn-logout:hover {
            background-color: var(--forest-deep);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }

        /* --- Custom Alert Design --- */
        .custom-alert {
            border: none;
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            animation: slideIn 0.4s ease-out;
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    {{-- Mobile Overlay --}}
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    {{-- Sidebar --}}
    <div class="sidebar" id="mainSidebar">
        <h5>
            <i class="bi bi-shield-lock-fill"></i>
            Admin Panel
        </h5>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <a href="{{ route('admin.users') }}" 
        class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Users
        </a>

        <a href="{{ route('admin.feedback') }}" 
        class="{{ request()->routeIs('admin.feedback') ? 'active' : '' }}">
            <i class="bi bi-chat-left-text-fill"></i> Feedback
        </a>

        <hr style="opacity: 0.1; margin: 20px 0;">

        <a href="{{ route('meditation-contents.index') }}" class="{{ request()->routeIs('meditation-contents.*') ? 'active' : '' }}">
            <i class="bi bi-play-circle-fill"></i> Meditation Contents
        </a>

        <a href="{{ route('meditation-types.index') }}" class="{{ request()->routeIs('meditation-types.*') ? 'active' : '' }}">
            <i class="bi bi-tags-fill"></i> Meditation Types
        </a>

        <a href="{{ route('admin.experts.index') }}" class="{{ request()->routeIs('admin.experts.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge-fill"></i> Experts
        </a>
    </div>

    {{-- Content Area --}}
    <div class="content">

        {{-- Topbar --}}
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                {{-- Toggle Button for Mobile --}}
                <button class="btn d-lg-none p-0 border-0" id="sidebarToggle" style="color: var(--forest-deep);">
                    <i class="bi bi-list fs-2"></i>
                </button>
                <div>
                    <span class="text-muted small d-none d-md-block">Current Page</span>
                    <h6 class="mb-0">@yield('title')</h6>
                </div>
            </div>

            <div class="d-flex align-items-center gap-4">
                <div class="text-end d-none d-sm-block">
                    <p class="mb-0 small fw-bold">{{ Auth::user()->name }}</p>
                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.7rem;">Administrator</span>
                </div>

                <div class="vr mx-3 d-none d-sm-block" style="height: 40px; opacity: 0.2; background-color: #000;"></div>

                {{-- Logout --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn-logout">
                        <i class="bi bi-box-arrow-right me-md-2"></i> <span class="d-none d-md-inline">Logout</span>
                    </button>
                </form>
            </div>
        </div>

        {{-- Success/Error Messages Block --}}
        @if(session('success'))
            <div class="alert alert-success custom-alert" id="status-alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div class="fw-medium">{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger custom-alert" id="status-alert">
                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                <div class="fw-medium">{{ session('error') }}</div>
            </div>
        @endif

        {{-- Page Content --}}
        <div class="animate-fade-in">
            @yield('content')
        </div>

    </div>

    {{-- Scripts --}}
    <script>
        // Responsive Sidebar Toggle
        const sidebar = document.getElementById('mainSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleBtn = document.getElementById('sidebarToggle');

        if(toggleBtn) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.add('active');
                overlay.classList.add('show');
            });
        }

        if(overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                overlay.classList.remove('show');
            });
        }

        // Auto-hide alert script
        setTimeout(function() {
            let alert = document.getElementById('status-alert');
            if (alert) {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = "0";
                setTimeout(() => alert.remove(), 500);
            }
        }, 3000);
    </script>

</body>
</html>