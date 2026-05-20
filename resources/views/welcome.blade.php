<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eca Culinary App - Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #8A6B4E;
            --primary-dark: #7A5B3E;
            --bg-color: #F8F5F2; 
            --card-bg: #FFFFFF;
            --text-main: #333333;
            --text-muted: #887A6E;
            --input-bg: #F5EFE6;
            --input-placeholder: #A89E92;
            --demo-bg: #EBDCD0;
            --demo-text: #6E5A4A;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: var(--text-main);
            padding: 20px;
        }

        .login-wrapper {
            display: flex;
            background-color: var(--card-bg);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            min-height: 550px;
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
        }

        /* Decorative circle */
        .login-left::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .login-left::before {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -30px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.04);
            border-radius: 50%;
        }

        .brand-content {
            position: relative;
            z-index: 2;
        }

        .logo-large {
            background-color: rgba(255, 255, 255, 0.2);
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
            backdrop-filter: blur(5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        .welcome-text {
            font-size: 18px;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .brand-title {
            font-size: 38px;
            font-weight: 700;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        .brand-desc {
            font-size: 16px;
            opacity: 0.85;
            line-height: 1.6;
            max-width: 90%;
        }

        .login-right {
            flex: 1;
            padding: 50px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: var(--card-bg);
            max-width: 450px;
        }

        .login-header {
            margin-bottom: 32px;
            text-align: left;
        }

        .login-title {
            font-size: 26px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .login-subtitle {
            font-size: 15px;
            color: var(--text-muted);
        }

        .form-group {
            text-align: left;
            margin-bottom: 22px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .form-control {
            width: 100%;
            background-color: var(--input-bg);
            border: 2px solid transparent;
            border-radius: 10px;
            padding: 15px 16px;
            font-size: 15px;
            color: var(--text-main);
            transition: all 0.2s ease;
        }

        .form-control::placeholder {
            color: var(--input-placeholder);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(138, 107, 78, 0.1);
        }

        .btn-login {
            width: 100%;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            margin-bottom: 30px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(138, 107, 78, 0.2);
        }

        .btn-login:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(138, 107, 78, 0.3);
        }

        .demo-info {
            background-color: var(--demo-bg);
            border-radius: 10px;
            padding: 16px 20px;
            text-align: left;
            font-size: 14px;
            color: var(--demo-text);
            line-height: 1.6;
            border-left: 4px solid var(--primary-color);
        }

        .demo-info p {
            margin-bottom: 4px;
        }
        
        .demo-info p:first-child {
            margin-bottom: 8px;
            font-weight: 600;
        }

        .demo-info p:last-child {
            margin-bottom: 0;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
            text-align: left;
            border-left: 4px solid #dc3545;
        }

        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
                max-width: 450px;
                min-height: auto;
            }
            .login-left {
                padding: 40px 30px;
                text-align: center;
                align-items: center;
            }
            .login-left::after, .login-left::before {
                display: none;
            }
            .logo-large {
                margin: 0 auto 20px;
            }
            .brand-desc {
                margin: 0 auto;
            }
            .login-right {
                padding: 40px 30px;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <!-- Left Side: Branding & Welcome -->
    <div class="login-left">
        <div class="brand-content">
            <p class="welcome-text">Selamat datang di</p>
            
            <div style="display: flex; align-items: center; gap: 20px; margin-bottom: 16px;">
                <div style="width: 80px; height: 80px; border-radius: 50%; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.15); flex-shrink: 0;">
                    <img src="{{ asset('images/logo.png') }}" alt="Eca Culinary Logo" style="width: 100%; height: 100%; object-fit: cover; transform: scale(1.15);">
                </div>
                <h1 class="brand-title" style="margin-bottom: 0;">Eca Culinary App</h1>
            </div>

            <p class="brand-desc">Sistem manajemen restoran modern. Kelola pesanan, produk, dan transaksi bisnis kuliner Anda dengan mudah dan efisien.</p>
        </div>
    </div>

    <!-- Right Side: Login Form -->
    <div class="login-right">
        <div class="login-header">
            <h2 class="login-title">Masuk ke Akun</h2>
            <p class="login-subtitle">Silakan masukkan username dan password Anda</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            
            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" value="{{ old('username') }}" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
            </div>
            
            <button type="submit" class="btn-login">Masuk</button>
        </form>

        <div class="demo-info">
            <p>Informasi Akun Demo:</p>
            <p>Admin: admin / admin</p>
            <p>Petugas: petugas / petugas</p>
        </div>
    </div>
</div>

</body>
</html>
