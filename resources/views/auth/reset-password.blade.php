<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>

<body class="bg-light">
    <div class="container py-5 container-narrow">
        <div class="card card-body">
            <h3>Reset Password</h3>
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('password.update') }}">@csrf<input type="hidden" name="token"
                    value="{{ $token }}"><label class="form-label">Email</label><input type="email"
                    name="email" class="form-control mb-3" value="{{ old('email', $email) }}" required><label
                    class="form-label">Password baru</label><input type="password" name="password"
                    class="form-control mb-3" required><label class="form-label">Konfirmasi password</label><input
                    type="password" name="password_confirmation" class="form-control mb-3" required><button
                    class="btn btn-primary">Simpan Password Baru</button></form>
        </div>
    </div>
</body>

</html>
