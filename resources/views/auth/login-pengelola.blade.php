
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengelola - Ikan Majene</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Nunito Sans', sans-serif;
            background: #104653;
            color: #203d49;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 18px;
            overflow-x: hidden;
            position: relative;
        }

        /* Aksen lingkaran pada latar */
        body::before,
        body::after {
            content: "";
            position: fixed;
            border-radius: 50%;
            background: rgba(0, 30, 40, .12);
            pointer-events: none;
        }

        body::before {
            width: 500px;
            height: 500px;
            top: -150px;
            left: -145px;
        }

        body::after {
            width: 480px;
            height: 480px;
            bottom: -260px;
            right: -100px;
        }

        .login-container {
            width: 100%;
            max-width: 428px;
            position: relative;
            z-index: 1;
        }

        .panel-heading {
            text-align: center;
            color: #b9d7dc;
            margin-bottom: 18px;
        }

        .panel-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #1596a5;
            color: white;
            display: grid;
            place-items: center;
            font-size: 22px;
            margin: 0 auto 10px;
        }

        .panel-heading small {
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .5px;
        }

        .login-card {
            background: #fff;
            border-radius: 11px;
            padding: 30px 33px 65px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, .10);
        }

        .login-card h1 {
            font-size: 24px;
            font-weight: 900;
            margin-bottom: 3px;
            color: #203d49;
        }

        .subtitle {
            color: #849096;
            font-size: 13px;
            margin-bottom: 24px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 7px;
        }

        .form-control {
            background: #f1f5f6;
            border: 1px solid transparent;
            border-radius: 7px;
            padding: 12px 14px;
            min-height: 45px;
            font-size: 14px;
        }

        .form-control:focus {
            background: white;
            border-color: #1596a5;
            box-shadow: 0 0 0 3px rgba(21, 150, 165, .1);
        }

        .password-wrap { position: relative; }

        .password-wrap .form-control { padding-right: 65px; }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: #1596a5;
            font-size: 12px;
            font-weight: 900;
        }

        .forgot-link {
            display: block;
            text-align: right;
            color: #1596a5;
            font-size: 12px;
            font-weight: 900;
            text-decoration: none;
            margin-top: 10px;
        }

        .btn-login {
            width: 100%;
            margin-top: 27px;
            padding: 12px;
            background: #1596a5;
            color: white;
            border: 0;
            border-radius: 7px;
            font-size: 15px;
            font-weight: 900;
        }

        .btn-login:hover {
            background: #087b89;
            color: white;
        }

        .register-text {
            text-align: center;
            font-size: 12px;
            margin-top: 17px;
            color: #46545a;
        }

        .register-text a {
            color: #203d49;
            font-weight: 900;
            text-decoration: none;
        }

        .buyer-area {
            border-top: 1px solid #e4e4e4;
            margin-top: 20px;
            padding-top: 14px;
            text-align: center;
        }

        .buyer-area a {
            color: #849096;
            font-size: 12px;
            text-decoration: none;
        }

        .buyer-area a:hover,
        .register-text a:hover,
        .forgot-link:hover {
            text-decoration: underline;
        }

        @media(max-width: 480px) {
            .login-card {
                padding: 27px 22px 40px;
            }

            .login-card h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <main class="login-container">

        <div class="panel-heading">
            <div class="panel-icon">
                <i class="bi bi-shop"></i>
            </div>
            <small>PANEL PENGELOLA</small>
        </div>

        <section class="login-card">

            <h1>Masuk sebagai Pengelola</h1>
            <p class="subtitle">
                Kelola data ikan, stok, dan pesanan kelompok nelayan.
            </p>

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

            <form action="{{ route('login.pengelola.process') }}" method="POST">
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

                    <div class="password-wrap">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required
                        >

                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            Tampil
                        </button>
                    </div>
                </div>

                <a href="{{ route('password.request') }}" class="forgot-link">
                    Lupa password?
                </a>

                <button type="submit" class="btn btn-login">
                    Masuk
                </button>
            </form>

            <div class="register-text">
                Belum punya akun?
                <a href="{{ route('register.pengelola') }}">Daftar sebagai Pengelola</a>
            </div>

            <div class="buyer-area">
                <a href="{{ route('login') }}">
                    Anda pembeli? Masuk sebagai Pembeli
                </a>
            </div>

        </section>

    </main>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.querySelector('.toggle-password');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Sembunyi';
            } else {
                password.type = 'password';
                button.textContent = 'Tampil';
            }
        }
    </script>

</body>
</html>
