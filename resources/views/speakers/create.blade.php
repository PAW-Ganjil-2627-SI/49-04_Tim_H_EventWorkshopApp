<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Speaker</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f6f5;
            margin: 0;
            padding: 30px;
            color: #111312;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 700px;
            margin: auto;
        }

        h1 {
            margin-top: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .btn-save {
            background: #3ccf6e;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-back {
            color: #555;
            text-decoration: none;
            margin-left: 10px;
        }

        .error {
            color: red;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Tambah Speaker</h1>
        <p>Masukkan informasi narasumber baru.</p>

        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('speakers.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Speaker</label>
                <input type="text" name="nama"
                       value="{{ old('nama') }}" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="telepon"
                       value="{{ old('telepon') }}">
            </div>

            <div class="form-group">
                <label>Keahlian</label>
                <input type="text" name="keahlian"
                       value="{{ old('keahlian') }}" required>
            </div>

            <div class="form-group">
                <label>Institusi</label>
                <input type="text" name="institusi"
                       value="{{ old('institusi') }}">
            </div>

            <div class="form-group">
                <label>Link Portofolio</label>
                <input type="text" name="portofolio"
                       value="{{ old('portofolio') }}">
            </div>

            <button type="submit" class="btn-save">
                Simpan Speaker
            </button>

            <a href="{{ route('speakers.index') }}" class="btn-back">
                Kembali
            </a>
        </form>

    </div>

</body>
</html>
