<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Pemasaran Ikan Pesisir Majene</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>

<body class="page-register">

    <div class="register-card">

        <div class="text-center mb-4">
            <h3 class="brand">Pemasaran Ikan</h3>
            <p class="text-muted">Pesisir Majene</p>
            <h5>Buat Akun Baru</h5>
            <small class="text-muted">Silakan lengkapi data untuk mendaftar</small>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap"
                    value="{{ old('nama') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Buat username"
                    value="{{ old('username') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan email"
                    value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="no_whatsapp" class="form-label">Nomor WhatsApp</label>
                <input type="tel" id="no_whatsapp" name="no_whatsapp"
                    class="form-control @error('no_whatsapp') is-invalid @enderror" placeholder="Contoh: 081234567890"
                    value="{{ old('no_whatsapp') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    maxlength="15" required>

                @error('no_whatsapp')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>



            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control"
                    placeholder="Masukkan ulang password" required>
            </div>

            <button type="submit" class="btn btn-register w-100">
                Daftar
            </button>
        </form>

        <div class="text-center mt-4">
            <small>
                Sudah memiliki akun?
                <a href="{{ route('login') }}">Login sekarang</a>
            </small>
        </div>

    </div>

    <div class="text-center mt-2"><small>Ingin mendaftar sebagai Pengelola? <a
                href="{{ route('register.pengelola') }}">Daftar Pengelola</a></small></div>
</body>

</html>
