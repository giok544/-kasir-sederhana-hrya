<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AdminLTE 3 | Log in (v2)</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="/vendor/admin/plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="/vendor/admin/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="/vendor/admin/dist/css/adminlte.min.css">
    <!-- Custom style untuk halaman login -->
    <link rel="stylesheet" href="/css/custom.css">
    <style>
        /* ============================================================
           LOGIN PAGE — Tema biru modern & menarik
           ============================================================ */
        body.hold-transition.login-page {
            background:
                linear-gradient(135deg, rgba(59, 130, 246, 0.12) 0%, rgba(99, 102, 241, 0.10) 50%, rgba(6, 182, 212, 0.12) 100%),
                #f8fafc;
            background-attachment: fixed;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
            margin: 6% auto;
            padding: 0 1.5rem;
        }

        .login-box .card {
            border: none !important;
            border-radius: 24px !important;
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(16px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12) !important;
            overflow: hidden;
            animation: lively-fade-in-up 0.8s ease-out both;
        }

        .login-box .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 8px;
            height: 100%;
            background: linear-gradient(180deg, var(--lively-blue) 0%, var(--lively-indigo) 100%);
        }

        .login-box .card-header {
            background: transparent !important;
            border-bottom: none !important;
            padding: 2.5rem 2rem 1.5rem !important;
            text-align: center;
        }

        .login-box .card-header .h1 {
            color: var(--lively-dark) !important;
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 2.1rem;
            margin: 0;
        }

        .login-box .card-header .h1 b {
            color: var(--lively-blue);
        }

        .login-box .login-box-msg {
            color: var(--lively-dark);
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 1.75rem;
            letter-spacing: 0.2px;
        }

        .login-box .input-group {
            border-radius: 14px;
            overflow: hidden;
            background: #fff;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
            margin-bottom: 1.25rem;
        }

        .login-box .input-group:focus-within {
            border-color: var(--lively-blue);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15);
            transform: translateY(-2px);
        }

        .login-box .input-group-text {
            background: #f8fafc;
            border: none;
            color: var(--lively-blue);
            font-size: 1.1rem;
            border-right: 1px solid #e2e8f0;
            width: 52px;
            display: grid;
            place-items: center;
        }

        .login-box .form-control {
            border: none;
            box-shadow: none;
            font-size: 0.95rem;
            color: var(--lively-dark);
        }

        .login-box .form-control::placeholder {
            color: #94a3b8;
        }

        .login-box .form-control:focus {
            outline: none;
            box-shadow: none;
        }

        .login-box .invalid-feedback {
            color: #ef4444;
            font-size: 0.8rem;
            margin-top: 0.35rem;
        }

        .login-box .is-invalid {
            border-color: #ef4444 !important;
        }

        .login-box .btn {
            width: 100%;
            border-radius: 14px !important;
            font-weight: 700 !important;
            font-size: 1rem !important;
            padding: 0.95rem !important;
            background: linear-gradient(135deg, var(--lively-blue) 0%, var(--lively-indigo) 100%) !important;
            border: none !important;
            color: #fff !important;
            box-shadow: 0 8px 20px var(--lively-glow) !important;
            transition: all 0.3s ease !important;
            margin-top: 0.5rem;
        }

        .login-box .btn:hover {
            background: linear-gradient(135deg, var(--lively-blue-dark) 0%, var(--lively-indigo-dark) 100%) !important;
            color: #fff !important;
            transform: translateY(-3px);
            box-shadow: 0 14px 28px var(--lively-glow) !important;
        }

        .login-box .btn:active {
            transform: scale(0.97);
        }

        .login-box .alert {
            border: none !important;
            border-radius: 14px !important;
            padding: 1rem 1.25rem !important;
            font-size: 0.9rem;
            margin-bottom: 1.5rem !important;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
        }

        .login-box .alert-danger {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%) !important;
            color: #991b1b !important;
        }

        .login-footer {
            text-align: center;
            margin-top: 1.75rem;
            color: #64748b;
            font-size: 0.85rem;
        }

        .login-footer a {
            color: var(--lively-blue);
            text-decoration: none;
            font-weight: 700;
        }

        .login-footer a:hover {
            text-decoration: underline;
            color: var(--lively-indigo);
        }

        @keyframes lively-fade-in-up {
            from { opacity: 0; transform: translateY(22px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <!-- /.login-logo -->
        <div class="card card-outline card-primary">
            <div class="card-header text-center">
                <a href="/" class="h1"><b>Admin</b>LTE</a>
            </div>
            <div class="card-body">
                <p class="login-box-msg">Masuk untuk memulai sesi</p>
                @if (session()->has('loginError'))
                    <div class="alert alert-danger">{{ session('loginError') }}</div>
                @endif

                <form action="/login/do" method="post">
                    @csrf
                    <div class="input-group mb-3">
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" placeholder="Email">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                        @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>
                    <div class="input-group mb-3">
                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Password">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>

                        @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror

                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                </form>

                <div class="login-footer">
                    &copy; <span id="year"></span> AdminLTE • <a href="/">Kembali ke Beranda</a>
                </div>

            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
    <!-- /.login-box -->

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>

    <!-- jQuery -->
    <script src="/vendor/admin/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="/vendor/admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="/vendor/admin/dist/js/adminlte.min.js"></script>
</body>
</html>