<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Suara-Qu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 420px;
            text-align: center;
        }

        .login-card h1 {
            color: #5c7a2d;
            font-size: 40px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #5c7a2d;
            font-size: 14px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1.5px solid #6f8f3b;
            outline: none;
            font-size: 14px;
        }

        .form-group input:focus {
            border-color: #9ccf5b;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: #5c7a2d;
            margin-bottom: 20px;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            color: white;
            cursor: pointer;
            background: linear-gradient(90deg, #5f7f2f, #b8e986, #5f7f2f);
        }

        .links {
            margin-top: 22px;
            font-size: 14px;
            color: #5c7a2d;
        }

        .links a {
            color: #5c7a2d;
            font-weight: 600;
            text-decoration: none;
        }

        .links a:hover {
            text-decoration: underline;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 4px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h1>Login</h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Username / Email --}}
            <div class="form-group">
                <label>Username</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            {{-- Remember --}}
            <div class="remember">
                <input type="checkbox" name="remember">
                <label>Remember me</label>
            </div>

            <button class="btn-login" type="submit">
                Login
            </button>
        </form>

        <div class="links">
            <p>
                <a href="{{ route('password.request') }}">Lupa Password</a>
            </p>
            <p style="margin-top: 8px;">
                Belum Punya Akun?
                <a href="{{ route('register') }}">Register</a>
            </p>
        </div>
    </div>

</body>
</html>
