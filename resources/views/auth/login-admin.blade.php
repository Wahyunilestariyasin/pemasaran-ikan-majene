
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Pemasaran Ikan Majene</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: #1e2c39;
            font-family: 'Nunito Sans', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 38px 18px 0;
        }

        .system-title {
            color: #aab8c5;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 0;
        }

        .login-wrapper {
            width: 100%;
            max-width: 356px;
            margin: auto;
            padding-bottom: 35px;
        }

        .login-card {
            background: #fff;
            border-radius: 9px;
            padding: 28px 28px 29px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, .12);
        }

        .panel-label {
            color: #45617a;
            font-size: 11px;
            font-weight: 900;
            margin-bottom: 4px;
        }

        .login-card h1 {
            font-size: 23px;
            color: #203b47;
            font-weight: 900;
            margin-bottom: 25px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 900;
            color: #263e48;
            margin-bottom: 7px;
        }

        .form-control {
            background: #f1f3f5;
            border: 1px solid transparent;
            border-radius: 6px;
            height: 43px;
            font-size: 13px;
            padding: 10px 12px;
        }

        .form-control:focus {
            background: #fff;
            border-color: #3b5b7a;
            box-shadow: 0 0 0 3px rgba(59, 91, 122, .1);
        }

        .forgot-link {
            display: block;
            text-align: right;
            margin-top: 9px;
            font-size: 11px;
            color: #3b5b7a;
            font-weight: 900;
            text-decoration: none;
        }

        .btn-admin {
            width: 100%;
            background: #3b5b7a;
            color: #fff;
            border: none;
            border-radius: 6px;
            height: 44px;
            font-size: 14px;
            font-weight: 900;
            margin-top: 26px;
        }

        .btn-admin:hover {
            background: #29465f;
            color: #fff;
        }

        .system-footer {
            width: 100%;
            min-height: 92px;
            background: #eef8fc;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #82909b;
            font-size: 12px;
            text-align: center;
            margin-top: auto;
        }

        @media(max-width: 400px) {
            .login-card {
                padding: 25px 21px;
            }
        }
    </style>
</head>

<body>

    <p class="system-title">
        Sistem Informasi Pemasaran Ikan Pesisir Majene
    </p>

    <main class="login-wrapper">
        <section class="login-card">

            <div class="panel-label">PANEL ADMIN</div>

            <h1>Masuk sebagai Admin</h1>

            @if(session('success'))
                <div class="alert alert-success small py-2">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small py-2">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.admin.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username atau email</label>
                    <input
                        type="text"
                        name="email_or_username"
                        class="form-control"
                        placeholder="Masukkan username atau email"
                        value="{{ old('email_or_username') }}"
                        required
                        autofocus
                    >
                </div>

                <div>
                    <label class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <a href="{{ route('password.request') }}" class="forgot-link">
                    Lupa password?
                </a>

                <button type="submit" class="btn btn-admin">
                    Masuk
                </button>
            </form>

        </section>
    </main>

    <footer class="system-footer">
        Sistem Informasi Pemasaran Ikan Pesisir Majene
    </footer>

</body>
</html>
