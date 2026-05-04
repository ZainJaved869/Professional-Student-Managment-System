<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Management System') | EduSync</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo.svg') }}">

    <!-- Bootstrap 5 + Icons + Google Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">

    @stack('styles')

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at 15% 30%, #0b1120, #070b14);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #EFF3F8;
            position: relative;
            overflow-x: hidden;
        }

        /* ---------- Animated Background Blobs (matching previous design) ---------- */
        .bg-blob {
            position: fixed;
            width: 55vw;
            height: 55vw;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.05));
            border-radius: 62% 38% 72% 28% / 44% 52% 48% 56%;
            filter: blur(90px);
            z-index: 0;
            animation: floatBlob 25s infinite alternate ease-in-out;
            pointer-events: none;
        }
        .bg-blob-2 {
            width: 45vw;
            height: 45vw;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.15), rgba(2, 132, 199, 0.03));
            bottom: 0;
            right: -10%;
            top: auto;
            left: auto;
            animation: floatBlob2 30s infinite alternate;
            border-radius: 74% 26% 67% 33% / 38% 61% 39% 62%;
        }
        .bg-blob-3 {
            width: 40vw;
            height: 40vw;
            background: rgba(168, 85, 247, 0.08);
            top: 60%;
            left: -12%;
            filter: blur(100px);
            animation: floatBlob3 20s infinite alternate;
            border-radius: 55% 45% 68% 32% / 47% 58% 42% 53%;
        }
        @keyframes floatBlob {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            100% { transform: translate(5%, 4%) rotate(8deg) scale(1.15); }
        }
        @keyframes floatBlob2 {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            100% { transform: translate(-6%, -5%) rotate(-10deg) scale(1.2); }
        }
        @keyframes floatBlob3 {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(4%, -8%) rotate(12deg) scale(1.1); }
        }

        /* Grid texture overlay */
        .grid-overlay {
            position: fixed;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none;
            z-index: 1;
        }

        /* ---------- Navbar (Glassmorphism) ---------- */
        .navbar {
            background: rgba(12, 20, 35, 0.75);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            padding: 0.75rem 1.5rem;
            z-index: 100;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(125deg, #FFFFFF, #A5F3FC);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .navbar-brand img {
            height: 45px;
            width: 45px;
            object-fit: contain;
            filter: drop-shadow(0 0 8px rgba(139, 92, 246, 0.5));
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .navbar-brand:hover img {
            filter: drop-shadow(0 0 20px rgba(139, 92, 246, 0.8)) drop-shadow(0 0 40px rgba(59, 130, 246, 0.4));
            transform: scale(1.1) rotate(-5deg);
        }
        .nav-link {
            color: #CBD5E1 !important;
            font-weight: 500;
            transition: 0.2s;
            margin: 0 0.2rem;
            border-radius: 2rem;
            padding: 0.5rem 1rem !important;
        }
        .nav-link:hover, .nav-link.active {
            background: rgba(139, 92, 246, 0.2);
            color: white !important;
        }
        .dropdown-menu {
            background: rgba(20, 30, 52, 0.95);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1rem;
            margin-top: 0.5rem;
        }
        .dropdown-item {
            color: #E2E8F0;
            font-weight: 500;
            padding: 0.6rem 1.2rem;
            transition: 0.15s;
        }
        .dropdown-item:hover {
            background: rgba(139, 92, 246, 0.3);
            color: white;
        }
        .dropdown-item i {
            width: 1.5rem;
            color: #A78BFA;
        }
        .navbar-toggler {
            border-color: rgba(255,255,255,0.3);
            background-color: rgba(255,255,255,0.05);
        }
        .navbar-toggler-icon {
            filter: invert(1);
        }

        /* ---------- Main Content Area ---------- */
        .main-content {
            flex: 1;
            position: relative;
            z-index: 10;
            padding: 1.5rem 1rem;
        }
        .container-custom {
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        /* ---------- Footer ---------- */
        .footer {
            background: rgba(12, 20, 35, 0.6);
            backdrop-filter: blur(12px);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            text-align: center;
            padding: 1.2rem 0;
            font-size: 0.85rem;
            color: #94A3B8;
            z-index: 10;
            position: relative;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .navbar {
                padding: 0.5rem 1rem;
            }
            .navbar-brand {
                font-size: 1.2rem;
            }
            .main-content {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Animated Background Blobs & Grid -->
    <div class="bg-blob" style="top: -8%; left: -5%;"></div>
    <div class="bg-blob bg-blob-2"></div>
    <div class="bg-blob bg-blob-3"></div>
    <div class="grid-overlay"></div>

    <!-- Navbar (Organized with Dropdowns for Professional Look) -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('logo.svg') }}" alt="EduSync Logo" class="logo-img">
                <span>EduSync</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <!-- Dashboard Link -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    </li>

                    <!-- Students Dropdown (direct link to index) -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}">
                            <i class="fas fa-users me-1"></i> Students
                        </a>
                    </li>

                    <!-- Academics Dropdown (Attendance, Grades, Exams, Timetable) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="academicsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-book-open me-1"></i> Academics
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="academicsDropdown">
                            <li><a class="dropdown-item" href="{{ route('attendances.index') }}"><i class="fas fa-calendar-check"></i> Attendance</a></li>
                            <li><a class="dropdown-item" href="{{ route('grades.index') }}"><i class="fas fa-star-of-life"></i> Grades</a></li>
                            <li><a class="dropdown-item" href="{{ route('exams.index') }}"><i class="fas fa-pen-to-square"></i> Exams</a></li>
                            <li><a class="dropdown-item" href="{{ route('timetables.index') }}"><i class="fas fa-clock"></i> Timetable</a></li>
                        </ul>
                    </li>

                    <!-- Finance Dropdown (Fees) -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('fees.*') ? 'active' : '' }}" href="{{ route('fees.index') }}">
                            <i class="fas fa-coins me-1"></i> Finance
                        </a>
                    </li>

                    <!-- Resources Dropdown (Courses, Teachers, Library) -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="resourcesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-layer-group me-1"></i> Resources
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="resourcesDropdown">
                            <li><a class="dropdown-item" href="{{ route('courses.index') }}"><i class="fas fa-graduation-cap"></i> Courses</a></li>
                            <li><a class="dropdown-item" href="{{ route('teachers.index') }}"><i class="fas fa-chalkboard-user"></i> Teachers</a></li>
                            <li><a class="dropdown-item" href="{{ route('books.index') }}"><i class="fas fa-book"></i> Library</a></li>
                        </ul>
                    </li>

                    <!-- Reports -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                            <i class="fas fa-chart-line me-1"></i> Reports
                        </a>
                    </li>

                    <!-- Optional User Profile Dropdown (if authentication is used) -->
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name ?? 'Account' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-id-card"></i> Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}"><i class="fas fa-sign-in-alt me-1"></i> Login</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="main-content">
        <div class="container-custom">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <span>© {{ date('Y') }} Student Management System | Powered by EduSync</span>
        </div>
    </footer>

    <!-- Scripts: Bootstrap 5 Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>