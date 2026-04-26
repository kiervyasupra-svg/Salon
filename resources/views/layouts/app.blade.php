<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Salon System') }} - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --pink-primary: #d63384;
            --pink-light: #f8d7e8;
            --pink-dark: #a0195e;
            --sidebar-width: 250px;
        }
        body { background: #fdf2f8; font-family: 'Segoe UI', sans-serif; }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, #a0195e 0%, #d63384 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            box-shadow: 3px 0 15px rgba(166,25,94,0.2);
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.15);
        }
        .sidebar-brand h5 {
            color: #fff;
            font-weight: 700;
            margin: 0;
            font-size: 1.1rem;
        }
        .sidebar-brand small { color: rgba(255,255,255,0.7); font-size: 0.75rem; }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 0.75rem 1.25rem;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15);
            color: #fff;
            padding-left: 1.5rem;
        }
        .sidebar .nav-link i { font-size: 1rem; width: 20px; }

        /* Main content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }
        .topbar {
            background: #fff;
            padding: 0.85rem 1.5rem;
            border-bottom: 1px solid #f0d0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(166,25,94,0.05);
        }
        .topbar h6 { margin: 0; color: #a0195e; font-weight: 600; }

        /* Cards */
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 15px rgba(0,0,0,0.06); }
        .card-header { border-radius: 12px 12px 0 0 !important; }
        .stat-card { border-left: 4px solid var(--pink-primary); }

        /* Buttons */
        .btn-pink {
            background: var(--pink-primary);
            color: #fff;
            border: none;
        }
        .btn-pink:hover { background: var(--pink-dark); color: #fff; }

        /* Tables */
        .table th { color: #a0195e; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; }

        /* Badges */
        .badge-paid { background: #d1fae5; color: #065f46; }
        .badge-unpaid { background: #fee2e2; color: #991b1b; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-confirmed { background: #dbeafe; color: #1e40af; }
        .badge-completed { background: #d1fae5; color: #065f46; }
        .badge-cancelled { background: #f3f4f6; color: #374151; }

        .page-content { padding: 1.5rem; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <h5><i class="bi bi-scissors me-2"></i>NailSalon Pro</h5>
        <small>Management System</small>
    </div>
    <nav class="mt-2">
        <a href="{{ route('dashboard') }}"
           class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('services.index') }}"
           class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Services
        </a>
        <a href="{{ route('appointments.index') }}"
           class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Appointments
        </a>
        <a href="{{ route('payments.index') }}"
           class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}">
            <i class="bi bi-credit-card"></i> Payments
        </a>
    </nav>
    <div style="position:absolute;bottom:0;width:100%;padding:1rem;border-top:1px solid rgba(255,255,255,0.15);">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-link nav-link text-white p-0 w-100 text-start">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <h6>@yield('title', 'Dashboard')</h6>
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle text-pink" style="color:var(--pink-primary);font-size:1.3rem;"></i>
            <span class="text-muted small">{{ Auth::user()->name }}</span>
        </div>
    </div>

    <div class="page-content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>