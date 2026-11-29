<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard') | Event Management</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --green: #36c96b;
            --green-dark: #27b45b;
            --black: #111312;
            --gray: #8d918e;
            --light: #f5f6f5;
            --white: #ffffff;
            --border: #eaeaea;
            --sidebar-width: 263px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #f5f6f5;
            color: #111312;
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR */

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #ffffff;
            border-right: 1px solid #eeeeee;
            padding: 25px 21px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: .3s;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 5px 0 42px;
        }

        .brand-icon {
            width: 38px;
            height: 42px;
            min-width: 38px;
            background: #111312;
            color: #36c96b;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 800;
        }

        .brand-text h3 {
            font-size: 17px;
            font-weight: 800;
            color: #111312;
            line-height: 1.25;
        }

        .sidebar-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #999999;
            padding: 8px 11px 14px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 13px;
            border-radius: 10px;
            color: #555555;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .menu-link i {
            font-size: 17px;
            width: 20px;
            text-align: center;
        }

        .menu-link:hover {
            background: #f5f5f5;
            color: #111312;
        }

        .menu-link.active {
            background: var(--green);
            color: #111312;
            font-weight: 600;
        }

        .sidebar-bottom {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        /* MAIN CONTENT */

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            padding: 37px 45px;
            transition: .3s;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 36px;
        }

        .page-heading h1 {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 8px;
            color: #111312;
        }

        .page-heading p {
            font-size: 12px;
            color: #999999;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #ffffff;
            padding: 10px 16px;
            border: 1px solid #eeeeee;
            border-radius: 13px;
        }

        .profile-avatar {
            width: 39px;
            height: 39px;
            background: var(--green);
            color: #111312;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            font-weight: 700;
        }

        .profile-info h4 {
            font-size: 12px;
            font-weight: 700;
        }

        .profile-info p {
            font-size: 10px;
            color: #999999;
            margin-top: 4px;
        }

        .mobile-menu-btn {
            display: none;
            border: none;
            background: #111312;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 18px;
        }

        /* ALERT */

        .alert-success {
            padding: 14px 18px;
            border-radius: 10px;
            background: #e8f9ee;
            border: 1px solid #c9efd6;
            color: #218447;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .alert-error {
            padding: 14px 18px;
            border-radius: 10px;
            background: #fff0f0;
            border: 1px solid #ffd2d2;
            color: #c53030;
            font-size: 13px;
            margin-bottom: 20px;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .main-content {
                padding: 30px;
            }

            .sidebar {
                width: 235px;
            }

            .main-content {
                margin-left: 235px;
            }
        }

        @media (max-width: 800px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .sidebar-brand {
                justify-content: center;
                padding: 5px 0 30px;
            }

            .brand-text,
            .sidebar-label,
            .menu-link span {
                display: none;
            }

            .menu-link {
                justify-content: center;
                padding: 13px 10px;
            }

            .menu-link i {
                font-size: 19px;
            }

            .main-content {
                margin-left: 75px;
                padding: 25px;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 263px;
                transform: translateX(-100%);
                padding: 25px 21px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-brand {
                justify-content: flex-start;
                padding: 5px 0 42px;
            }

            .brand-text,
            .sidebar-label,
            .menu-link span {
                display: block;
            }

            .menu-link {
                justify-content: flex-start;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 15px;
            }

            .mobile-menu-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .topbar {
                align-items: flex-start;
            }

            .page-heading h1 {
                font-size: 20px;
            }

            .profile-info {
                display: none;
            }

            .admin-profile {
                padding: 7px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="sidebar-brand">
            <div class="brand-icon">
                e.
            </div>

            <div class="brand-text">
                <h3>Event<br>Management</h3>
            </div>
        </div>

        <div class="sidebar-label">
            MENU UTAMA
        </div>

        
        <nav class="sidebar-menu">

            {{-- DASHBOARD --}}
            <a href="{{ route('admin.dashboard') }}"
                class="menu-link {{ ($activePage ?? '') == 'dashboard' ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            {{-- KELOLA EVENT --}}
            <a href="{{ route('admin.events.index') }}"
                class="menu-link {{ ($activePage ?? '') == 'events' ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i>
                <span>Kelola Event</span>
            </a>

            {{-- DATA PESERTA --}}
            <a href="{{ route('peserta.index') }}"
                class="menu-link {{ ($activePage ?? '') == 'peserta' ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Data Peserta</span>
            </a>

            {{-- DATA SPEAKER --}}
            <a href="{{ route('speakers.index') }}"
                class="menu-link {{ ($activePage ?? '') == 'speaker' ? 'active' : '' }}">
                <i class="bi bi-mic"></i>
                <span>Data Speaker</span>
            </a>

            {{-- KATEGORI TIKET --}}
            <a href="{{ route('admin.ticket-categories.index') }}"
                class="menu-link {{ ($activePage ?? '') == 'tiket' ? 'active' : '' }}">
                <i class="bi bi-ticket-perforated"></i>
                <span>Kategori Tiket</span>
            </a>

        </nav>


        <div class="sidebar-bottom">

            <a href="{{ route('profile.edit') }}"
               class="menu-link {{ ($activePage ?? '') == 'profile' ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                <span>Profile</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="menu-link"
                    style="width:100%; background:none; border:none; cursor:pointer; font-family:inherit; text-align:left;">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">

            <div style="display:flex; align-items:center; gap:14px;">

                <button class="mobile-menu-btn" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>

                <div class="page-heading">
                    <h1>@yield('page-heading', 'Dashboard')</h1>

                    <p>
                        @yield('page-subtitle', 'Selamat datang kembali, ' . Auth::user()->name . '!')
                    </p>
                </div>

            </div>

            <div class="topbar-right">

                <div class="admin-profile">

                    <div class="profile-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div class="profile-info">
                        <h4>{{ Auth::user()->name }}</h4>
                        <p>Administrator</p>
                    </div>

                </div>

            </div>

        </header>

        @if(session('success'))
            <div class="alert-success">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                <i class="bi bi-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }

        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const button = document.querySelector('.mobile-menu-btn');

            if (
                window.innerWidth <= 600 &&
                sidebar.classList.contains('show') &&
                !sidebar.contains(event.target) &&
                button &&
                !button.contains(event.target)
            ) {
                sidebar.classList.remove('show');
            }
        });
    </script>

</body>
</html>

