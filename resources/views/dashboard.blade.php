@extends('layouts.dashboard')

@section('content')
    <style>
        /* ---------- GLOBAL DASHBOARD STYLES (matches previous design language) ---------- */
        :root {
            --glass-bg: rgba(12, 20, 35, 0.65);
            --glass-border: rgba(255, 255, 255, 0.12);
            --card-hover: rgba(255, 255, 255, 0.08);
            --primary-glow: #8B5CF6;
            --gradient-1: linear-gradient(135deg, #7C3AED, #3B82F6);
            --gradient-2: linear-gradient(135deg, #EC4899, #F97316);
            --gradient-3: linear-gradient(135deg, #06B6D4, #3B82F6);
            --text-light: #EFF3F8;
            --text-muted: #94A3B8;
        }

        /* overwrite any default container padding to allow full background */
        .container {
            max-width: 1400px;
            padding: 1rem 1.5rem;
            position: relative;
            z-index: 10;
        }

        /* animated blobs (same as login/signup) */
        .dashboard-blob {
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
        .dashboard-blob-2 {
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
        .dashboard-blob-3 {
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

        .grid-overlay {
            position: fixed;
            inset: 0;
            background-image: linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none;
            z-index: 1;
        }

        body {
            background: radial-gradient(circle at 15% 30%, #0b1120, #070b14);
            font-family: 'Inter', sans-serif;
        }

        /* override default card styles from Bootstrap if needed */
        .card {
            background: var(--glass-bg) !important;
            backdrop-filter: blur(14px) saturate(180%);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--glass-border) !important;
            border-radius: 1.75rem !important;
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-5px);
            background: rgba(18, 28, 45, 0.75) !important;
            border-color: rgba(139, 92, 246, 0.4) !important;
            box-shadow: 0 25px 35px -12px rgba(0, 0, 0, 0.5);
        }
        .card-header {
            background: transparent !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            font-weight: 700;
            font-size: 1.25rem;
            letter-spacing: -0.3px;
            color: #E2E8F0;
            padding: 1rem 1.25rem;
        }
        .card-body {
            padding: 1.25rem;
        }
        .btn-primary {
            background: var(--gradient-1);
            border: none;
            border-radius: 2rem;
            padding: 0.6rem 1.2rem;
            font-weight: 600;
            transition: all 0.2s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }
        .btn-primary:hover {
            transform: scale(1.02);
            background: linear-gradient(95deg, #8B5CF6, #2563EB);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.4);
        }
        /* metric cards customization */
        .metric-card {
            background: rgba(12, 20, 35, 0.7);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1.5rem;
            padding: 1.2rem;
            transition: all 0.25s;
        }
        .metric-card:hover {
            background: rgba(20, 30, 52, 0.8);
            border-color: #8B5CF6;
        }
        .metric-icon {
            font-size: 2.2rem;
            background: linear-gradient(135deg, #C084FC, #60A5FA);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .metric-value {
            font-size: 2rem;
            font-weight: 800;
            color: white;
            line-height: 1.2;
        }
        .metric-label {
            color: #94A3B8;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .welcome-header {
            margin-bottom: 2rem;
        }
        .welcome-header h1 {
            font-size: 2rem;
            font-weight: 700;
            background: linear-gradient(125deg, #FFFFFF, #A5F3FC);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        /* responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            .metric-value {
                font-size: 1.5rem;
            }
        }
    </style>

    <!-- Background blobs and grid -->
    <div class="dashboard-blob" style="top: -8%; left: -5%;"></div>
    <div class="dashboard-blob dashboard-blob-2"></div>
    <div class="dashboard-blob dashboard-blob-3"></div>
    <div class="grid-overlay"></div>

    <div class="container">
        <!-- Welcome Section -->
        <div class="welcome-header d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h1><i class="fas fa-chalkboard-user me-2"></i>Dashboard</h1>
                <p class="text-light-emphasis" style="color: #CBD5E1;">Welcome back, {{ Auth::user()->name ?? 'Administrator' }}! Here’s your overview.</p>
            </div>
            <div class="mt-2 mt-sm-0">
                <span class="badge bg-primary bg-opacity-25 p-2 px-3 rounded-pill">
                    <i class="fas fa-calendar-alt me-1"></i> {{ now()->format('F j, Y') }}
                </span>
            </div>
        </div>

        <!-- Stats Row (dynamic / dummy data – replace with real counts) -->
        <div class="row g-4 mb-5">
            <div class="col-md-3 col-6">
                <div class="metric-card text-center">
                    <div class="metric-icon mb-2"><i class="fas fa-users"></i></div>
                    <div class="metric-value">{{ $totalStudents ?? 1240 }}</div>
                    <div class="metric-label">Total Students</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="metric-card text-center">
                    <div class="metric-icon mb-2"><i class="fas fa-chalkboard-user"></i></div>
                    <div class="metric-value">{{ $totalTeachers ?? 68 }}</div>
                    <div class="metric-label">Teachers</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="metric-card text-center">
                    <div class="metric-icon mb-2"><i class="fas fa-book-open"></i></div>
                    <div class="metric-value">{{ $totalCourses ?? 32 }}</div>
                    <div class="metric-label">Active Courses</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="metric-card text-center">
                    <div class="metric-icon mb-2"><i class="fas fa-percent"></i></div>
                    <div class="metric-value">{{ $avgAttendance ?? 89 }}%</div>
                    <div class="metric-label">Attendance Rate</div>
                </div>
            </div>
        </div>

        <!-- Charts and Recent Activity -->
        <div class="row g-4">
            <!-- Overview Chart -->
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-chart-pie me-2"></i>School Overview</div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <div style="position: relative; height: 300px; width: 300px;">
                            <canvas id="overviewChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Recent Activity -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><i class="fas fa-history me-2"></i>Recent Activity</div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            @forelse ($recentActivities as $activity)
                                <li class="pb-3 mb-3 border-bottom border-light-subtle" style="display: flex; align-items: flex-start; gap: 0.75rem;">
                                    <i class="fas {{ $activity['icon'] }} {{ $activity['color'] }} mt-1" style="min-width: 20px;"></i>
                                    <div style="flex: 1;">
                                        <div class="text-light-emphasis">{{ $activity['message'] }}</div>
                                        <small class="text-muted">{{ $activity['timestamp']->diffForHumans() }}</small>
                                    </div>
                                </li>
                            @empty
                                <li class="text-muted"><i class="fas fa-inbox me-2"></i>No recent activity</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('overviewChart').getContext('2d');
            
            // Chart.js Global Configuration
            Chart.defaults.color = '#94A3B8';
            Chart.defaults.font.family = "'Inter', sans-serif";

            const overviewChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Students', 'Teachers', 'Courses'],
                    datasets: [{
                        label: 'Total Count',
                        data: [{{ $totalStudents }}, {{ $totalTeachers }}, {{ $totalCourses }}],
                        backgroundColor: [
                            'rgba(139, 92, 246, 0.7)',
                            'rgba(59, 130, 246, 0.7)',
                            'rgba(16, 185, 129, 0.7)'
                        ],
                        borderColor: [
                            'rgba(139, 92, 246, 1)',
                            'rgba(59, 130, 246, 1)',
                            'rgba(16, 185, 129, 1)'
                        ],
                        borderWidth: 2,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                font: {
                                    size: 14
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.8)',
                            titleFont: { size: 16 },
                            bodyFont: { size: 14 },
                            padding: 12,
                            cornerRadius: 8,
                            boxPadding: 4
                        }
                    }
                }
            });
        });
    </script>
@endpush