<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Aulia Cell</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(180deg, #0b071a 0%, #140b35 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(209, 213, 232, 0.9);
        }

        .login-mesh {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.3;
            background:
                radial-gradient(circle at 10% 10%, rgba(167, 139, 250, 0.25) 0%, transparent 35%),
                radial-gradient(circle at 90% 90%, rgba(124, 58, 237, 0.18) 0%, transparent 35%);
        }

        .login-card {
            background: rgba(21, 12, 51, 0.96);
            padding: 50px 40px;
            border-radius: 32px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.45);
            border: 1px solid rgba(183, 125, 255, 0.2);
        }

        .btn-premium {
            background: linear-gradient(135deg, #b77dff, #7a5bf8);
            color: white;
            border: 1px solid rgba(183, 125, 255, 0.24);
        }

        .btn-secondary-premium {
            background: rgba(255, 255, 255, 0.07);
            color: white;
            border: 1px solid rgba(167, 139, 250, 0.14);
        }

        .brand {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-input-premium {
            background: rgba(255, 255, 255, 0.06) !important;
            border-color: rgba(167, 139, 250, 0.18) !important;
            color: white !important;
        }

        .form-input-premium::placeholder {
            color: rgba(226, 232, 255, 0.5) !important;
        }

        label {
            color: rgba(226, 232, 255, 0.75);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            font-size: 14px;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.05);
            color: #ede9fe;
            border: 1px solid rgba(167, 139, 250, 0.16);
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .back-link:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(167, 139, 250, 0.24);
        }
    </style>
</head>

<body>
    <div class="login-mesh"></div>
    <div class="login-card">
        <div class="brand"><img src="{{ asset('assets/images/logo.svg') }}" alt="Aulia Cell Logo" style="width: 260px; display: block; margin: 0 auto 24px;" /></div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div style="margin-bottom: 20px;">
                <label
                    style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: rgba(226, 232, 255, 0.75);">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" class="form-input-premium"
                    placeholder="auliacell" required autofocus>
                @error('username') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label
                    style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: rgba(226, 232, 255, 0.75);">Password</label>
                <input type="password" name="password" class="form-input-premium" placeholder="••••••••" required>
                @error('password') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 30px;">
            </div>

            <div style="margin-bottom: 20px; text-align: center;">
                <a href="{{ url('/') }}" class="back-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Home
                </a>
            </div>

            <button type="submit" class="btn-premium btn-primary-premium"
                style="width: 100%; justify-content: center; border-radius: 12px; padding: 16px; font-size: 16px;">
                Login
            </button>
        </form>
    </div>
</body>

</html>