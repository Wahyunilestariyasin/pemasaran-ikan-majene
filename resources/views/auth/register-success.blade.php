
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akun Berhasil Dibuat - Ikan Majene</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>

<body class="register-success-page">

    <div class="success-brand">Ikan Majene</div>

    <main class="success-card">

        <div class="success-icon">
            ✓
        </div>

        <h1>Akun berhasil dibuat</h1>

        <p>
            Selamat datang, {{ $namaPembeli }}.
            Sekarang Anda bisa masuk dan mulai memesan ikan segar.
        </p>

        <a href="{{ route('login') }}" class="success-button">
            Masuk Sekarang
        </a>

    </main>

</body>
</html>
