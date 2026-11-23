
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Workshop | Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            background: #f7f9f8;
            color: #263b35;
        }

        /* SIDEBAR */
        .sidebar {
            width: 245px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: white;
            border-right: 1px solid #e8eeeb;
            padding: 30px 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 55px;
            padding-left: 10px;
        }

        .logo-icon {
            font-size: 32px;
            color: #17634e;
        }

        .logo h2 {
            font-size: 19px;
            color: #174b3d;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .nav-menu a {
            text-decoration: none;
            color: #46564f;
            padding: 14px 15px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 14px;
            transition: 0.2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #e6f4ef;
            color: #17634e;
        }

        .nav-icon {
            font-size: 19px;
        }

        .logout {
            position: absolute;
            bottom: 30px;
            left: 20px;
            right: 20px;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 245px;
            padding: 25px 32px;
        }

        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 25px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            background: #17634e;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* HERO BANNER */
        .hero {
            background: linear-gradient(115deg, #e3f3ed, #f1f8f5);
            border: 1px solid #e3eee8;
            border-radius: 20px;
            padding: 35px 38px;
            min-height: 290px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 35px;
            margin-bottom: 35px;
            overflow: hidden;
        }

        .hero-content {
            max-width: 500px;
        }

        .hero-label {
            display: inline-block;
            background: #d2eade;
            color: #17634e;
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 17px;
        }

        .hero h1 {
            font-size: 34px;
            line-height: 1.25;
            color: #183d33;
            margin-bottom: 13px;
        }

        .hero p {
            color: #64756e;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 22px;
        }

        .hero-button {
            display: inline-block;
            background: #17634e;
            color: white;
            text-decoration: none;
            padding: 12px 23px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            transition: 0.2s;
        }

        .hero-button:hover {
            background: #104b3b;
            transform: translateY(-2px);
        }

        /* HERO EVENT PREVIEW */
        .hero-preview {
            background: white;
            border: 1px solid #e6eee9;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 8px 25px rgba(31, 75, 58, 0.07);
            position: relative;
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .preview-header h3 {
            font-size: 15px;
            color: #24483b;
        }

        .preview-header span {
            font-size: 10px;
            color: #17634e;
            background: #e5f4ec;
            padding: 6px 10px;
            border-radius: 20px;
        }

        .preview-event {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 0;
            border-top: 1px solid #edf1ee;
        }

        .event-date {
            width: 47px;
            height: 48px;
            background: #e4f3eb;
            border-radius: 10px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }

        .event-date strong {
            font-size: 17px;
            color: #17634e;
        }

        .event-date small {
            font-size: 9px;
            color: #54806c;
            font-weight: 600;
        }

        .event-info {
            flex: 1;
        }

        .event-info h4 {
            font-size: 13px;
            color: #344c41;
            margin-bottom: 5px;
        }

        .event-info p {
            font-size: 11px;
            color: #89958e;
            margin: 0;
        }

        .event-status {
            font-size: 10px;
            color: #17634e;
            background: #e5f4ec;
            padding: 5px 8px;
            border-radius: 20px;
        }

        .preview-footer {
            border-top: 1px solid #edf1ee;
            padding-top: 13px;
            margin-top: 5px;
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #829088;
        }

        .preview-footer strong {
            color: #17634e;
        }

        /* SECTION TITLE */
        .section-title {
            font-size: 21px;
            color: #263b35;
            margin-bottom: 20px;
        }

        .section-title::before {
            content: "";
            display: inline-block;
            width: 5px;
            height: 23px;
            background: #23866a;
            border-radius: 5px;
            margin-right: 12px;
            vertical-align: middle;
        }

        /* MENU CARDS */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 35px;
        }

        .menu-card {
            background: white;
            border: 1px solid #edf0ee;
            border-radius: 16px;
            padding: 23px 20px;
            text-decoration: none;
            color: inherit;
            transition: 0.2s;
            box-shadow: 0 3px 12px rgba(0,0,0,0.03);
        }

        .menu-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 7px 20px rgba(0,0,0,0.07);
        }

        .menu-icon {
            width: 58px;
            height: 58px;
            background: #e0f4ec;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 18px;
            color: #17634e;
        }

        .menu-card h3 {
            font-size: 16px;
            margin-bottom: 9px;
            color: #234c3e;
        }

        .menu-card p {
            color: #78847e;
            font-size: 13px;
            line-height: 1.6;
        }

        /* INFORMASI EVENT */
        .event-box {
            background: white;
            border: 1px solid #edf0ee;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.03);
        }

        .event-content {
            background: #f6faf8;
            border-radius: 12px;
            padding: 25px;
            color: #66766e;
            font-size: 14px;
            line-height: 1.7;
        }

        /* FOOTER */
        footer {
            border-top: 1px solid #e5ebe7;
            margin-top: 35px;
            padding: 22px 0;
            display: flex;
            justify-content: space-between;
            color: #849089;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero {
                gap: 20px;
                padding: 28px;
            }
        }

        @media (max-width: 750px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }

            .logo {
                margin-bottom: 20px;
            }

            .logout {
                position: static;
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .hero {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 28px;
            }

            .menu-grid {
                grid-template-columns: 1fr;
            }

            footer {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <span class="logo-icon">▣</span>
            <h2>Event Workshop</h2>
        </div>

        <nav class="nav-menu">

            <a href="/" class="active">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>

            <a href="#">
                <span class="nav-icon">▦</span>
                Event & Agenda
            </a>

            <a href="#">
                <span class="nav-icon">♟</span>
                Speaker
            </a>

            <a href="#">
                <span class="nav-icon">♧</span>
                Peserta
            </a>

            <a href="#">
                <span class="nav-icon">▤</span>
                Tiket & Kategori
            </a>

        </nav>

        <div class="logout">
            <nav class="nav-menu">
                <a href="#">
                    <span class="nav-icon">↪</span>
                    Logout
                </a>
            </nav>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOPBAR -->
        <div class="topbar">
            <div class="profile">
                <div class="avatar">A</div>
                <span>Administrator</span>
            </div>
        </div>

        <!-- HERO BANNER -->
        <section class="hero">

            <div class="hero-content">

                <span class="hero-label">
                    EVENT MANAGEMENT SYSTEM
                </span>

                <h1>
                    Welcome to<br>
                    Event Workshop!
                </h1>

                <p>
                    Kelola event, narasumber, peserta, dan tiket
                    dalam satu platform yang terintegrasi.
                </p>

                <a href="#main-menu" class="hero-button">
                    Mulai Kelola →
                </a>

            </div>

            <!-- PREVIEW AGENDA -->
            <div class="hero-preview">

                <div class="preview-header">
                    <h3>Upcoming Events</h3>
                    <span>Event Preview</span>
                </div>

                <div class="preview-event">

                    <div class="event-date">
                        <strong>24</strong>
                        <small>NOV</small>
                    </div>

                    <div class="event-info">
                        <h4>Workshop Design</h4>
                        <p>Event & Agenda</p>
                    </div>

                    <span class="event-status">Planned</span>

                </div>

                <div class="preview-event">

                    <div class="event-date">
                        <strong>28</strong>
                        <small>NOV</small>
                    </div>

                    <div class="event-info">
                        <h4>Technology Seminar</h4>
                        <p>Event & Agenda</p>
                    </div>

                    <span class="event-status">Planned</span>

                </div>

                <div class="preview-event">

                    <div class="event-date">
                        <strong>30</strong>
                        <small>NOV</small>
                    </div>

                    <div class="event-info">
                        <h4>Creative Workshop</h4>
                        <p>Event & Agenda</p>
                    </div>

                    <span class="event-status">Planned</span>

                </div>

                <div class="preview-footer">
                    <span>Manage your activities</span>
                    <strong>View all →</strong>
                </div>

            </div>

        </section>

        <!-- MENU UTAMA -->
        <section id="main-menu">

            <h2 class="section-title">Menu Utama</h2>

            <div class="menu-grid">

                <a href="#" class="menu-card">
                    <div class="menu-icon">▦</div>
                    <h3>Event & Agenda</h3>
                    <p>Kelola informasi event dan agenda kegiatan.</p>
                </a>

                <a href="#" class="menu-card">
                    <div class="menu-icon">♟</div>
                    <h3>Speaker</h3>
                    <p>Kelola data dan profil narasumber.</p>
                </a>

                <a href="#" class="menu-card">
                    <div class="menu-icon">♧</div>
                    <h3>Peserta</h3>
                    <p>Kelola data dan biodata peserta.</p>
                </a>

                <a href="#" class="menu-card">
                    <div class="menu-icon">▤</div>
                    <h3>Tiket & Kategori</h3>
                    <p>Kelola kategori tiket, harga, dan benefit.</p>
                </a>

            </div>

        </section>

        <!-- INFORMASI EVENT -->
        <section>

            <h2 class="section-title">Informasi Event</h2>

            <div class="event-box">

                <div class="event-content">
                    <strong>Informasi Event Mendatang</strong>

                    <p>
                        Informasi event dan workshop yang telah
                        dibuat akan ditampilkan di bagian ini.
                    </p>
                </div>

            </div>

        </section>

        <!-- FOOTER -->
        <footer>
            <span>© 2026 Event Workshop. All rights reserved.</span>
            <span>Together for a Better Event</span>
        </footer>

    </main>

</body>
</html>