<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'Student Registration System'))</title>

        <!-- SEO Meta -->
        <meta name="description" content="Student Course Registration System – manage students, courses and registrations.">

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

        <style>
            :root {
                --primary:       #6366f1;
                --primary-dark:  #4f46e5;
                --primary-light: #e0e7ff;
                --secondary:     #0ea5e9;
                --success:       #10b981;
                --danger:        #ef4444;
                --warning:       #f59e0b;
                --surface:       #ffffff;
                --surface-alt:   #f8fafc;
                --border:        #e2e8f0;
                --text-main:     #1e293b;
                --text-muted:    #64748b;
                --sidebar-bg:    #1e1b4b;
                --sidebar-hover: #312e81;
                --shadow-sm:     0 1px 3px rgba(0,0,0,.06), 0 1px 2px rgba(0,0,0,.04);
                --shadow-md:     0 4px 16px rgba(99,102,241,.10);
                --radius:        .75rem;
                --transition:    all .2s ease;
            }

            *, *::before, *::after { box-sizing: border-box; }

            body {
                font-family: 'Inter', sans-serif;
                background: var(--surface-alt);
                color: var(--text-main);
                min-height: 100vh;
            }

            /* ===== SIDEBAR ===== */
            #sidebar {
                position: fixed;
                top: 0; left: 0;
                width: 260px;
                height: 100vh;
                background: var(--sidebar-bg);
                z-index: 1000;
                display: flex;
                flex-direction: column;
                box-shadow: 4px 0 24px rgba(0,0,0,.18);
                transition: var(--transition);
            }

            .sidebar-brand {
                padding: 1.5rem 1.5rem 1rem;
                border-bottom: 1px solid rgba(255,255,255,.08);
            }
            .sidebar-brand h1 {
                font-size: 1.15rem;
                font-weight: 800;
                color: #fff;
                margin: 0;
                letter-spacing: -.3px;
            }
            .sidebar-brand p {
                font-size: .72rem;
                color: rgba(255,255,255,.5);
                margin: .2rem 0 0;
                text-transform: uppercase;
                letter-spacing: .8px;
            }

            .sidebar-nav { flex: 1; padding: 1rem 0; overflow-y: auto; }

            .nav-section-label {
                font-size: .65rem;
                font-weight: 700;
                letter-spacing: 1.2px;
                text-transform: uppercase;
                color: rgba(255,255,255,.35);
                padding: 1rem 1.5rem .4rem;
            }

            .sidebar-link {
                display: flex;
                align-items: center;
                gap: .75rem;
                padding: .65rem 1.5rem;
                color: rgba(255,255,255,.72);
                text-decoration: none;
                font-size: .88rem;
                font-weight: 500;
                border-left: 3px solid transparent;
                transition: var(--transition);
            }
            .sidebar-link i { font-size: 1rem; min-width: 20px; }
            .sidebar-link:hover,
            .sidebar-link.active {
                background: var(--sidebar-hover);
                color: #fff;
                border-left-color: var(--primary);
            }

            .sidebar-footer {
                padding: 1rem 1.5rem;
                border-top: 1px solid rgba(255,255,255,.08);
            }

            /* ===== MAIN CONTENT ===== */
            #main-content {
                margin-left: 260px;
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            /* ===== TOP BAR ===== */
            #topbar {
                background: var(--surface);
                border-bottom: 1px solid var(--border);
                padding: .85rem 2rem;
                display: flex;
                align-items: center;
                justify-content: space-between;
                position: sticky;
                top: 0;
                z-index: 900;
                box-shadow: var(--shadow-sm);
            }
            .topbar-title {
                font-size: 1.15rem;
                font-weight: 700;
                color: var(--text-main);
                margin: 0;
            }
            .topbar-user {
                display: flex;
                align-items: center;
                gap: .75rem;
            }
            .avatar {
                width: 36px; height: 36px;
                border-radius: 50%;
                background: var(--primary);
                color: #fff;
                font-weight: 700;
                font-size: .85rem;
                display: flex; align-items: center; justify-content: center;
            }

            /* ===== PAGE CONTENT ===== */
            .page-content { padding: 2rem; flex: 1; }

            /* ===== CARDS ===== */
            .card {
                border: 1px solid var(--border);
                border-radius: var(--radius);
                box-shadow: var(--shadow-sm);
                background: var(--surface);
            }
            .card-header {
                background: var(--surface);
                border-bottom: 1px solid var(--border);
                padding: 1rem 1.5rem;
                border-radius: var(--radius) var(--radius) 0 0 !important;
            }

            /* ===== STAT CARDS ===== */
            .stat-card {
                border-radius: var(--radius);
                padding: 1.5rem;
                color: #fff;
                position: relative;
                overflow: hidden;
                box-shadow: var(--shadow-md);
            }
            .stat-card::after {
                content: '';
                position: absolute;
                top: -20px; right: -20px;
                width: 90px; height: 90px;
                border-radius: 50%;
                background: rgba(255,255,255,.12);
            }
            .stat-card .stat-icon {
                font-size: 2rem;
                opacity: .85;
                margin-bottom: .5rem;
            }
            .stat-card .stat-value {
                font-size: 2.5rem;
                font-weight: 800;
                line-height: 1;
            }
            .stat-card .stat-label {
                font-size: .82rem;
                opacity: .85;
                margin-top: .25rem;
                font-weight: 500;
            }
            .stat-indigo  { background: linear-gradient(135deg, #6366f1, #4f46e5); }
            .stat-sky     { background: linear-gradient(135deg, #0ea5e9, #0284c7); }
            .stat-emerald { background: linear-gradient(135deg, #10b981, #059669); }
            .stat-amber   { background: linear-gradient(135deg, #f59e0b, #d97706); }

            /* ===== TABLES ===== */
            .table thead th {
                background: var(--surface-alt);
                font-size: .78rem;
                font-weight: 700;
                letter-spacing: .5px;
                text-transform: uppercase;
                color: var(--text-muted);
                border-bottom: 2px solid var(--border);
                padding: .85rem 1rem;
            }
            .table td { vertical-align: middle; padding: .85rem 1rem; font-size: .9rem; }
            .table tbody tr { transition: background .15s; }
            .table tbody tr:hover { background: #f8fafc; }

            /* ===== FORMS ===== */
            .form-control, .form-select {
                border: 1.5px solid var(--border);
                border-radius: .5rem;
                font-size: .9rem;
                padding: .55rem .9rem;
                transition: var(--transition);
            }
            .form-control:focus, .form-select:focus {
                border-color: var(--primary);
                box-shadow: 0 0 0 3px rgba(99,102,241,.12);
            }
            .form-label {
                font-size: .85rem;
                font-weight: 600;
                color: var(--text-muted);
                margin-bottom: .4rem;
            }

            /* ===== BUTTONS ===== */
            .btn {
                font-size: .875rem;
                font-weight: 600;
                border-radius: .5rem;
                padding: .5rem 1.1rem;
                transition: var(--transition);
            }
            .btn-primary   { background: var(--primary); border-color: var(--primary); }
            .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
            .btn-success   { background: var(--success); border-color: var(--success); }
            .btn-danger    { background: var(--danger);  border-color: var(--danger); }
            .btn-warning   { background: var(--warning); border-color: var(--warning); color: #fff; }
            .btn-warning:hover { color: #fff; }
            .btn-outline-secondary { border-color: var(--border); color: var(--text-muted); }
            .btn-sm { padding: .3rem .7rem; font-size: .8rem; }

            /* ===== ALERTS ===== */
            .alert { border-radius: .6rem; font-size: .9rem; border: none; }
            .alert-success { background: #d1fae5; color: #065f46; }
            .alert-danger  { background: #fee2e2; color: #991b1b; }

            /* ===== BADGES ===== */
            .badge { font-size: .75rem; font-weight: 600; }

            /* ===== PAGE HEADER ===== */
            .page-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 1.5rem;
            }
            .page-header h2 {
                font-size: 1.4rem;
                font-weight: 800;
                margin: 0;
                color: var(--text-main);
            }

            /* ===== SEARCH BAR ===== */
            .search-group { max-width: 380px; }

            /* ===== PAGINATION ===== */
            .pagination .page-link {
                color: var(--primary);
                border-color: var(--border);
                border-radius: .4rem;
                font-size: .85rem;
            }
            .pagination .page-item.active .page-link {
                background: var(--primary);
                border-color: var(--primary);
            }

            /* ===== RESPONSIVE ===== */
            @media (max-width: 768px) {
                #sidebar { width: 0; overflow: hidden; }
                #sidebar.open { width: 260px; }
                #main-content { margin-left: 0; }
            }

            /* ===== MICRO ANIMATIONS ===== */
            .fade-in { animation: fadeIn .4s ease; }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(12px); }
                to   { opacity: 1; transform: translateY(0); }
            }
        </style>

        @stack('styles')
    </head>
    <body>

        <!-- ===== SIDEBAR ===== -->
        <nav id="sidebar">
            <div class="sidebar-brand">
                <h1><i class="bi bi-mortarboard-fill me-2" style="color:#818cf8"></i>EduReg</h1>
                <p>Student Registration System</p>
            </div>

            <div class="sidebar-nav">
                <div class="nav-section-label">Overview</div>
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>

                    <div class="nav-section-label">Management</div>
                    <a href="{{ route('students.index') }}"
                       class="sidebar-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                        <i class="bi bi-people-fill"></i> Students
                    </a>
                    <a href="{{ route('courses.index') }}"
                       class="sidebar-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-bookmark-fill"></i> Courses
                    </a>
                    <a href="{{ route('registrations.index') }}"
                       class="sidebar-link {{ request()->routeIs('registrations.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check-fill"></i> Registrations
                    </a>
                @else
                    <a href="{{ route('student.dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>

                    <div class="nav-section-label">Course Portal</div>
                    <a href="{{ route('student.courses') }}"
                       class="sidebar-link {{ request()->routeIs('student.courses') ? 'active' : '' }}">
                        <i class="bi bi-journal-plus"></i> Available Courses
                    </a>
                    <a href="{{ route('student.my-courses') }}"
                       class="sidebar-link {{ request()->routeIs('student.my-courses') ? 'active' : '' }}">
                        <i class="bi bi-journal-bookmark-fill"></i> My Courses
                    </a>
                    <a href="{{ route('student.summary') }}"
                       class="sidebar-link {{ request()->routeIs('student.summary') ? 'active' : '' }}">
                        <i class="bi bi-clipboard-check-fill"></i> Registration Summary
                    </a>
                @endif

                <div class="nav-section-label">Account</div>
                <a href="{{ route('profile.edit') }}"
                   class="sidebar-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i> Profile
                </a>
            </div>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm w-100 text-white border-0"
                            style="background:rgba(255,255,255,.1)">
                        <i class="bi bi-box-arrow-right me-1"></i> Log Out
                    </button>
                </form>
            </div>
        </nav>

        <!-- ===== MAIN CONTENT ===== -->
        <div id="main-content">
            <!-- Top Bar -->
            <div id="topbar">
                <h2 class="topbar-title">@yield('page-title', 'Dashboard')</h2>
                <div class="topbar-user">
                    <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <div>
                        <div style="font-size:.85rem;font-weight:600;">{{ Auth::user()->name }}</div>
                        <div style="font-size:.72rem;color:var(--text-muted);">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </div>

            <!-- Page Content -->
            <div class="page-content fade-in">
                @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center gap-2 mb-3" role="alert">
                        <i class="bi bi-check-circle-fill"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </div>

        <!-- Bootstrap 5 JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        @stack('scripts')
    </body>
</html>
