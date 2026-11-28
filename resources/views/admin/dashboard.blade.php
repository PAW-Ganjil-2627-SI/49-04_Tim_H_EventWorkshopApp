<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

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
            margin-bottom: 35px;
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

        /* STATISTICS */
        .section-heading {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 17px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 22px;
        }

        .stat-card.highlight {
            background: var(--green);
            border-color: var(--green);
        }

        .stat-icon {
            font-size: 21px;
            margin-bottom: 19px;
        }

        .stat-number {
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .stat-label {
            color: var(--gray);
            font-size: 11px;
            font-weight: 600;
        }

        .highlight .stat-label {
            color: #245b37;
        }

        /* TABLE */
        .table-container {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            overflow: hidden;
        }

        .table-header {
            padding: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h2 {
            font-size: 15px;
            font-weight: 800;
        }

        .table-header a {
            background: var(--green);
            color: var(--black);
            text-decoration: none;
            padding: 11px 15px;
            border-radius: 7px;
            font-size: 11px;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8f9f8;
            color: var(--gray);
            text-align: left;
            padding: 15px 22px;
            font-size: 10px;
            font-weight: 700;
        }

        td {
            padding: 17px 22px;
            border-top: 1px solid var(--line);
            font-size: 12px;
        }

        td strong {
            font-weight: 700;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status.berlangsung {
            background: #e0f8e8;
            color: #1b9c4b;
        }

        .status.mendatang {
            background: #fff3d8;
            color: #a87514;
        }

        .status.selesai {
            background: #eeeeee;
            color: #666;
        }

        .empty {
            text-align: center;
            color: var(--gray);
            padding: 35px;
        }

        /* RESPONSIVE */
        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .main {
                padding: 28px 25px;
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

            .stats {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .profile-info {
                display: none;
            }

            .table-container {
                overflow-x: auto;
            }

            table {
                min-width: 600px;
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

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <!-- KELOLA EVENT -->
            <a href="#">
                <i class="bi bi-calendar-event"></i>
                <span>Kelola Event</span>
            </a>

            <!-- DATA PESERTA -->
            <a href="{{ route('peserta.index') }}"
               class="{{ request()->routeIs('peserta.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Data Peserta</span>
            </a>

            <!-- DATA SPEAKER -->
            <a href="{{ route('speakers.index') }}"
               class="{{ request()->routeIs('speakers.*') ? 'active' : '' }}">
                <i class="bi bi-mic"></i>
                <span>Data Speaker</span>
            </a>

            <!-- KATEGORI TIKET -->
            <a href="#">
                <i class="bi bi-ticket-perforated"></i>
                <span>Kategori Tiket</span>
            </a>

        </nav>

        <!-- PROFILE DAN LOGOUT -->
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

        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang kembali, {{ Auth::user()->name }}!</p>
            </div>

            <div class="profile">
                <div class="profile-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div class="profile-info">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span>Administrator</span>
                </div>
            </div>
        </div>

        <!-- STATISTIK -->
        <h2 class="section-heading">Ringkasan Data</h2>

        <div class="stats">

            <!-- TOTAL EVENT -->
            <div class="stat-card highlight">
                <div class="stat-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>

                <div class="stat-number">{{ $totalEvent ?? 0 }}</div>
                <div class="stat-label">Total Event</div>
            </div>

            <!-- TOTAL PESERTA -->
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>

                <div class="stat-number">{{ $totalPeserta ?? 0 }}</div>
                <div class="stat-label">Total Peserta</div>
            </div>

            <!-- TOTAL SPEAKER -->
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-mic"></i>
                </div>

                <div class="stat-number">{{ $totalSpeakers ?? 0 }}</div>
                <div class="stat-label">Total Speaker</div>
            </div>

            <!-- KATEGORI TIKET -->
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-ticket-perforated"></i>
                </div>

                <div class="stat-number">{{ $totalKategori ?? 0 }}</div>
                <div class="stat-label">Kategori Tiket</div>
            </div>

        </div>

        <!-- EVENT TERBARU -->
        <div class="table-container">

            <div class="table-header">
                <h2>Event Terbaru</h2>
                <a href="#">+ Tambah Event</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>NAMA EVENT</th>
                        <th>TANGGAL</th>
                        <th>LOKASI</th>
                        <th>STATUS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($daftarEvent ?? [] as $event)
                        <tr>
                            <td>
                                <strong>{{ $event->nama_event }}</strong>
                            </td>

                            <td>{{ $event->tanggal ?? '-' }}</td>

                            <td>{{ $event->lokasi ?? '-' }}</td>

                            <td>
                                <span class="status {{ $event->status ?? 'mendatang' }}">
                                    {{ ucfirst($event->status ?? 'Mendatang') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                Belum ada data event.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </main>
</div>
</body>
</html>
