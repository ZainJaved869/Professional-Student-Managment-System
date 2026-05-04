<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EduSync') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.svg') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap 5 CSS (CRITICAL - fixes column layout) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --sidebar-bg: rgba(12, 20, 35, 0.75);
            --main-bg: radial-gradient(circle at 15% 30%, #0b1120, #070b14);
            --glass-border: rgba(255, 255, 255, 0.1);
            --text-primary: #E2E8F0;
            --text-secondary: #94A3B8;
            --accent-color: #8B5CF6;
            --accent-glow: rgba(139, 92, 246, 0.3);
        }

        body {
            background: var(--main-bg);
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        #sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            backdrop-filter: blur(18px);
            border-right: 1px solid var(--glass-border);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 1.5rem;
            text-align: center;
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-header a {
            color: var(--text-primary);
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .sidebar-header img {
            height: 45px;
            width: 45px;
            object-fit: contain;
            filter: drop-shadow(0 0 8px rgba(139, 92, 246, 0.5));
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        
        .sidebar-header a:hover img {
            filter: drop-shadow(0 0 20px rgba(139, 92, 246, 0.8)) drop-shadow(0 0 40px rgba(59, 130, 246, 0.4));
            transform: scale(1.1) rotate(5deg);
        }

        .sidebar-nav {
            flex-grow: 1;
            list-style: none;
            padding: 1rem 0;
        }

        .sidebar-nav-item a {
            display: flex;
            align-items: center;
            padding: 0.9rem 1.5rem;
            color: var(--text-secondary);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-nav-item a:hover {
            background: rgba(139, 92, 246, 0.1);
            color: var(--text-primary);
            border-left-color: var(--accent-color);
        }

        .sidebar-nav-item a.active {
            background: rgba(139, 92, 246, 0.15);
            color: white;
            font-weight: 600;
            border-left-color: var(--accent-color);
            box-shadow: inset 0 0 15px var(--accent-glow);
        }

        .sidebar-nav-item a i {
            width: 20px;
            margin-right: 1rem;
            text-align: center;
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid var(--glass-border);
        }

        /* Override Bootstrap's default button background to be transparent on our sidebar */
        .sidebar-footer .btn-outline-danger {
            --bs-btn-color: #f8d7da;
            --bs-btn-border-color: #dc3545;
            --bs-btn-hover-bg: #dc3545;
            --bs-btn-hover-border-color: #dc3545;
            --bs-btn-active-bg: #dc3545;
            background: transparent;
        }
        
        #main-content {
            flex-grow: 1;
            margin-left: 260px;
            transition: margin-left 0.3s ease;
            padding: 2rem;
            position: relative;
            width: calc(100% - 260px);
        }
        
        .grid-overlay {
            position: fixed;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none;
            z-index: 1;
        }

        #sidebar-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: var(--sidebar-bg);
            border: 1px solid var(--glass-border);
            color: var(--text-primary);
            border-radius: 50%;
            width: 40px;
            height: 40px;
        }

        @media (max-width: 992px) {
            #sidebar {
                transform: translateX(-100%);
            }
            #sidebar.active {
                transform: translateX(0);
            }
            #main-content {
                margin-left: 0;
                width: 100%;
            }
            #sidebar-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="grid-overlay"></div>

    <aside id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('logo.svg') }}" alt="EduSync Logo" class="logo-img">
                <span>EduSync</span>
            </a>
        </div>

        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-user"></i> Dashboard
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Students
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('attendances.index') }}" class="{{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check"></i> Attendance
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('grades.index') }}" class="{{ request()->routeIs('grades.*') ? 'active' : '' }}">
                    <i class="fas fa-star-of-life"></i> Grades
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('fees.index') }}" class="{{ request()->routeIs('fees.*') ? 'active' : '' }}">
                    <i class="fas fa-coins"></i> Fees
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap"></i> Courses
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i> Teachers
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}">
                    <i class="fas fa-book"></i> Library
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('timetables.index') }}" class="{{ request()->routeIs('timetables.*') ? 'active' : '' }}">
                    <i class="fas fa-clock"></i> Timetable
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('exams.index') }}" class="{{ request()->routeIs('exams.*') ? 'active' : '' }}">
                    <i class="fas fa-pen-to-square"></i> Exams
                </a>
            </li>
            <li class="sidebar-nav-item">
                <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Reports
                </a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <button id="sidebar-toggle"><i class="fas fa-bars"></i></button>

    <main id="main-content">
        @yield('content')
    </main>

    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('sidebar-toggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
    </script>
    @stack('scripts')
</body>
</html>