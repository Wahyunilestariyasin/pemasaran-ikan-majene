<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa Kata Sandi - Pemasaran Ikan Majene</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>

<body class="bg-light">
    <div class="container py-5 container-narrow">
        <div class="card card-body">
            <h3>Lupa Kata Sandi</h3>
            <p>Masukkan email terdaftar untuk menerima tautan pengaturan ulang kata sandi.</p>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control mb-3" value="{{ old('email') }}" required>
                <button class="btn btn-primary">Kirim Tautan Reset</button>
            </form>
            <a class="mt-3" href="{{ route('login') }}">Kembali ke login</a>
        </div>
    </div>
</body>

</html>
