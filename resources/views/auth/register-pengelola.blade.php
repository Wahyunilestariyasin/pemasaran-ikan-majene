
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pengelola - Ikan Majene</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])

    <style>
        body {
            background: #f1f5f6;
            font-family: Arial, sans-serif;
            color: #173943;
        }

        .top-header {
            background: #073b4c;
            color: white;
            padding: 15px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 21px;
            font-weight: 800;
        }

        .header-label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .register-wrapper {
            max-width: 650px;
            margin: 25px auto;
            padding: 0 15px;
        }

        .register-card {
            background: white;
            border-radius: 12px;
            padding: 24px 28px 17px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .04);
        }

        .page-title {
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .section-title {
            color: #1594a3;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .form-control {
            background: #f1f5f6;
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 11px 12px;
            font-size: 13px;
            color: #173943;
        }

        .form-control:focus {
            background: #f1f5f6;
            border-color: #1594a3;
            box-shadow: 0 0 0 3px rgba(21, 148, 163, .12);
        }

        .form-control::placeholder {
            color: #9aa7ac;
        }

        .form-divider {
            border: 0;
            border-top: 1px solid #dedede;
            margin: 22px 0 13px;
        }

        .helper-text {
            color: #758087;
            font-size: 11px;
            line-height: 1.4;
            margin-top: 5px;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 58px;
        }

        .btn-register {
            background: #1594a3;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 18px;
            font-size: 13px;
            font-weight: 700;
            width: 100%;
        }

        .btn-register:hover {
            background: #087d8b;
            color: white;
        }

        .login-link {
            color: #1594a3;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            display: block;
        }

        .login-link:hover {
            color: #087d8b;
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .top-header {
                padding: 14px 18px;
            }

            .register-card {
                padding: 22px 18px;
            }

            .page-title {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <header class="top-header">
        <div class="brand">Ikan Majene</div>
        <div class="header-label">PANEL PENGELOLA</div>
    </header>

    <main class="register-wrapper">

        <div class="register-card">

            <h1 class="page-title">Daftar sebagai Pengelola</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.pengelola.process') }}">
                @csrf

                <!-- DATA AKUN -->
                <div class="section-title">Data Akun</div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama lengkap</label>
                        <input
                            type="text"
                            name="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            placeholder="Nama sesuai KTP"
                            value="{{ old('nama') }}"
                            required
                        >
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input
                            type="text"
                            name="username"
                            class="form-control @error('username') is-invalid @enderror"
                            placeholder="contoh: pengelola_labuange"
                            value="{{ old('username') }}"
                            required
                        >
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input
                            type="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="nama@email.com"
                            value="{{ old('email') }}"
                            required
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Minimal 8 karakter"
                            minlength="8"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi password</label>
                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            placeholder="Ulangi password"
                            minlength="8"
                            required
                        >
                    </div>
                </div>

                <hr class="form-divider">

                <!-- DATA TITIK KUMPUL -->
                <div class="section-title">Data Titik Kumpul</div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nomor WhatsApp aktif</label>
                        <input
                            type="text"
                            name="no_whatsapp"
                            class="form-control @error('no_whatsapp') is-invalid @enderror"
                            placeholder="08xx-xxxx-xxxx"
                            value="{{ old('no_whatsapp') }}"
                            required
                        >
                        <div class="helper-text">
                            Dipakai Pembeli untuk menghubungi Anda setelah pesanan dikonfirmasi.
                        </div>
                        @error('no_whatsapp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama titik kumpul</label>
                        <input
                            type="text"
                            name="nama_titik_kumpul"
                            class="form-control @error('nama_titik_kumpul') is-invalid @enderror"
                            placeholder="contoh: Titik Kumpul Labuange"
                            value="{{ old('nama_titik_kumpul') }}"
                            required
                        >
                        @error('nama_titik_kumpul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Lokasi titik kumpul</label>
                        <textarea
                            name="lokasi"
                            class="form-control @error('lokasi') is-invalid @enderror"
                            placeholder="Alamat lengkap dan patokan lokasi titik kumpul"
                            required
                        >{{ old('lokasi') }}</textarea>
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- TOMBOL -->
                <div class="row align-items-center mt-1">
                    <div class="col-md-5 mb-2 mb-md-0">
                        <button type="submit" class="btn btn-register">
                            Kirim Pendaftaran
                        </button>
                    </div>

                    <div class="col-md-7">
                        <a href="{{ route('login.pengelola') }}" class="login-link">
                            Sudah punya akun? Masuk sebagai Pengelola
                        </a>
                    </div>
                </div>

            </form>
        </div>

    </main>

</body>
</html>
