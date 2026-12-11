<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pengelola - Pemasaran Ikan Majene</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>

<body class="bg-light">
    <main class="container py-5">
        <div class="card shadow-sm mx-auto" style="max-width:650px">
            <div class="card-body p-4">
                <h3 class="text-center">Pendaftaran Pengelola</h3>
                <p class="text-muted text-center">Akun akan aktif setelah disetujui Admin.</p>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $e)
                            <div>{{ $e }}</div>
                        @endforeach
                    </div>
                @endif
                <form method="POST" action="{{ route('register.pengelola.process') }}">
                    @csrf
                    @foreach (['nama' => 'Nama lengkap', 'username' => 'Username', 'email' => 'Email', 'no_whatsapp' => 'Nomor WhatsApp', 'nama_titik_kumpul' => 'Nama titik kumpul', 'lokasi' => 'Lokasi'] as $name => $label)
                        <div class="mb-3"><label class="form-label">{{ $label }}</label><input
                                class="form-control @error($name)is-invalid @enderror" name="{{ $name }}"
                                value="{{ old($name) }}"
                                @if ($name === 'email') type="email"@else type="text" @endif required>
                            @error($name)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endforeach
                    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password"
                            class="form-control" minlength="8" required></div>
                    <div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password"
                            name="password_confirmation" class="form-control" required></div><button
                        class="btn btn-primary w-100">Daftar sebagai Pengelola</button>
                </form>
                <p class="text-center mt-3 mb-0"><a href="{{ route('register') }}">Daftar sebagai Pembeli</a> · <a
                        href="{{ route('login') }}">Login</a></p>
            </div>
        </div>
    </main>
</body>

</html>
