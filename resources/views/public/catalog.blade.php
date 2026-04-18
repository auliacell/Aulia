<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Hadiah Eksklusif | AULIA CELL</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lexend:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <style>
        :root {
            --dark: #0b071a;
            --surface: rgba(18, 10, 40, 0.88);
            --surface-soft: rgba(22, 12, 48, 0.82);
            --primary: #b77dff;
            --secondary: #9c7cff;
            --gray: rgba(209, 213, 232, 0.74);
            --border: rgba(167, 139, 250, 0.18);
        }

        body {
            background-color: var(--dark);
            min-height: 100vh;
            color: var(--gray);
        }

        .catalog-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 120px 20px 80px;
        }

        .reward-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 32px;
            margin-top: 60px;
        }

        .reward-card {
            background: rgba(18, 10, 40, 0.92);
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 10px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
        }

        .reward-card:hover {
            background: rgba(26, 13, 54, 0.98);
            border-color: rgba(183, 125, 255, 0.26);
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.45);
        }

        .reward-image {
            width: 100%;
            height: 240px;
            background: #0f172a;
            border-radius: 26px;
            object-fit: cover;
            margin-bottom: 20px;
        }

        .reward-info {
            padding: 10px 15px 20px;
        }

        .reward-points {
            display: inline-block;
            background: rgba(183, 125, 255, 0.16);
            color: #e9d7ff;
            padding: 6px 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 24px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: rgba(15, 9, 39, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(167, 139, 250, 0.12);
        }

        .btn-secondary-premium {
            background: rgba(255, 255, 255, 0.08);
            color: #ede9fe;
            border: 1px solid rgba(167, 139, 250, 0.14);
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ url('/') }}" style="display: inline-block; text-decoration: none;">
            <img src="{{ asset('assets/images/logo.svg') }}" alt="Aulia Cell Logo" style="height: 42px; display: block;" />
        </a>
        <a href="{{ url('/') }}" class="btn-premium btn-secondary-premium">
            Kembali ke Beranda
        </a>
    </nav>

    <div class="catalog-container">
        <div style="text-align: center;">
            <span style="color: var(--secondary); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 13px;">Exclusive Collections</span>
            <h1 style="font-size: 48px; color: white; margin-top: 10px;">Katalog <span class="gradient-text">Hadiah Pilihan</span></h1>
            <p style="color: var(--gray); max-width: 600px; margin: 20px auto 0;">Gunakan poin yang Anda kumpulkan untuk mendapatkan berbagai produk eksklusif dari katalog kami.</p>
        </div>

        <div class="reward-grid">
            @foreach($rewards as $reward)
            <div class="reward-card">
                @if($reward->image)
                    <img src="{{ asset('storage/' . $reward->image) }}" alt="{{ $reward->name }}" class="reward-image">
                @else
                    <div class="reward-image" style="display: flex; align-items: center; justify-content: center; color: #1e293b;">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                    </div>
                @endif
                <div class="reward-info">
                    <div class="reward-points">{{ number_format($reward->points_required) }} pts</div>
                    <h3 style="color: white; font-size: 20px; margin-bottom: 8px;">{{ $reward->name }}</h3>
                    <p style="color: var(--gray); font-size: 14px; margin-bottom: 24px;">{{ Str::limit($reward->description, 80) }}</p>
                    
                    <a href="{{ route('public.identify', ['reward' => $reward->id]) }}" class="btn-premium btn-primary-premium" style="width: 100%; justify-content: center;">
                        Tukarkan Poin
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <footer style="border-top: 1px solid rgba(255,255,255,0.05); padding: 40px 20px; text-align: center; background: rgba(2, 6, 23, 0.5); margin-top: 80px;">
        <p style="color: #475569; font-size: 14px;">© 2025 Sahabat Setia Aulia Cell Program. All rights reserved.</p>
    </footer>
</body>
</html>
