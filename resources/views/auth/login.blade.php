<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Inventaris Aset KosManage</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            padding: 20px;
        }
        .page-title {
            color: #ffffff;
            font-size: 1.75rem;
            font-weight: 700;
            margin-bottom: 18px;
            text-align: center;
        }
        .login-card {
            width: 100%;
            max-width: 390px;
            background: #ffffff;
            border-radius: 12px;
            padding: 26px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.22);
        }
        .form-group { margin-bottom: 16px; }
        label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 6px;
        }
        input, select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            color: #0f172a;
            background: #ffffff;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .btn-submit {
            width: 100%;
            padding: 11px 16px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: #ffffff;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-submit:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <h1 class="page-title">Inventaris Aset Kos</h1>

    <div class="login-card">
        <form action="/login" method="POST">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <input type="text" id="role" name="role" value="{{ old('role') }}" placeholder="admin">
            </div>

            <button type="submit" class="btn-submit">Lanjut</button>
        </form>
    </div>
</body>
</html>