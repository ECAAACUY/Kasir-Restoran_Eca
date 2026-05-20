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
            --bg-color: #F8F5F2; /* Very light beige */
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
        }

        .login-container {
            background-color: var(--card-bg);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            text-align: center;
        }

        .logo-circle {
            background-color: var(--primary-color);
            width: 64px;
            height: 64px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 20px;
            color: white;
        }

        .app-title {
            color: var(--primary-color);
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .app-subtitle {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 32px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            background-color: var(--input-bg);
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 14px 16px;
            font-size: 14px;
            color: var(--text-main);
            transition: border-color 0.2s;
        }

        .form-control::placeholder {
            color: var(--input-placeholder);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .btn-login {
            width: 100%;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 14px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            margin-bottom: 30px;
            transition: background-color 0.2s;
        }

        .btn-login:hover {
            background-color: #7A5B3E;
        }

        .demo-info {
            background-color: var(--demo-bg);
            border-radius: 8px;
            padding: 16px;
            text-align: left;
            font-size: 13px;
            color: var(--demo-text);
            line-height: 1.6;
        }

        .demo-info p {
            margin-bottom: 4px;
        }
        
        .demo-info p:first-child {
            margin-bottom: 8px;
        }

        .demo-info p:last-child {
            margin-bottom: 0;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo-circle">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8h1a4 4 0 0 1 0 8h-1"></path>
            <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"></path>
            <line x1="6" y1="1" x2="6" y2="4"></line>
            <line x1="10" y1="1" x2="10" y2="4"></line>
            <line x1="14" y1="1" x2="14" y2="4"></line>
        </svg>
    </div>
    
    <h1 class="app-title">Eca Culinary App</h1>
    <p class="app-subtitle">Sistem Kasir Restoran</p>

    <form class="form-container" action="{{ route('login.post') }}" method="POST">
        @csrf
        
        @if($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; text-align: left;">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="form-group">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" value="{{ old('username') }}" required>
        </div>
        
        <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" placeholder="Masukkan password" required>
        </div>
        
        <button type="submit" class="btn-login">Masuk</button>
    </form>

    <div class="demo-info">
        <p>Demo Login:</p>
        <p>Admin: admin / admin</p>
        <p>Petugas: petugas / petugas</p>
    </div>
</div>



</body>
</html>
