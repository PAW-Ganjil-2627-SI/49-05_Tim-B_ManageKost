<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KosManage</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background: #F6F5F1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #18181B;
        }

        .login-card {
            background: #FFFFFF;
            width: 100%;
            max-width: 440px;
            padding: 38px;
            border: 2px solid #18181B;
            border-radius: 12px;
            box-shadow: 7px 7px 0 #18181B;
        }

        .brand-mark {
            width: 52px;
            height: 52px;
            background: #FACC15;
            border: 2px solid #18181B;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            font-weight: 800;
            margin: 0 auto 18px;
        }

        .login-title {
            font-size: 27px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 7px;
        }

        .login-subtitle {
            text-align: center;
            color: #71717A;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .form-control {
            border: 2px solid #18181B;
            border-radius: 7px;
            padding: 12px;
            font-size: 14px;
            box-shadow: none !important;
        }

        .form-control:focus {
            border-color: #18181B;
            background: #FFFEF5;
        }

        .form-check-input {
            border: 2px solid #18181B;
        }

        .form-check-input:checked {
            background-color: #18181B;
            border-color: #18181B;
        }

        .btn-login {
            width: 100%;
            background: #FACC15;
            color: #18181B;
            border: 2px solid #18181B;
            border-radius: 7px;
            padding: 12px;
            font-weight: 800;
            box-shadow: 4px 4px 0 #18181B;
            transition: 0.15s;
        }

        .btn-login:hover {
            background: #EAB308;
            color: #18181B;
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0 #18181B;
        }

        .alert {
            border: 2px solid #18181B;
            border-radius: 7px;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="brand-mark">K</div>

        <h2 class="login-title">Selamat Datang!</h2>

        <p class="login-subtitle">
            Silakan masuk ke sistem manajemen kos
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.proses') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input
                    type="text"
                    class="form-control"
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <div class="form-check mb-4">
                <input
                    class="form-check-input"
                    type="checkbox"
                    id="remember"
                    name="remember"
                >
                <label class="form-check-label" for="remember">
                    Ingat saya
                </label>
            </div>

            <button type="submit" class="btn btn-login">
                Masuk ke KosManage
            </button>
        </form>

    </div>

</body>
</html>
