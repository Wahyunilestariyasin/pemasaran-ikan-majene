
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pembeli - Ikan Majene</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@400;500;600;700;800;900&display=swap">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Nunito Sans', sans-serif;
            background: #faf7f2;
            color: #203d49;
        }

        .login-wrapper {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* BAGIAN KIRI */
        .login-visual {
            position: relative;
            min-height: 100vh;
            background:
                linear-gradient(rgba(20, 38, 43, .12), rgba(20, 38, 43, .18)),
                url("{{ asset('images/foto-nelayan-majene.jpeg') }}") center/cover no-repeat;
            padding: 40px;
            display: flex;
            align-items: flex-end;
        }

        .brand-pill {
            position: absolute;
            top: 40px;
            left: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 17px 9px 9px;
            background: white;
            border-radius: 30px;
            text-decoration: none;
            color: #203d49;
            font-weight: 900;
            font-size: 16px;
        }

        .brand-logo {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #3b5b7a;
            color: white;
            font-size: 12px;
        }

        .visual-caption {
            width: 100%;
            max-width: 440px;
            background: #3b5b7a;
            color: white;
            padding: 35px 30px;
            border-radius: 10px;
        }

        .visual-caption h1 {
            font-size: 32px;
            line-height: 1.15;
            font-weight: 900;
            margin-bottom: 50px;
        }

        .visual-caption p {
            color: #e0e9ef;
            font-size: 15px;
            line-height: 1.6;
            margin: 0;
        }

        /* BAGIAN KANAN */
        .login-form-side {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px;
        }

        .login-card {
            width: 100%;
            max-width: 370px;
            background: white;
            border-radius: 12px;
            padding: 30px;
        }

        .login-card h2 {
            font-size: 23px;
            font-weight: 900;
            color: #203d49;
            margin-bottom: 3px;
        }

        .login-subtitle {
            font-size: 13px;
            color: #849096;
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 800;
            color: #203d49;
            margin-bottom: 7px;
        }

        .form-control {
            background: #f1f5f6;
            border: 1px solid transparent;
            border-radius: 7px;
            padding: 12px 14px;
            font-size: 14px;
            min-height: 45px;
        }

        .form-control:focus {
            background: white;
            border-color: #3b5b7a;
            box-shadow: 0 0 0 3px rgba(59, 91, 122, .1);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper .form-control {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #3b5b7a;
            font-size: 12px;
            font-weight: 800;
        }

        .forgot-link {
            display: block;
            text-align: right;
            font-size: 12px;
            font-weight: 800;
            color: #3b5b7a;
            text-decoration: none;
            margin-top: 10px;
        }

        .btn-login {
            width: 100%;
            border: none;
            background: #3b5b7a;
            color: white;
            border-radius: 7px;
            padding: 13px;
            font-size: 15px;
            font-weight: 900;
            margin-top: 27px;
        }

        .btn-login:hover {
            background: #29465f;
            color: white;
        }

        .register-text {
            text-align: center;
            font-size: 12px;
            margin-top: 17px;
            color: #46545a;
        }

        .register-text a,
        .manager-link {
            color: #3b5b7a;
            font-weight: 800;
            text-decoration: none;
        }

        .manager-area {
            border-top: 1px solid #e4e4e4;
            margin-top: 20px;
            padding-top: 15px;
            text-align: center;
        }

        .manager-link {
            font-size: 12px;
            color: #7d898e;
        }

        .manager-link:hover,
        .register-text a:hover,
        .forgot-link:hover {
            text-decoration: underline;
        }

        @media(max-width: 767px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .login-visual {
                min-height: 330px;
                padding: 20px;
            }

            .brand-pill {
                top: 20px;
                left: 20px;
            }

            .visual-caption {
                padding: 22px;
            }

            .visual-caption h1 {
                font-size: 25px;
                margin-bottom: 18px;
            }

            .visual-caption p {
                font-size: 13px;
            }

            .login-form-side {
                min-height: auto;
                padding: 30px 18px;
            }

            .login-card {
                padding: 25px 22px;
            }
        }
    </style>
</head>

<body>

    <main class="login-wrapper">

        <!-- BAGIAN FOTO -->
        <section class="login-visual">

            <a href="{{ route('home') }}" class="brand-pill">
                <span class="brand-logo">IM</span>
                <span>Ikan Majene</span>
            </a>

            <div class="visual-caption">
                <h1>Dari Laut Majene<br>Hadir untukmu</h1>
                <p>
                    Hasil tangkapan pagi dari kelompok nelayan pesisir,
                    siap diambil di titik kumpul.
                </p>
            </div>

        </section>

        <!-- BAGIAN FORM LOGIN -->
        <section class="login-form-side">

            <div class="login-card">

                <h2>Masuk sebagai Pembeli</h2>
                <p class="login-subtitle">
                    Lanjutkan untuk memesan ikan segar.
                </p>

                @if(session('success'))
                    <div class="alert alert-success py-2 small">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger py-2 small">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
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

                        <div class="password-wrapper">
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
                    <a href="{{ route('register') }}">Daftar sebagai Pembeli</a>
                </div>

                <div class="manager-area">
                    <a href="{{ route('login.pengelola') }}" class="manager-link">
                        Anda pengelola? Masuk sebagai Pengelola
                    </a>
                </div>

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
