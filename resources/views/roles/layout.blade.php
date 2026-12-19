<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Panel') - Ikan Majene</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    @stack('styles')
</head>

<body class="bg-light @yield('body_class')">

    @if (request()->routeIs('admin.*') || (auth()->check() && auth()->user()->role === 'admin'))

        <div class="pengelola-layout">
            @include('partials.sidebar-admin')
            <main class="pengelola-content">
                @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
                @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
                @if ($errors->any())
                    <div class="alert alert-danger">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
                @endif
                @yield('content')
            </main>
        </div>

    @elseif (request()->routeIs('pengelola.*')||
        (auth()->check() && auth()->user()->role === 'pengelola')
    )

        <div class="pengelola-layout">

            @include('partials.sidebar-pengelola')

            <main class="pengelola-content">

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('content')

            </main>

        </div>

    @else

        @if (request()->routeIs('pembeli.*', 'ikan.show', 'profile.*') && auth()->check() && auth()->user()->role === 'pembeli')
            @include('partials.navbar-pembeli')
        @else
            @include('partials.navbar')
        @endif

        <main class="container py-4">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @yield('content')

        </main>

    @endif

    <style>
        .pengelola-layout {
            display: flex;
            min-height: 100vh;
            background: #faf7f1;
        }

        .pengelola-content {
            flex: 1;
            min-width: 0;
            padding: 38px 40px;
        }

        @media(max-width: 850px) {
            .pengelola-layout {
                flex-direction: column;
            }

            .pengelola-content {
                padding: 24px 18px;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')

    @if (request()->routeIs('pengelola.pesanan.index', 'pembeli.pesanan.index'))
        <script>
            setInterval(() => {
                if (!document.hidden) {
                    window.location.reload();
                }
            }, 30000);
        </script>
    @endif

</body>
</html>