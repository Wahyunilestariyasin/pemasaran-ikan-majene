<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pemasaran Ikan Pesisir Majene</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>

<body class="page-login">

    <div class="login-card">

        <div class="text-center mb-4">
            <h3 class="brand">Pemasaran Ikan</h3>
            <p class="text-muted">Pesisir Majene</p>
            <h5 class="mt-4">Masuk ke Akun</h5>
            <small class="text-muted">
                Silakan masuk untuk menggunakan sistem
            </small>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email atau Username</label>
                <input type="text" name="email_or_username" class="form-control"
                    placeholder="Masukkan email atau username" value="{{ old('email_or_username') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Login
            </button>
        </form>
        <div class="text-center mt-3"><a href="{{ route('password.request') }}">Lupa password?</a></div>

        <div class="text-center mt-4">
            <small>
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="text-decoration-none">
                    Daftar sekarang
                </a>
            </small>
        </div>

    </div>

</body>

</html>
