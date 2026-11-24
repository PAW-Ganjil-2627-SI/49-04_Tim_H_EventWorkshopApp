<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #3ccf6e;
            --green-dark: #1b9c4b;
            --black: #111312;
            --gray: #8d918e;
            --light: #f5f6f5;
            --line: #ececec;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--light);
            color: var(--black);
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            background: white;
            padding: 28px 20px;
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 45px;
            font-size: 17px;
            font-weight: 800;
        }

        .logo-box {
            background: var(--black);
            color: var(--green);
            width: 38px;
            height: 38px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .menu-title {
            color: var(--gray);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.3px;
            margin: 0 0 15px 10px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            text-decoration: none;
            color: #666;
            padding: 13px 12px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--green);
            color: var(--black);
        }

        .menu a i {
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout {
            width: 100%;
            border: none;
            background: white;
            color: #666;
            padding: 13px 12px;
            text-align: left;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 13px;
            border-radius: 8px;
        }

        .logout:hover {
            background: #ef4444;
            color: white;
        }

        /* MAIN */
        .main {
            margin-left: 245px;
            width: calc(100% - 245px);
            padding: 35px 42px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 800;
        }

        .topbar p {
            color: var(--gray);
            font-size: 12px;
            margin-top: 7px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 9px 15px;
            border-radius: 10px;
            border: 1px solid var(--line);
        }

        .profile-avatar {
            width: 35px;
            height: 35px;
            background: var(--green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
        }

        .profile-info strong {
            display: block;
            font-size: 12px;
        }

        .profile-info span {
            font-size: 10px;
            color: var(--gray);
        }

        /* WELCOME */
        .welcome {
            background: var(--black);
            color: white;
            padding: 32px;
            border-radius: 14px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .welcome h2 {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #c4c8c5;
            font-size: 12px;
            line-height: 1.7;
            max-width: 450px;
        }

        .welcome a {
            display: inline-block;
            margin-top: 20px;
            background: var(--green);
            color: var(--black);
            text-decoration: none;
            padding: 12px 17px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 800;
        }

        .welcome-label {
            color: var(--green);
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        /* SUMMARY */
        .section-heading {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 17px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 22px;
        }

        .stat-icon {
            font-size: 21px;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 27px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .stat-label {
            color: var(--gray);
            font-size: 11px;
            font-weight: 600;
        }

        /* EVENT */
        .event-container {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
        }

        .event-header {
            padding: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .event-header h2 {
            font-size: 15px;
            font-weight: 800;
        }

        .event-header a {
            color: var(--green-dark);
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
        }

        .event-item {
            padding: 18px 22px;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .event-item h3 {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .event-item p {
            font-size: 11px;
            color: var(--gray);
        }

        .event-item a {
            background: var(--green);
            color: var(--black);
            padding: 9px 13px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .empty {
            text-align: center;
            color: var(--gray);
            padding: 35px 20px;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 850px) {
            .main {
                padding: 28px 22px;
            }

            .welcome h2 {
                font-size: 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .logo {
                justify-content: center;
            }

            .logo span,
            .menu-title,
            .menu a span,
            .logout span {
                display: none;
            }

            .menu a,
            .logout {
                justify-content: center;
                padding: 14px 5px;
            }

            .main {
                margin-left: 70px;
                width: calc(100% - 70px);
                padding: 22px 15px;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .profile-info {
                display: none;
            }

            .welcome {
                padding: 22px;
            }

            .welcome h2 {
                font-size: 18px;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .event-item {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <div class="logo-box">e.</div>
            <span>Event Management</span>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <nav class="menu">
            <a href="{{ route('pengguna.dashboard') }}" class="active">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <a href="#">
                <i class="bi bi-calendar-event"></i>
                <span>Jelajahi Event</span>
            </a>

            <a href="#">
                <i class="bi bi-ticket-perforated"></i>
                <span>Tiket Saya</span>
            </a>
        </nav>

        <div class="sidebar-bottom">

            <nav class="menu">
                <a href="{{ route('profile.edit') }}">
                    <i class="bi bi-person"></i>
                    <span>Profile</span>
                </a>
            </nav>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Keluar</span>
                </button>
            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang, {{ Auth::user()->name }}!</p>
            </div>

            <div class="profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Pengguna</span>
                </div>
            </div>
        </div>

        <!-- WELCOME -->
        <section class="welcome">
            <div>
                <div class="welcome-label">EVENT MANAGEMENT</div>

                <h2>Temukan Pengalaman Baru!</h2>

                <p>
                    Jelajahi berbagai event dan workshop menarik.
                    Daftarkan dirimu dan dapatkan pengalaman serta
                    pengetahuan baru bersama komunitas.
                </p>

                <a href="#">Jelajahi Event</a>
            </div>
        </section>

        <!-- RINGKASAN -->
        <h2 class="section-heading">Aktivitas Saya</h2>

        <div class="stats">

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-ticket-perforated"></i>
                </div>

                <div class="stat-number">{{ $totalTiket ?? 0 }}</div>
                <div class="stat-label">Tiket Saya</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>

                <div class="stat-number">{{ $totalEventDiikuti ?? 0 }}</div>
                <div class="stat-label">Event Diikuti</div>
            </div>

        </div>

        <!-- EVENT TERBARU -->
        <div class="event-container">

            <div class="event-header">
                <h2>Event Terbaru</h2>
                <a href="#">Lihat Semua</a>
            </div>

            @forelse ($daftarEvent ?? [] as $event)
                <div class="event-item">
                    <div>
                        <h3>{{ $event->nama_event }}</h3>
                        <p>
                            {{ $event->tanggal ?? 'Tanggal belum tersedia' }}
                            ·
                            {{ $event->lokasi ?? 'Lokasi belum tersedia' }}
                        </p>
                    </div>

                    <a href="#">Lihat Detail</a>
                </div>
            @empty
                <div class="empty">
                    Belum ada event yang tersedia saat ini.
                </div>
            @endforelse

        </div>

    </main>
</div>
</body>
</html>
