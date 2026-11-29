<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Data Peserta') - Event Management</title>

    <!-- Font Montserrat -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #f5f7f8;
            color: #333;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: white;
            padding: 25px 18px;
            border-right: 1px solid #eee;
            z-index: 1000;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 35px;
            font-size: 19px;
            font-weight: 700;
        }

        .logo-icon {
            background: #3ccf6e;
            color: white;
            padding: 10px;
            border-radius: 10px;
        }

        .menu-title {
            font-size: 11px;
            color: #999;
            margin: 20px 10px 10px;
            font-weight: 600;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            text-decoration: none;
            color: #666;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 13px;
            transition: 0.2s;
        }

        .menu a:hover {
            background: #f0fff5;
            color: #2db65d;
        }

        .menu a.active {
            background: #e9f9ef;
            color: #2db65d;
            font-weight: 600;
        }

        .menu i {
            font-size: 17px;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
            border-bottom: 1px solid #eee;
        }

        .topbar h2 {
            font-size: 18px;
            font-weight: 600;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #e9f9ef;
            color: #2db65d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .content {
            padding: 30px 35px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .page-heading h1 {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #888;
            font-size: 13px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-green {
            background: #3ccf6e;
            color: white;
        }

        .btn-green:hover {
            background: #2db65d;
        }

        .btn-secondary {
            background: #eee;
            color: #555;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-form input {
            flex: 1;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #3ccf6e;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            padding: 15px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 13px;
        }

        th {
            background: #f8faf9;
            color: #777;
            font-weight: 600;
        }

        td {
            color: #555;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .view-btn {
            background: #e9f5ff;
            color: #2585d5;
        }

        .edit-btn {
            background: #fff5df;
            color: #d99a18;
        }

        .delete-btn {
            background: #ffeaea;
            color: #df5555;
        }

        .alert-success {
            background: #e9f9ef;
            color: #228c48;
            padding: 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-group small {
            color: #888;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .error-text {
            color: #e54848;
            font-size: 12px;
            margin-top: 6px;
        }

        .detail-profile {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
            margin-bottom: 25px;
        }

        .detail-avatar {
            width: 85px;
            height: 85px;
            background: #e9f9ef;
            color: #2db65d;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            font-weight: 700;
            margin: 0 auto 15px;
        }

        .detail-profile h2 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .detail-profile p {
            color: #888;
            font-size: 13px;
        }

        .detail-row {
            display: flex;
            padding: 16px 0;
            border-bottom: 1px solid #eee;
        }

        .detail-label {
            width: 180px;
            color: #888;
            font-size: 13px;
        }

        .detail-value {
            font-size: 13px;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 20px 8px;
            }

            .sidebar .logo span,
            .menu-title,
            .menu a span {
                display: none;
            }

            .menu a {
                justify-content: center;
            }

            .main {
                margin-left: 70px;
            }

            .topbar {
                padding: 0 15px;
            }

            .content {
                padding: 20px 15px;
            }

            .page-heading {
                flex-direction: column;
                align-items: flex-start;
            }

            .detail-row {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">
                <i class="bi bi-calendar-event"></i>
            </div>
            <span>Event Management</span>
        </div>

        <div class="menu-title">MENU</div>

        <nav class="menu">

            <!-- DASHBOARD -->
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>

            <!-- KELOLA EVENT -->
            <a href="{{ route('admin.events.index') }}"
               class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                <i class="bi bi-calendar2"></i>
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
                <i class="bi bi-person-badge"></i>
                <span>Data Speaker</span>
            </a>

            <!-- KATEGORI TIKET -->
            <a href="{{ route('admin.ticket-categories.index') }}"
               class="{{ request()->routeIs('admin.ticket-categories.*') ? 'active' : '' }}">
                <i class="bi bi-ticket-perforated"></i>
                <span>Kategori Tiket</span>
            </a>

        </nav>

        <div class="menu-title">LAINNYA</div>

        <nav class="menu">

            <!-- PROFILE -->
            <a href="{{ route('profile.edit') }}"
               class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person"></i>
                <span>Profile</span>
            </a>

            <!-- LOGOUT -->
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </a>

        </nav>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <header class="topbar">

            <h2>@yield('top-title', 'Data Peserta')</h2>

            <div class="admin-info">

                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <p style="font-size:11px;color:#888;margin-top:3px;">
                        Administrator
                    </p>
                </div>

            </div>

        </header>

        <section class="content">
            @yield('content')
        </section>

    </main>

</body>
</html>

