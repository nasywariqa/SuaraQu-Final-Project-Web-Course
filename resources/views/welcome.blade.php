<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Suara-Qu | Laporkan Keluhan Anda</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- CSS --}}
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #ffffff;
            color: #2f3e1f;
        }

        /* NAVBAR */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px 80px;
        }

        .logo {
            font-size: 30px;
            font-weight: 700;
            color: #5c7a2d;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #5c7a2d;
            font-weight: 500;
        }

        .auth-buttons a {
            padding: 8px 18px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 500;
        }

        .register {
            border: 1px solid #7da33d;
            color: #7da33d;
        }

        .login {
            background: linear-gradient(90deg, #6c8f3a, #9ccf5b);
            color: white;
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 80px 20px;
        }

        .hero h1 {
            font-size: 75px;
            font-weight: 900;
            line-height: 1;
            color: #5c7a2d;
            display: inline-block;
            padding: 30px 40px;
        }

        .hero p {
            margin-top: 25px;
            font-size: 20px;
            color: #5f6f52;
        }

        .hero p span {
            font-weight: 600;
            color: #4b6b2a;
        }

        .hero h1 span {
            font-weight: 700;
            color: #9ccf5b;
        }

        .cta {
            margin-top: 40px;
        }

        .cta a {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 14px 30px;
            background: linear-gradient(90deg, #5f7f2f, #9ccf5b);
            color: white;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
        }

        .cta span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 36px;
            height: 36px;
            background: rgba(255,255,255,0.25);
            border-radius: 50%;
            font-size: 18px;
        }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav>
        <div class="logo">Suara-Qu</div>

        <div class="nav-links">
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Blog</a>
            <a href="#">Service</a>
        </div>

        <div class="auth-buttons">
            <a href="{{ route('register') }}" class="register">Register</a>
            <a href="{{ route('login') }}" class="login">Login</a>
        </div>
    </nav>

    {{-- HERO SECTION --}}
    <section class="hero">
        <h1>Laporkan Keluhan<br>Anda di <span>Suara-Qu</span></h1>

        <p>
            Kami <em>Membersamai Masyarakat</em> Melalui<br>
            Platform <span>Pengaduan Praktis</span> dan <span>Terpercaya</span>
        </p>

        <div class="cta">
            <a href="{{ route('login') }}">
                Buat Aduan Pertamamu
                <span>➜</span>
            </a>
        </div>
    </section>

</body>
</html>
