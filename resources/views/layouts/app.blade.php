<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'DSIS') — FUTA Student Wellbeing</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --dsis-primary: #14532d;
            --dsis-primary-light: #166534;
            --dsis-accent: #ca8a04;
            --dsis-bg: #f7f7f5;
            --dsis-sidebar-text: #d9e8df;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--dsis-bg);
        }
        .dsis-shell {
            display: flex;
            min-height: 100vh;
        }
        .dsis-sidebar {
            width: 240px;
            flex-shrink: 0;
            background: var(--dsis-primary);
            color: var(--dsis-sidebar-text);
            display: flex;
            flex-direction: column;
            padding: 24px 16px;
        }
        .dsis-sidebar .brand {
            font-weight: 700;
            font-size: 1.1rem;
            color: #fff;
            margin-bottom: 4px;
        }
        .dsis-sidebar .brand-sub {
            font-size: 0.75rem;
            color: var(--dsis-accent);
            margin-bottom: 28px;
            display: block;
        }
        .dsis-sidebar a.nav-link {
            color: var(--dsis-sidebar-text);
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 0.92rem;
            margin-bottom: 2px;
            transition: background 0.15s;
        }
        .dsis-sidebar a.nav-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }
        .dsis-sidebar a.nav-link.active {
            background: rgba(255,255,255,0.14);
            color: #fff;
            font-weight: 600;
        }
        .dsis-sidebar .role-badge {
            background: var(--dsis-accent);
            color: #1a1a1a;
            font-size: 0.7rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .dsis-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            border-bottom: 1px solid #e5e5e0;
            padding: 12px 28px;
        }
        .dsis-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0; /* allows content to shrink instead of overflowing on small screens */
        }
        .dsis-content {
            padding: 28px;
            flex: 1;
        }
        .btn-primary {
            background: var(--dsis-primary);
            border-color: var(--dsis-primary);
        }
        .btn-primary:hover {
            background: var(--dsis-primary-light);
            border-color: var(--dsis-primary-light);
        }
        .btn-outline-primary {
            color: var(--dsis-primary);
            border-color: var(--dsis-primary);
        }
        .btn-outline-primary:hover {
            background: var(--dsis-primary);
            border-color: var(--dsis-primary);
        }
        .card {
            border: 1px solid #e5e5e0;
            border-radius: 10px;
        }
        a .card:hover {
            border-color: var(--dsis-primary);
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: all 0.15s;
        }
        .badge.bg-success { background-color: #166534 !important; }
        .badge.bg-danger  { background-color: #b91c1c !important; }
        .badge.bg-warning { background-color: #ca8a04 !important; color: #fff; }

        /* --- Mobile menu button, hidden on desktop --- */
        .dsis-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.4rem;
            line-height: 1;
            padding: 4px 8px;
            color: var(--dsis-primary);
        }

        /* --- Responsive breakpoint --- */
        @media (max-width: 768px) {
            .dsis-shell {
                flex-direction: column;
            }
            .dsis-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                z-index: 1050;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                width: 240px;
                box-shadow: 4px 0 16px rgba(0,0,0,0.2);
            }
            .dsis-sidebar.open {
                transform: translateX(0);
            }
            .dsis-menu-btn {
                display: inline-block;
            }
            .dsis-topbar {
                padding: 12px 16px;
            }
            .dsis-content {
                padding: 16px;
            }
            .dsis-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.4);
                z-index: 1040;
            }
            .dsis-overlay.open {
                display: block;
            }
            /* tables don't shrink gracefully — let them scroll instead of squashing */
            .table-responsive-wrap {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>

@auth
<div class="dsis-shell">
    <div class="dsis-overlay" id="dsisOverlay" onclick="dsisToggleSidebar(false)"></div>

    <aside class="dsis-sidebar" id="dsisSidebar">
        <span class="brand">FUTA DSIS</span>
        <span class="brand-sub">Student Wellbeing Monitor</span>

        @php $role = auth()->user()->role; $current = Route::currentRouteName(); @endphp

        @if ($role === 'student')
            <a href="{{ route('student.dashboard') }}" class="nav-link {{ $current === 'student.dashboard' ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('student.survey.show') }}" class="nav-link {{ $current === 'student.survey.show' ? 'active' : '' }}">Wellbeing Survey</a>
        @endif

        @if ($role === 'counsellor' || $role === 'admin')
            <a href="{{ route('counsellor.dashboard') }}" class="nav-link {{ $current === 'counsellor.dashboard' ? 'active' : '' }}">Counsellor Home</a>
            <a href="{{ route('counsellor.risk.index') }}" class="nav-link {{ $current === 'counsellor.risk.index' ? 'active' : '' }}">Risk Overview</a>
            <a href="{{ route('counsellor.cases.index') }}" class="nav-link {{ $current === 'counsellor.cases.index' ? 'active' : '' }}">Cases</a>
            <a href="{{ route('counsellor.alerts.index') }}" class="nav-link {{ $current === 'counsellor.alerts.index' ? 'active' : '' }}">Alert Log</a>
        @endif

        @if ($role === 'admin')
            <div class="mt-3 mb-1 px-2" style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.05em; opacity:0.6;">Administration</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ $current === 'admin.dashboard' ? 'active' : '' }}">Admin Home</a>
            <a href="{{ route('admin.reports.index') }}" class="nav-link {{ $current === 'admin.reports.index' ? 'active' : '' }}">Wellbeing Report</a>
            <a href="{{ route('admin.users.index') }}" class="nav-link {{ $current === 'admin.users.index' ? 'active' : '' }}">Users</a>
            <a href="{{ route('admin.students.index') }}" class="nav-link {{ $current === 'admin.students.index' ? 'active' : '' }}">Manage Students</a>
            <a href="{{ route('admin.assignments.index') }}" class="nav-link {{ $current === 'admin.assignments.index' ? 'active' : '' }}">Assign Counsellors</a>
            <a href="{{ route('admin.academic.index') }}" class="nav-link {{ $current === 'admin.academic.index' ? 'active' : '' }}">Academic Records</a>
            <a href="{{ route('admin.lms.index') }}" class="nav-link {{ $current === 'admin.lms.index' ? 'active' : '' }}">LMS Engagement</a>
            <a href="{{ route('admin.financial.index') }}" class="nav-link {{ $current === 'admin.financial.index' ? 'active' : '' }}">Financial Records</a>
        @endif

        <div class="mt-auto pt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light w-100" type="submit">Log out</button>
            </form>
        </div>
    </aside>

    <div class="dsis-main">
        <div class="dsis-topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="dsis-menu-btn" onclick="dsisToggleSidebar(true)" aria-label="Open menu">&#9776;</button>
                <div>@yield('title', 'Dashboard')</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="role-badge">{{ $role }}</span>
                <span class="text-muted small d-none d-sm-inline">{{ auth()->user()->name }}</span>
            </div>
        </div>

        <div class="dsis-content">
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if (session('temp_password'))
                <div class="alert alert-warning">{{ session('temp_password') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script>
    function dsisToggleSidebar(open) {
        document.getElementById('dsisSidebar').classList.toggle('open', open);
        document.getElementById('dsisOverlay').classList.toggle('open', open);
    }
    // close the sidebar automatically if the screen is resized back to desktop width
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) dsisToggleSidebar(false);
    });
</script>
@else
    @yield('content')
@endauth

</body>
</html>