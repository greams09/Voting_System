<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Voting System</title>
    <!-- Primary asset links (recommended: set webserver document root to the `public` folder) -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <!-- Fallback links for environments where the project root is served instead of the `public` folder
        (e.g., XAMPP without virtual host). One of the two link pairs will succeed depending on setup. -->
    <link rel="stylesheet" href="{{ asset('public/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/dashboard.css') }}">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CSRF token for AJAX/clients -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        /* Sidebar brand logo styling - centered and slightly larger */
        .sidebar .brand { display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px; padding:18px 8px; width:100%; text-align:center; }
        .sidebar .brand h1 { font-size:16px; margin:0; display:flex; align-items:center; gap:8px; justify-content:center; }
        /* larger circular logo for sidebar (increased for visibility) */
        .sidebar .brand .sidebar-logo { width:96px; height:96px; border-radius:50%; object-fit:cover; box-shadow:0 6px 18px rgba(0,0,0,0.45); display:block; margin:0 auto; }
        .sidebar .brand .brand-text { color:#81c784; font-weight:700; text-align:center; display:block; font-size:13px; line-height:1.1; }
        /* Header center clock */
        .top-header { position:relative; }
    .top-header .header-center { position:absolute; left:50%; transform:translateX(-50%); text-align:center; pointer-events:none; }
    .top-header .header-center #headerClock { font-weight:700; font-size:20px; color:#81c784; }
    /* hide the date (user requested only time) */
    .top-header .header-center #headerDate { display:none; }
        @media (max-width: 767px) {
            .top-header .header-center { position:static; transform:none; margin-top:6px; pointer-events:auto; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">
            @if (file_exists(public_path('images/coop.png')))
                <img src="{{ asset('images/coop.png') }}" alt="Logo" class="sidebar-logo">
                <div class="brand-text">ORO INTEGRATED COOPERATIVE</div>
            @else
                <h1><i class="fas fa-vote-yea"></i> Admin</h1>
            @endif
        </div>
        
        <ul class="sidebar-menu">
            <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-chart-bar"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin.voters.*') ? 'active' : '' }}">
                <a href="{{ route('admin.voters.index') }}">
                    <i class="fas fa-users"></i>
                    <span>Voters</span>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('admin.candidates.*') ? 'active' : '' }}">
                <a href="{{ route('admin.candidates.index') }}">
                    <i class="fas fa-user-tie"></i>
                    <span>Candidates</span>
                </a>
            </li>

            {{-- Dynamic Positions list (shows when positions are added) --}}
            @php
                try {
                    $__positions = \App\Models\Position::where('status','active')->orderBy('name')->get();
                } catch (\Exception $__e) {
                    $__positions = collect();
                }
            @endphp
            <li class="menu-item {{ request()->routeIs('admin.positions.*') ? 'active' : '' }}">
                <a href="{{ route('admin.positions.index') }}">
                    <i class="fas fa-list"></i>
                    <span>Positions</span>
                </a>
            </li>
            @foreach($__positions as $__pos)
                <li class="menu-item {{ request('position') == $__pos->name ? 'active' : '' }}">
                    <a href="{{ route('admin.candidates.index', ['position' => $__pos->name]) }}">
                        <i class="fas fa-angle-right" style="font-size:12px;margin-left:6px;color:#81c784"></i>
                        <span>{{ $__pos->name }}</span>
                    </a>
                </li>
            @endforeach

            <li class="menu-item {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                <a href="{{ route('admin.members.index') }}">
                    <i class="fas fa-users"></i>
                    <span>Members</span>
                </a>
            </li>

            <li class="menu-item {{ request()->is('admin/votes*') ? 'active' : '' }}">
                <a href="{{ url('/admin/votes') }}">
                    <i class="fas fa-poll"></i>
                    <span>Votes</span>
                </a>
            </li>
            <li class="menu-item {{ request()->is('admin/reports*') ? 'active' : '' }}">
                <a href="{{ url('/admin/reports') }}">
                    <i class="fas fa-chart-pie"></i>
                    <span>Reports</span>
                </a>
            </li>
            <li class="menu-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
                <a href="{{ url('/admin/settings') }}">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </li>
        </ul>
        
        <div class="logout-btn">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Overlay -->
    <div class="overlay"></div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Header -->
        <header class="top-header">
            <div class="header-left">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h2>@yield('page-title', 'Dashboard')</h2>
            </div>
            
            <div class="header-center">
                <div id="headerClock">--:--:--</div>
            </div>

            <div class="header-right">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-details">
                        <h4>{{ Auth::user()->name }}</h4>
                        <span>Administrator</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- JavaScript for Mobile Menu -->
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.querySelector('.overlay');
        
        menuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });
        
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
        
        // Close sidebar when clicking on a menu item on mobile
        const menuItems = document.querySelectorAll('.menu-item a');
        menuItems.forEach(item => {
            item.addEventListener('click', () => {
                if (window.innerWidth < 992) {
                    sidebar.classList.remove('active');
                    overlay.classList.remove('active');
                }
            });
        });
    </script>
    <script>
        // Header clock: update every second
        function updateHeaderClock() {
            try {
                    const now = new Date();
                    const time = now.toLocaleTimeString();
                    const elTime = document.getElementById('headerClock');
                    if (elTime) elTime.textContent = time;
                } catch (e) {
                // fail silently
            }
        }
        updateHeaderClock();
        setInterval(updateHeaderClock, 1000);
    </script>
</body>
</html>