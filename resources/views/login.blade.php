<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Inicio de Sesión | Grupo Morami</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/adminlte.min.css">

    <style>
        :root {
            --morami-primary: #054270;
            --morami-primary-dark: #032642;
            --morami-accent: #0E0570;
            --morami-accent-hover: #C0BBFC;
            --morami-highlight: #93c5fd;
            --morami-surface: rgba(255, 255, 255, 0.96);
            --morami-text: #0f172a;
            --morami-muted: #64748b;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body.login-page {
            position: relative;
            min-height: 100vh;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background:
                radial-gradient(circle at 15% 20%, rgba(147, 197, 253, 0.22), transparent 45%),
                radial-gradient(circle at 85% 80%, rgba(192, 187, 252, 0.18), transparent 45%),
                linear-gradient(135deg, var(--morami-primary-dark) 0%, var(--morami-primary) 55%, var(--morami-accent) 130%);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
        }

        .morami-bg-layer {
            position: fixed;
            inset: 0;
            background-image: var(--morami-bg-image, none);
            background-size: cover;
            background-position: center;
            filter: blur(8px) brightness(0.65);
            transform: scale(1.06);
            z-index: 0;
            pointer-events: none;
        }

        .morami-bg-overlay {
            position: fixed;
            inset: 0;
            background: linear-gradient(
                135deg,
                rgba(5, 15, 55, 0.55) 0%,
                rgba(5, 66, 112, 0.45) 60%,
                rgba(14, 5, 112, 0.50) 100%
            );
            z-index: 1;
            pointer-events: none;
        }

        .login-box {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 420px;
            padding: 16px;
            margin: 0;
        }

        .login-logo {
            margin-bottom: 18px;
            text-align: center;
        }

        .login-logo a {
            color: #ffffff;
            font-size: 1.65rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            text-shadow: 0 4px 18px rgba(0, 0, 0, 0.35);
            text-decoration: none;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .morami-logo-img {
            width: 92px;
            height: 92px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid rgba(255, 255, 255, 0.85);
            background-color: #ffffff;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.35);
            transition: transform 0.25s ease;
        }

        .login-logo a:hover .morami-logo-img {
            transform: scale(1.04);
        }

        .morami-login-card {
            border: 1px solid rgba(255, 255, 255, 0.45);
            border-radius: 20px;
            background: var(--morami-surface);
            box-shadow: 0 24px 55px rgba(2, 6, 23, 0.38);
            overflow: hidden;
        }

        .morami-login-card .login-card-body {
            background: transparent;
            border-radius: 20px;
            padding: 32px 28px 28px;
            color: var(--morami-text);
        }

        .login-box-msg {
            padding: 0 0 22px;
            font-size: 0.92rem;
            font-weight: 400;
            color: var(--morami-muted);
            text-align: center;
        }

        .morami-field-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .morami-login-card .input-group .form-control {
            height: 46px;
            border-radius: 11px 0 0 11px;
            border: 1px solid #cbd5e1;
            border-right: none;
            font-size: 0.92rem;
            color: var(--morami-text);
            background-color: #f8fafc;
            padding-left: 14px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .morami-login-card .input-group .form-control:focus {
            background-color: #ffffff;
            border-color: var(--morami-primary);
            box-shadow: none;
        }

        .morami-login-card .input-group-text {
            border-radius: 0 11px 11px 0;
            border: 1px solid #cbd5e1;
            border-left: none;
            background-color: #f8fafc;
            color: var(--morami-primary);
            padding: 0 15px;
            transition: border-color 0.2s ease, color 0.2s ease, background-color 0.2s ease;
        }

        .morami-login-card .input-group:focus-within .form-control,
        .morami-login-card .input-group:focus-within .input-group-text {
            border-color: var(--morami-primary);
            background-color: #ffffff;
        }

        .morami-login-card .input-group:focus-within .input-group-text {
            color: var(--morami-accent);
        }

        .morami-btn-login {
            height: 45px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--morami-primary) 0%, var(--morami-accent) 135%);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.02em;
            box-shadow: 0 10px 22px rgba(14, 5, 112, 0.28);
            transition: transform 0.15s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .morami-btn-login:hover {
            color: #ffffff;
            filter: brightness(1.07);
            transform: translateY(-1px);
            box-shadow: 0 14px 26px rgba(14, 5, 112, 0.36);
        }

        .morami-btn-login:active {
            transform: translateY(0);
        }

        .morami-footer-note {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 0.78rem;
            color: #94a3b8;
        }

        .alert {
            border-radius: 11px;
            font-size: 0.85rem;
            padding: 10px 14px;
        }
    </style>
</head>

<body class="hold-transition login-page">
<div class="morami-bg-layer"></div>
<div class="morami-bg-overlay"></div>

<div class="login-box">

    <div class="login-logo">
        <a href="{{ url('/login') }}">
            <img src="dist/img/iconoMorami.png" alt="Logo Grupo Morami" class="morami-logo-img">
            <b>Grupo Morami</b>
        </a>
    </div>

    <div class="card morami-login-card">
        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Ingresa tus credenciales para acceder al sistema
            </p>

            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle mr-1"></i> Revisa que hayas escrito el usuario y la contraseña.
                </div>
            @endif

            <form action="{{ route('login.autenticar') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label for="usuario" class="morami-field-label">Usuario</label>
                    <div class="input-group">
                        <input
                            id="usuario"
                            type="text"
                            name="usuario"
                            class="form-control"
                            placeholder="Nombre de usuario"
                            value="{{ old('usuario') }}"
                            required
                            autofocus>

                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="contrasenia" class="morami-field-label">Contraseña</label>
                    <div class="input-group">
                        <input
                            id="contrasenia"
                            type="password"
                            name="contrasenia"
                            class="form-control"
                            placeholder="Contraseña"
                            required>

                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <button
                            type="submit"
                            class="btn btn-block morami-btn-login">
                            <i class="fas fa-sign-in-alt mr-1"></i> Acceder
                        </button>
                    </div>
                </div>

            </form>

            <div class="morami-footer-note">
                © {{ date('Y') }} Grupo Morami
            </div>
        </div>
    </div>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>

</body>
</html>