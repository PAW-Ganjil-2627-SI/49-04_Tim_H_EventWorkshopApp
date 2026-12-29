<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Speaker</title>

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
            max-width: 850px;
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
            font-size: 12px;
            color: #8d918e;
        }

        .form-card {
            background: white;
            border: 1px solid #ececec;
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
        }

        .form-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .form-description {
            color: #8d918e;
            font-size: 11px;
            margin-bottom: 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 19px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-size: 11px;
            font-weight: 700;
            color: #444944;
        }

        input {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #e5e8e5;
            border-radius: 7px;
            font-family: inherit;
            font-size: 11px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #3ccf6e;
            box-shadow: 0 0 0 3px rgba(60,207,110,0.12);
        }

        .error {
            color: #dc3545;
            font-size: 10px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 27px;
            padding-top: 20px;
            border-top: 1px solid #ececec;
        }

        .btn-cancel {
            background: #f5f6f5;
            color: #555d57;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
        }

        .btn-save {
            background: #3ccf6e;
            color: #111312;
            border: none;
            padding: 11px 19px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-save:hover {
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

            .form-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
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
            <h1>Edit Speaker</h1>
            <p>Perbarui informasi profil narasumber.</p>
        </div>

        <div class="form-card">

            <h3 class="form-title">Informasi Speaker</h3>
            <p class="form-description">
                Silakan perbarui data speaker pada formulir berikut.
            </p>

            <form action="{{ route('speakers.update', $speaker->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Speaker</label>
                        <input type="text"
                               name="nama"
                               value="{{ old('nama', $speaker->nama) }}"
                               required>
                        @error('nama')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email"
                               name="email"
                               value="{{ old('email', $speaker->email) }}"
                               required>
                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <input type="text"
                               name="telepon"
                               value="{{ old('telepon', $speaker->telepon) }}">
                        @error('telepon')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Keahlian</label>
                        <input type="text"
                               name="keahlian"
                               value="{{ old('keahlian', $speaker->keahlian) }}"
                               required>
                        @error('keahlian')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Institusi</label>
                        <input type="text"
                               name="institusi"
                               value="{{ old('institusi', $speaker->institusi) }}">
                        @error('institusi')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">-*
                        <label>Link Portofolio</label>
                        <input type="url"
                               name="portofolio"
                               value="{{ old('portofolio', $speaker->portofolio) }}"
                               placeholder="https://example.com">
                        @error('portofolio')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

                <div class="form-actions">

                    <a href="{{ route('speakers.index') }}"
                       class="btn-cancel">
                        Batal
                    </a>

                    <button type="submit" class="btn-save">
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </main>

    <footer>
        Sistem Pengelolaan Event dan Workshop
    </footer>

</body>
</html>
