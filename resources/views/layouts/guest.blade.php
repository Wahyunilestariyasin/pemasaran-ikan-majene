<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda') - Pemasaran Ikan Pesisir Majene</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css'])
</head>

<body class="{{ request()->routeIs('home') ? 'page-home' : '' }}">
    @include('partials.navbar')

    @if (session('success') || session('error') || $errors->any())
        <div class="container mt-3">@include('partials.alerts')</div>
    @endif

    @yield('content')

  @if (!request()->routeIs('home'))
    <footer style="background:  linear-gradient(110deg, #e1f5fb, #c5eaf7); color: black; padding: 35px 0;">
        <div class="container text-center">
            <h5 class="fw-bold">
                <i class="bi bi-water"></i> Pemasaran Ikan Pesisir Majene
            </h5>
            <p>Sistem Informasi Pemasaran Ikan Berbasis Web</p>
            <hr class="border-light">
            <small>
                &copy; {{ date('Y') }} Pemasaran Ikan Pesisir Majene.
                Seluruh hak cipta dilindungi.
            </small>
        </div>
    </footer>
  @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
