
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | CampusHub</title>

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .home-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 10px 13px;
            border: 1px solid #e5ece7;
            border-radius: 10px;
            background: #ffffff;
            color: #684f48;
            font-size: 10px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: 0.2s ease;
        }

        .home-button span {
            font-size: 16px;
            line-height: 1;
        }

        .home-button:hover {
            background: #eaf1ec;
            border-color: #d5e3d9;
            transform: translateY(-1px);
        }

        @media (max-width: 760px) {
            .home-button {
                padding: 9px 10px;
                font-size: 9px;
            }
        }
    </style>
</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('admin.dashboard') }}" class="brand">
            <span class="brand-icon">C</span>
            <span>
                <strong>CampusHub</strong>
                <small>Administration Portal</small>
            </span>
        </a>

        <div class="admin-profile">
            <div class="avatar">AD</div>
            <div class="profile-info">
                <strong>{{ auth()->user()->name ?? 'System Administrator' }}</strong>
                <small>Super Admin</small>
            </div>
            <span class="online-dot"></span>
        </div>

        <nav class="sidebar-nav">

            <p class="nav-heading">OVERVIEW</p>

            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request('section', 'dashboard') === 'dashboard' ? 'active' : '' }}">
                <span>▦</span> Dashboard
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'analytics']) }}" class="nav-link">
                <span>◷</span> Analytics & Reports
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'announcements']) }}" class="nav-link">
                <span>♧</span> Announcements
            </a>

            <p class="nav-heading">USER MANAGEMENT</p>

            <a href="{{ route('admin.dashboard', ['section' => 'students']) }}" class="nav-link">
                <span>♙</span> All Students
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'staff']) }}" class="nav-link">
                <span>♟</span> Staff Management
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'heads']) }}" class="nav-link">
                <span>♧</span> Department Heads
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'accounts']) }}" class="nav-link">
                <span>▣</span> User Accounts
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'roles']) }}" class="nav-link">
                <span>◇</span> Roles & Permissions
            </a>

            <p class="nav-heading">CAMPUS MANAGEMENT</p>

            <a href="{{ route('admin.dashboard', ['section' => 'departments']) }}" class="nav-link">
                <span>▤</span> Departments
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'programs']) }}" class="nav-link">
                <span>▦</span> Academic Programs
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'rte']) }}" class="nav-link">
                <span>◷</span> Timetable & Exams
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'attendance']) }}" class="nav-link">
                <span>✓</span> Attendance
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'resources']) }}" class="nav-link">
                <span>▣</span> Equipment & Resources
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'canteen']) }}" class="nav-link">
                <span>♧</span> Canteen Management
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'pat']) }}" class="nav-link">
                <span>♡</span> Academic Support (PAT)
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'ssd']) }}" class="nav-link">
                <span>♢</span> Student Support (SSD)
            </a>

            <p class="nav-heading">SYSTEM</p>

            <a href="{{ route('admin.dashboard', ['section' => 'notifications']) }}" class="nav-link">
                <span>♧</span> Notifications
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'settings']) }}" class="nav-link">
                <span>⚙</span> System Settings
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'activity']) }}" class="nav-link">
                <span>◉</span> Activity Logs
            </a>

            <a href="{{ route('admin.dashboard', ['section' => 'help']) }}" class="nav-link">
                <span>?</span> Help & Support
            </a>

        </nav>

        <div class="sidebar-bottom">
            <div class="campus-mini">
                <span>✦</span>
                <div>
                    <strong>CampusHub</strong>
                    <small>College Management System</small>
                </div>
            </div>

            <a href="{{ route('home') }}" class="logout-link">
                <span>↗</span> Back to Website
            </a>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <div>
                <span class="breadcrumb">CampusHub / Administration</span>
                <h1>
                    {{ ucfirst(str_replace('-', ' ', request('section', 'dashboard'))) }}
                </h1>
            </div>

            <div class="topbar-actions">

                <!-- BACK TO DASHBOARD BUTTON -->
                <a href="{{ route('admin.dashboard') }}" class="home-button">
                    <span>⌂</span>
                    Back to Dashboard
                </a>

                <span class="date-label">{{ now()->format('D, d M Y') }}</span>

                <a href="{{ route('admin.dashboard', ['section' => 'notifications']) }}" class="notification-button">
                    ♧
                </a>

                <div class="top-avatar">AD</div>
            </div>
        </header>


        @if(request('section', 'dashboard') === 'dashboard')

        <!-- WELCOME BANNER -->
        <section class="welcome-banner">
            <div class="welcome-copy">
                <span class="welcome-tag">ADMINISTRATION OVERVIEW</span>
                <h2>Welcome back, {{ auth()->user()->name ?? 'Administrator' }}.</h2>
                <p>
                    Manage your campus, connect departments, and keep
                    everything running smoothly from one place.
                </p>
                <a href="{{ route('admin.dashboard', ['section' => 'students']) }}" class="banner-button">
                    Manage Students <span>↗</span>
                </a>
            </div>

            <div class="welcome-image"></div>
            <div class="banner-decoration">✦</div>
        </section>


        <!-- STATISTICS -->
        <section class="stats-grid">

            <article class="stat-card">
                <div class="stat-top">
                    <span>Total Students</span>
                    <span class="stat-icon blue">♙</span>
                </div>
                <h3>{{ $studentCount ?? 0 }}</h3>
                <small>Registered student accounts</small>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Teaching & Staff</span>
                    <span class="stat-icon brown">♟</span>
                </div>
                <h3>{{ $staffCount ?? 0 }}</h3>
                <small>Registered staff accounts</small>
            </article>

            <article class="stat-card">
                <div class="stat-top">
                    <span>Departments</span>
                    <span class="stat-icon cream">▤</span>
                </div>
                <h3>05</h3>
                <small>Core campus departments</small>
            </article>

        </section>


        <!-- DEPARTMENT OVERVIEW -->
        <section class="section-block">

            <div class="section-heading">
                <div>
                    <span class="section-eyebrow">CAMPUS OPERATIONS</span>
                    <h2>Department Management</h2>
                    <p>Access and manage the five integrated campus departments.</p>
                </div>
                <a href="{{ route('admin.dashboard', ['section' => 'departments']) }}" class="text-link">
                    View all departments ↗
                </a>
            </div>

            <div class="department-grid">

                <a href="{{ route('admin.dashboard', ['section' => 'pat']) }}" class="department-card">
                    <div class="department-image pat-image"></div>
                    <div class="department-content">
                        <span class="department-code">PAT</span>
                        <h3>Personal Academic Tutoring</h3>
                        <p>Manage tutor appointments, academic support and early intervention.</p>
                        <span class="department-link">Open department ↗</span>
                    </div>
                </a>

                <a href="{{ route('admin.dashboard', ['section' => 'resources']) }}" class="department-card">
                    <div class="department-image resource-image"></div>
                    <div class="department-content">
                        <span class="department-code">RESOURCES</span>
                        <h3>Equipment & Resources</h3>
                        <p>Manage inventory, equipment reservations, borrowing and returns.</p>
                        <span class="department-link">Open department ↗</span>
                    </div>
                </a>

                <a href="{{ route('admin.dashboard', ['section' => 'rte']) }}" class="department-card">
                    <div class="department-image rte-image"></div>
                    <div class="department-content">
                        <span class="department-code">RTE</span>
                        <h3>Registration, Timetable & Exams</h3>
                        <p>Manage registration, class schedules, room bookings and attendance.</p>
                        <span class="department-link">Open department ↗</span>
                    </div>
                </a>

                <a href="{{ route('admin.dashboard', ['section' => 'ssd']) }}" class="department-card">
                    <div class="department-image ssd-image"></div>
                    <div class="department-content">
                        <span class="department-code">SSD</span>
                        <h3>Student Support & Discipline</h3>
                        <p>Manage student records, support cases, penalties and discipline.</p>
                        <span class="department-link">Open department ↗</span>
                    </div>
                </a>

                <a href="{{ route('admin.dashboard', ['section' => 'canteen']) }}" class="department-card">
                    <div class="department-image canteen-image"></div>
                    <div class="department-content">
                        <span class="department-code">CANTEEN</span>
                        <h3>Canteen Management</h3>
                        <p>Manage food pre-orders, kitchen orders and OTP pickup verification.</p>
                        <span class="department-link">Open department ↗</span>
                    </div>
                </a>

            </div>
        </section>


        <!-- QUICK ACCESS AND CHART -->
        <section class="bottom-grid">

            <div class="panel quick-panel">
                <div class="panel-heading">
                    <div>
                        <span class="section-eyebrow">QUICK ACCESS</span>
                        <h2>Administration Tools</h2>
                    </div>
                </div>

                <div class="quick-grid">
                    <a href="{{ route('admin.dashboard', ['section' => 'students']) }}" class="quick-item">
                        <span>♙</span>
                        <strong>Students</strong>
                        <small>Manage records</small>
                    </a>

                    <a href="{{ route('admin.dashboard', ['section' => 'staff']) }}" class="quick-item">
                        <span>♟</span>
                        <strong>Staff</strong>
                        <small>Manage employees</small>
                    </a>

                    <a href="{{ route('admin.dashboard', ['section' => 'departments']) }}" class="quick-item">
                        <span>▤</span>
                        <strong>Departments</strong>
                        <small>Manage divisions</small>
                    </a>

                    <a href="{{ route('admin.dashboard', ['section' => 'announcements']) }}" class="quick-item">
                        <span>♧</span>
                        <strong>Announcements</strong>
                        <small>Publish updates</small>
                    </a>
                </div>
            </div>


            <div class="panel chart-panel">
                <div class="panel-heading">
                    <div>
                        <span class="section-eyebrow">CAMPUS OVERVIEW</span>
                        <h2>Account Overview</h2>
                    </div>
                </div>
                <canvas id="accountChart"></canvas>
                <p class="chart-note">Current account totals from the users table.</p>
            </div>

        </section>


        @else

        <!-- MODULE PLACEHOLDER / LANDING PAGE -->
        <section class="module-page">

            <div class="module-banner">
                <span class="welcome-tag">CAMPUSHUB ADMINISTRATION</span>
                <h2>{{ ucfirst(str_replace('-', ' ', request('section'))) }} Management</h2>
                <p>
                    Manage and monitor this area of your college through
                    the CampusHub administration portal.
                </p>
            </div>

            <div class="module-notice">
                <span>✦</span>
                <div>
                    <strong>Management workspace</strong>
                    <p>
                        This section is ready for its management tools.
                        We will add its data tables, search, forms, and actions
                        in the next development steps.
                    </p>
                </div>
            </div>

            <div class="module-shortcuts">
                <a href="{{ route('admin.dashboard', ['section' => 'students']) }}">Student Management ↗</a>
                <a href="{{ route('admin.dashboard', ['section' => 'staff']) }}">Staff Management ↗</a>
                <a href="{{ route('admin.dashboard', ['section' => 'departments']) }}">Department Management ↗</a>
                <a href="{{ route('admin.dashboard', ['section' => 'dashboard']) }}">Return to Dashboard ↗</a>
            </div>

        </section>

        @endif

        <footer class="page-footer">
            <span>© {{ date('Y') }} CampusHub Administration Portal</span>
            <span>Designed for a connected campus ✦</span>
        </footer>

    </main>

</div>


<script>
    const chartCanvas = document.getElementById('accountChart');

    if (chartCanvas) {
        new Chart(chartCanvas, {
            type: 'doughnut',
            data: {
                labels: ['Students', 'Staff', 'Admins'],
                datasets: [{
                    data: [
                        {{ $studentCount ?? 0 }},
                        {{ $staffCount ?? 0 }},
                        {{ $adminCount ?? 0 }}
                    ],
                    backgroundColor: ['#d6e9ed', '#684f48', '#ccd6d6'],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 18,
                            font: { family: 'DM Sans' }
                        }
                    }
                }
            }
        });
    }
</script>

</body>
</html>
