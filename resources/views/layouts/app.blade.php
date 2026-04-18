<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Aulia Cell</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lexend:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <style>
        :root {
            --sidebar-width: 280px;
            --dark: #0b0720;
            --dark-alt: #150c36;
            --surface: rgba(23, 11, 55, 0.94);
            --surface-soft: rgba(15, 10, 36, 0.92);
            --light: #ede9fe;
            --light-soft: rgba(226, 232, 255, 0.72);
            --primary: #a78bfa;
            --secondary: #c4b4fd;
            --surface-border: rgba(167, 139, 250, 0.18);
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(180deg, #0b0720 0%, #100a2c 100%);
            color: var(--light);
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #0c071b 0%, #140a31 100%);
            color: var(--light);
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 1000;
            border-right: 1px solid rgba(167, 139, 250, 0.12);
        }
        
        .sidebar-brand {
            text-align: center;
            margin-bottom: 40px;
        }

        .sidebar-brand img {
            width: 180px;
            display: block;
            margin: 0 auto;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding-right: 5px;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 8px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(183, 125, 255, 0.16);
            color: white;
        }

        .nav-link.active {
            background: rgba(183, 125, 255, 0.24);
            box-shadow: 0 8px 18px rgba(183, 125, 255, 0.18);
        }

        .sidebar-footer {
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            padding-top: 20px;
        }

        /* Main Content */
        .main-wrapper {
            flex: 1;
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
        }

        .top-nav {
            height: 70px;
            background: rgba(11, 7, 32, 0.88);
            backdrop-filter: blur(12px);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 40px;
            position: sticky;
            top: 0;
            z-index: 900;
            border-bottom: 1px solid rgba(167, 139, 250, 0.14);
            color: var(--light-soft);
        }

        .top-nav .home-link {
            margin-right: auto;
            font-size: 14px;
            padding: 10px 18px;
            border-radius: 12px;
            background: rgba(183, 125, 255, 0.18);
            color: white;
            text-decoration: none;
            border: 1px solid rgba(167, 139, 250, 0.18);
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .top-nav .home-link:hover {
            background: rgba(183, 125, 255, 0.26);
            transform: translateY(-1px);
        }

        .content-area {
            padding: 40px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Shared Admin Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            text-decoration: none;
        }
        .btn-primary { background: linear-gradient(135deg, #b77dff, #8f6bff); color: white; }
        .btn-secondary { background: rgba(255, 255, 255, 0.08); color: white; border: 1px solid rgba(167, 139, 250, 0.18); }
        .btn-warning { background: #4b2e75; color: #f8d7ff; }
        .btn-danger { background: #5a1f3d; color: #ffe4f5; }
        
        .main-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .main-header h1 {
            font-family: 'Lexend', sans-serif;
            font-size: 28px;
            margin-bottom: 4px;
            color: white;
        }
        .main-header p {
            color: var(--light-soft);
            font-size: 14px;
        }
        
        .card {
            background: rgba(18, 10, 43, 0.94);
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.34);
            border: 1px solid rgba(167, 139, 250, 0.16);
        }
        .card-form {
            max-width: 800px;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        th {
            text-align: left;
            padding: 16px;
            background: rgba(23, 11, 55, 0.96);
            color: var(--light-soft);
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            border-bottom: 1px solid rgba(167, 139, 250, 0.16);
        }
        td {
            padding: 16px;
            border-bottom: 1px solid rgba(167, 139, 250, 0.08);
            font-size: 14px;
            color: var(--light);
        }
        tr:hover td { background: rgba(31, 20, 63, 0.95); }

        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: var(--light-soft); }
        select, input[type="text"], input[type="email"], input[type="number"], input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid rgba(167, 139, 250, 0.18);
            background: rgba(255, 255, 255, 0.04);
            color: var(--light);
            outline: none;
            font-size: 14px;
        }
        select:focus, input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(167, 139, 250, 0.14); }
        select option { background: #150c36; color: white; }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-online {
            background: rgba(34, 197, 94, 0.15);
            color: #4ade80;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }
        .status-offline {
            background: rgba(148, 163, 184, 0.1);
            color: #94a3b8;
            border: 1px solid rgba(148, 163, 184, 0.2);
        }
        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }
        .dot-online { background: #22c55e; box-shadow: 0 0 8px rgba(34, 197, 94, 0.5); }
        .dot-offline { background: #64748b; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand"><img src="{{ asset('assets/images/logo.svg') }}" alt="Aulia Cell Logo" /></div>
        
        <div class="sidebar-nav">
            <a href="{{ url('/') }}" class="nav-link {{ request()->routeIs('welcome') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12l9-9 9 9v9a1 1 0 0 1-1 1h-5v-6h-6v6H4a1 1 0 0 1-1-1v-9z"></path></svg>
                Home
            </a>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                Dashboard
            </a>
            <a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Customers
            </a>
            <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path></svg>
                Products
            </a>
            <a href="{{ route('rewards.index') }}" class="nav-link {{ request()->routeIs('rewards.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg>
                Rewards
            </a>
            <a href="{{ route('transactions.index') }}" class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                Transactions
            </a>
            <a href="{{ route('redemptions.index') }}" class="nav-link {{ request()->routeIs('redemptions.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline></svg>
                Redemptions
            </a>
            @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
            <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Manajemen User
            </a>
            @elseif(auth()->user()->role === 'owner')
            <a href="{{ route('staff.index') }}" class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                Manajemen Staff
            </a>
            @endif
        </div>

        <div class="sidebar-footer">
            <a href="{{ route('profile.edit') }}" class="nav-link" style="margin-bottom: 12px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                Profil
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="nav-link" style="width: 100%; border: none; background: transparent; cursor: pointer; text-align: left;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-wrapper">
        <div class="top-nav">
            <a href="{{ url('/') }}" class="home-link">Kembali ke Home</a>
        <div style="display: flex; align-items: center; gap: 15px;">
                <div style="text-align: right;">
                    <div style="font-weight: 600; font-size: 14px; display: flex; align-items: center; justify-content: flex-end; gap: 8px;">
                        @if(auth()->user()->isOnline())
                            <span class="status-dot dot-online" style="width: 6px; height: 6px;"></span>
                        @endif
                        {{ auth()->user()->name }}
                    </div>
                    <div style="font-size: 12px; color: #64748b;">{{ auth()->user()->getRoleLabel() }}</div>
                </div>
                <div style="width: 40px; height: 40px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; position: relative;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @if(auth()->user()->isOnline())
                        <div style="position: absolute; bottom: 2px; right: 2px; width: 10px; height: 10px; background: #22c55e; border: 2px solid #0b0720; border-radius: 50%;"></div>
                    @endif
                </div>
            </div>
        </div>

        <div class="content-area animate-fade">
            @if(session('success'))
                <div style="background: #f0fdf4; color: #16a34a; padding: 16px 24px; border-radius: 12px; border: 1px solid #bbf7d0; margin-bottom: 24px; display: flex; align-items: center; gap: 12px; font-weight: 500;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11"></polyline></svg>
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
