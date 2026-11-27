<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Speaker</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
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

        .navbar {
            height: 75px;
            background: white;
            padding: 0 38px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ececec;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 19px;
            font-weight: 800;
            line-height: 1.1;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            background: #111312;
            color: #3ccf6e;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .btn-back {
            background: white;
            color: #1b9c4b;
            border: 1px solid #e5e8e5;
            padding: 9px 15px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
        }

        .btn-back:hover {
            background: #e8f8ee;
        }

        .main {
            max-width: 1000px;
            margin: 0 auto;
            padding: 38px 25px;
            min-height: calc(100vh - 130px);
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 26px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .page-heading p {
            color: #8d918e;
            font-size: 12px;
        }

        .detail-card {
            background: white;
            border: 1px solid #ececec;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .speaker-header {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 23px;
            border-bottom: 1px solid #ececec;
            margin-bottom: 23px;
        }

        .avatar {
            width: 55px;
            height: 55px;
            background: #e8f8ee;
            color: #1b9c4b;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 800;
        }

        .speaker-header h2 {
            font-size: 17px;
            margin-bottom: 6px;
        }

        .speaker-header p {
            font-size: 11px;
            color: #8d918e;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .detail-item {
            padding: 15px;
            background: #fafbfa;
            border-radius: 8px;
        }

        .detail-item label {
            display: block;
            font-size: 10px;
            color: #8d918e;
            font-weight: 700;
            margin-bottom: 9px;
            text-transform: uppercase;
        }

        .detail-item p {
            font-size: 12px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .portfolio {
            color: #1b9c4b;
            text-decoration: none;
        }

        .portfolio:hover {
            text-decoration: underline;
        }

        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 28px;
        }

        .btn-edit {
            background: #3ccf6e;
            color: #111312;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
        }

        .btn-edit:hover {
            background: #1b9c4b;
            color: white;
        }

        footer {
            text-align: center;
            color: #8d918e;
            font-size: 11px;
            padding: 20px;
        }

        @media(max-width: 600px) {
            .navbar {
                padding: 0 16px;
            }

            .main {
                padding: 25px 15px;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .detail-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="brand">
            <div class="brand-icon">e.</div>
            <span>Event<br>Management</span>
        </div>

        <a href="{{ route('speakers.index') }}" class="btn-back">
            Kembali ke Data Speaker
        </a>
    </nav>

    <main class="main">

        <div class="page-heading">
            <h1>Detail Speaker</h1>
            <p>Informasi lengkap narasumber yang terdaftar.</p>
        </div>

        <div class="detail-card">

            <div class="speaker-header">
                <div class="avatar">
                    {{ strtoupper(substr($speaker->nama, 0, 1)) }}
                </div>

                <div>
                    <h2>{{ $speaker->nama }}</h2>
                    <p>Informasi profil narasumber</p>
                </div>
            </div>

            <div class="detail-grid">

                <div class="detail-item">
                    <label>Nama Speaker</label>
                    <p>{{ $speaker->nama }}</p>
                </div>

                <div class="detail-item">
                    <label>Email</label>
                    <p>{{ $speaker->email }}</p>
                </div>

                <div class="detail-item">
                    <label>Nomor Telepon</label>
                    <p>{{ $speaker->telepon ?? '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Keahlian</label>
                    <p>{{ $speaker->keahlian }}</p>
                </div>

                <div class="detail-item">
                    <label>Institusi</label>
                    <p>{{ $speaker->institusi ?? '-' }}</p>
                </div>

                <div class="detail-item">
                    <label>Portofolio</label>

                    @if($speaker->portofolio)
                        <p>
                            <a href="{{ $speaker->portofolio }}"
                               target="_blank"
                               class="portfolio">
                                Lihat Portofolio
                            </a>
                        </p>
                    @else
                        <p>-</p>
                    @endif
                </div>

            </div>

            <div class="action-buttons">
                <a href="{{ route('speakers.edit', $speaker->id) }}"
                   class="btn-edit">
                    Edit Speaker
                </a>
            </div>

        </div>

    </main>

    <footer>
        Sistem Pengelolaan Event dan Workshop
    </footer>

</body>
</html>
