
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management</title>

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
            color: var(--black);
            background: white;
        }

        /* NAVBAR */
        .navbar {
            height: 85px;
            padding: 0 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--line);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 17px;
            font-weight: 800;
        }

        .logo-box {
            width: 38px;
            height: 38px;
            background: var(--black);
            color: var(--green);
            border-radius: 9px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 23px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .nav-links a {
            color: var(--black);
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
        }

        .nav-links .login {
            padding: 12px 19px;
            border: 1px solid var(--line);
            border-radius: 7px;
        }

        .nav-links .register {
            padding: 12px 19px;
            background: var(--green);
            border-radius: 7px;
            font-weight: 700;
        }

        .nav-links .register:hover,
        .hero-button:hover {
            background: var(--green-dark);
            color: white;
        }

        /* HERO */
        .hero {
            padding: 90px 8%;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 55px;
            min-height: 570px;
        }

        .hero-label {
            display: inline-block;
            background: #e6f9ec;
            color: var(--green-dark);
            padding: 9px 13px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 58px);
            line-height: 1.17;
            font-weight: 800;
            letter-spacing: -2px;
            margin-bottom: 22px;
        }

        .hero h1 span {
            color: var(--green-dark);
        }

        .hero p {
            color: var(--gray);
            font-size: 13px;
            line-height: 1.9;
            max-width: 480px;
            margin-bottom: 30px;
        }

        .hero-button {
            display: inline-block;
            padding: 15px 22px;
            background: var(--green);
            color: var(--black);
            border-radius: 8px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            transition: 0.2s;
        }

        .hero-image {
            background: var(--green);
            border-radius: 18px;
            min-height: 350px;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .event-box {
            background: white;
            width: 100%;
            max-width: 350px;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        }

        .event-box small {
            color: var(--green-dark);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .event-box h3 {
            font-size: 22px;
            font-weight: 800;
            margin: 15px 0 10px;
        }

        .event-box p {
            font-size: 11px;
            color: var(--gray);
            line-height: 1.7;
        }

        .event-info {
            border-top: 1px solid var(--line);
            margin-top: 20px;
            padding-top: 17px;
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            font-weight: 700;
        }

        .event-info span:last-child {
            color: var(--green-dark);
        }

        /* FEATURES */
        .features {
            background: var(--light);
            padding: 65px 8%;
            text-align: center;
        }

        .features h2 {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .features > p {
            font-size: 12px;
            color: var(--gray);
            margin-bottom: 35px;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            text-align: left;
        }

        .feature-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid var(--line);
        }

        .feature-card i {
            display: inline-block;
            font-size: 24px;
            margin-bottom: 18px;
            color: var(--green-dark);
        }

        .feature-card h3 {
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 11px;
            color: var(--gray);
            line-height: 1.8;
        }

        /* FOOTER */
        footer {
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            font-size: 10px;
            color: var(--gray);
        }

        footer strong {
            color: var(--black);
        }

        @media (max-width: 800px) {
            .navbar {
                padding: 0 5%;
            }

            .hero {
                grid-template-columns: 1fr;
                padding: 60px 7%;
            }

            .hero-image {
                min-height: 300px;
            }

            .feature-list {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {
            .navbar {
                height: 72px;
            }

            .logo {
                font-size: 13px;
            }

            .nav-links {
                gap: 8px;
            }

            .nav-links a {
                font-size: 10px;
            }

            .nav-links .login,
            .nav-links .register {
                padding: 10px;
            }

            .hero h1 {
                font-size: 38px;
            }

            footer {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">
            <div class="logo-box">e.</div>
            <span>Event Management</span>
        </div>

        <div class="nav-links">
            <a href="#fitur">Fitur</a>
            <a href="{{ route('login') }}" class="login">Login</a>
            <a href="{{ route('register') }}" class="register">Register</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">

        <div class="hero-content">
            <div class="hero-label">EVENT & WORKSHOP PLATFORM</div>

            <h1>
                Temukan Event.<br>
                Dapatkan <span>Pengalaman.</span>
            </h1>

            <p>
                Temukan berbagai event dan workshop menarik dalam satu platform.
                Daftarkan dirimu, perluas wawasan, dan dapatkan pengalaman baru
                bersama komunitas.
            </p>

            <a href="{{ route('register') }}" class="hero-button">
                Mulai Sekarang
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="hero-image">
            <div class="event-box">
                <small>DISCOVER YOUR NEXT EXPERIENCE</small>

                <h3>Belajar, Berkembang, dan Terhubung.</h3>

                <p>
                    Ikuti seminar, workshop, dan berbagai kegiatan
                    menarik yang sesuai dengan minatmu.
                </p>
            </div>
        </div>

    </section>

    <!-- FEATURES -->
    <section class="features" id="fitur">

        <h2>Semua Event dalam Satu Platform</h2>

        <p>
            Nikmati kemudahan menemukan dan mengikuti berbagai kegiatan.
        </p>

        <div class="feature-list">

            <div class="feature-card">
                <i class="bi bi-calendar-event"></i>
                <h3>Temukan Event</h3>
                <p>
                    Jelajahi berbagai pilihan event dan workshop
                    yang tersedia sesuai minatmu.
                </p>
            </div>

            <div class="feature-card">
                <i class="bi bi-ticket-perforated"></i>
                <h3>Pendaftaran Mudah</h3>
                <p>
                    Daftarkan diri dan kelola tiket event
                    melalui satu platform.
                </p>
            </div>

            <div class="feature-card">
                <i class="bi bi-people"></i>
                <h3>Perluas Relasi</h3>
                <p>
                    Dapatkan pengalaman baru dan kesempatan
                    bertemu dengan banyak orang.
                </p>
            </div>

        </div>

    </section>

    <!-- FOOTER -->
    <footer>
        <span>© {{ date('Y') }} Event Management. All rights reserved.</span>
    </footer>

</body>
</html>
