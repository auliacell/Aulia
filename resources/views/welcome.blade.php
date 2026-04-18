<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aulia Cell | Exclusive Member Access</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lexend:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <style>
        :root {
            --dark: #0b071a;
            --dark-alt: #130b34;
            --surface: rgba(22, 12, 44, 0.88);
            --surface-soft: rgba(20, 10, 40, 0.72);
            --primary: #b77dff;
            --secondary: #8b67ff;
            --shadow: rgba(34, 12, 71, 0.45);
            --gray: rgba(209, 213, 232, 0.74);
            --border: rgba(167, 139, 250, 0.18);
        }

        body {
            background-color: var(--dark);
            background-image:
                radial-gradient(circle at 15% 10%, rgba(183, 125, 255, 0.14) 0%, transparent 32%),
                radial-gradient(circle at 90% 85%, rgba(75, 34, 160, 0.16) 0%, transparent 36%);
            min-height: 100vh;
            color: var(--gray);
        }

        .nav-glass {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 40px);
            max-width: 1200px;
            padding: 16px 32px;
            border-radius: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            transition: all 0.4s ease;
            background: rgba(14, 8, 32, 0.82);
            border: 1px solid rgba(183, 125, 255, 0.14);
            backdrop-filter: blur(14px);
        }

        .nav-scrolled {
            top: 0;
            width: 100%;
            border-radius: 0;
            background: rgba(2, 6, 23, 0.8);
            padding: 12px 40px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border-radius: 999px;
            background: rgba(183, 125, 255, 0.16);
            color: #d8b4fe;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-size: 13px;
            margin-bottom: 24px;
        }

        .hero-content h1 {
            font-size: clamp(36px, 4.8vw, 56px);
            color: #f8f7ff;
            line-height: 1.1;
            margin-bottom: 20px;
            max-width: 700px;
        }

        .hero-content p {
            color: rgba(229, 231, 255, 0.78);
            font-size: 20px;
            line-height: 1.8;
            max-width: 560px;
            margin-bottom: 36px;
        }

        .btn-premium {
            background: linear-gradient(135deg, #b77dff, #7a5bf8);
            color: white;
            border: 1px solid rgba(183, 125, 255, 0.26);
            box-shadow: 0 14px 30px rgba(107, 63, 245, 0.18);
        }

        .btn-secondary-premium {
            background: rgba(255, 255, 255, 0.07);
            color: white;
            border: 1px solid rgba(167, 139, 250, 0.14);
        }

        .hero-section {
            padding-top: 140px;
            padding-bottom: 80px;
            display: flex;
            align-items: center;
            min-height: 100vh;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .hero-content {
            flex: 1;
            padding-right: 40px;
            z-index: 1;
        }

        .hero-visual {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .hero-card-img {
            width: 100%;
            max-width: 500px;
            filter: drop-shadow(0 0 40px rgba(183, 125, 255, 0.28));
        }

        .search-panel {
            margin-top: 40px;
            padding: 32px;
            border-radius: 32px;
            border: 1px solid var(--border);
            background: rgba(18, 12, 45, 0.75);
            backdrop-filter: blur(24px);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.45);
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .reward-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 40px;
        }

        .reward-card {
            background: rgba(18, 12, 45, 0.9);
            border: 1px solid rgba(167, 139, 250, 0.15);
            border-radius: 24px;
            padding: 24px;
            transition: all 0.3s ease;
        }

        .reward-card:hover {
            background: rgba(25, 15, 58, 0.96);
            border-color: rgba(183, 125, 255, 0.28);
            transform: translateY(-5px);
        }

        @media (max-width: 992px) {
            .hero-section {
                flex-direction: column;
                text-align: center;
                padding-top: 120px;
            }

            .hero-content {
                padding-right: 0;
                margin-bottom: 60px;
            }

            .hero-visual {
                width: 100%;
            }
        }
    </style>
</head>

<body class="theme-midnight">
    <nav class="nav-glass glass" id="navbar">
        <div>
            <img src="{{ asset('assets/images/logo.svg') }}" alt="Aulia Cell Logo" style="height: 44px; display: block;" />
        </div>
        <div>
            @auth
                <a href="{{ route('dashboard') }}" class="btn-premium btn-primary-premium">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-premium btn-secondary-premium">
                    Login
                </a>
            @endauth
        </div>
    </nav>

    <div class="hero-section">
        <div class="hero-content">
            <div class="hero-badge">Aulia Cell</div>
            <h1>
                Tukar poin menjadi <span class="gradient-text">hadiah eksklusif</span> dan nikmati
                pengalaman belanja yang lebih berkelas.
            </h1>
            <p>
                Masukkan Nomor HP atau Kode Member untuk melihat saldo poin, daftar hadiah, dan promo khusus.
                Semua data aman dan langsung tersedia.
            </p>

            <div class="search-panel">
                <form id="search-form" style="display: flex; flex-direction: column; gap: 16px;">
                    <input type="text" id="search-input" class="form-input-premium"
                        placeholder="Nomor HP atau Kode Unik Member" required>
                    <button type="submit" class="btn-premium btn-primary-premium"
                        style="justify-content: center; width: 100%;">
                        Lihat Poin & Profil
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.5">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </form>
                <div
                    style="margin-top: 20px; display: flex; align-items: center; gap: 12px; color: var(--gray); font-size: 13px;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    Privasi data terjamin dengan enkripsi mutakhir.
                </div>
            </div>
        </div>

        <div class="hero-visual">
            <img src="{{ asset('assets/images/landing-hero.png') }}" alt="Aulia Cell Hero"
                class="hero-card-img animate-float">
        </div>
    </div>

    <!-- Modals Section -->
    <div id="memberModal" class="modal-overlay">
        <div class="modal-content" style="max-width: 500px; text-align: left;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-family: 'Lexend', sans-serif; font-size: 24px;">Profil Member</h2>
                <button onclick="closeModal('memberModal')"
                    style="background:none; border:none; color: var(--gray); cursor:pointer;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div
                style="background: linear-gradient(135deg, var(--dark-alt) 0%, #1e293b 100%); padding: 30px; border-radius: 24px; border: 1px solid rgba(255,255,255,0.1); margin-bottom: 24px;">
                <div
                    style="color: var(--secondary); font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">
                    Aulia Cell Member</div>
                <div id="m-name" style="font-size: 28px; font-weight: 700; color: white; margin-bottom: 12px;">-</div>
                <div style="display: flex; gap: 20px; color: var(--gray); font-size: 14px;">
                    <div>Code: <span id="m-code" style="color: white; font-weight: 600;">-</span></div>
                    <div>Phone: <span id="m-phone" style="color: white; font-weight: 600;">-</span></div>
                </div>
                <div
                    style="margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items: flex-end;">
                    <div>
                        <div style="font-size: 12px; color: var(--gray); margin-bottom: 4px;">Saldo Poin Saat Ini</div>
                        <div id="m-points" style="font-size: 36px; font-weight: 800; color: var(--accent);">0 <span
                                style="font-size: 16px; opacity: 0.7;">pts</span></div>
                    </div>
                    <div
                        style="width: 50px; height: 50px; background: rgba(99, 102, 241, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: var(--primary);">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path
                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z">
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
            <button onclick="closeModal('memberModal')" class="btn-premium btn-secondary-premium"
                style="width: 100%; justify-content: center;">Tutup</button>
        </div>
    </div>

    <div id="redeemModal" class="modal-overlay">
        <div class="modal-content" style="max-width: 440px; text-align: left;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 id="r-title" style="font-family: 'Lexend', sans-serif; font-size: 20px;">Konfirmasi Penukaran</h2>
                <button onclick="closeModal('redeemModal')"
                    style="background:none; border:none; color: var(--gray); cursor:pointer;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            <div class="modal-reward-badge">
                <img id="r-img" src=""
                    style="width: 60px; height: 60px; object-fit: cover; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                <div>
                    <div id="r-name" style="font-weight: 700; color: white; font-size: 18px;">Reward Name</div>
                    <div id="r-points" style="font-size: 14px; color: var(--secondary); font-weight: 600;">0 pts</div>
                </div>
            </div>
            <form id="redemption-form">
                @csrf
                <input type="hidden" name="reward_id" id="r-id">
                <div style="margin-bottom: 25px;">
                    <label
                        style="display: block; margin-bottom: 10px; font-weight: 600; font-size: 14px; color: var(--gray);">Masukkan
                        Kode Member / No HP</label>
                    <input type="text" name="search" class="form-input-premium" placeholder="Contoh: 08123xxxx"
                        required>
                </div>
                <button type="submit" id="r-submit-btn" class="btn-premium btn-primary-premium"
                    style="width: 100%; justify-content: center;">Tukarkan Sekarang</button>
            </form>
        </div>
    </div>

    <div id="feedbackModal" class="modal-overlay">
        <div class="modal-content" style="max-width: 400px; text-align: center;">
            <div id="f-icon"
                style="width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1);">
            </div>
            <h2 id="f-title" style="font-family: 'Lexend', sans-serif; font-size: 24px; margin-bottom: 12px;">-</h2>
            <p id="f-message" style="color: var(--gray); font-size: 15px; line-height: 1.6; margin-bottom: 32px;">-</p>
            <button onclick="closeModal('feedbackModal')" class="btn-premium btn-secondary-premium"
                style="width: 100%; justify-content: center;">Tutup</button>
        </div>
    </div>

    <section id="catalog" style="max-width: 1200px; margin: 0 auto 100px; padding: 0 20px;">
        <div class="section-title">
            <h2 style="font-size: 40px; color: white; margin-bottom: 16px;">Koleksi Hadiah <span
                    class="gradient-text">Pilihan</span></h2>
            <p style="color: var(--gray); max-width: 600px; margin: 0 auto;">Pilih apresiasi yang paling layak untuk
                setiap kesetiaan Anda.</p>
        </div>

        <div class="reward-grid" id="reward-grid">
            @foreach($featuredRewards as $reward)
                @include('partials.reward_card', ['reward' => $reward])
            @endforeach
        </div>

        @if($featuredRewards->hasMorePages())
            <div style="text-align: center; margin-top: 60px;" id="load-more-container">
                <button id="load-more-btn" class="btn-premium btn-secondary-premium"
                    style="padding: 16px 40px; border-radius: 20px;">
                    Muat Lebih Banyak
                    <svg id="loading-spinner" style="display: none; animation: spin 1s linear infinite;" width="20"
                        height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                        <path
                            d="M12 2v4m0 12v4M4.93 4.93l2.83 2.83m8.48 8.48l2.83 2.83M2 12h4m12 0h4M4.93 19.07l2.83-2.83m8.48-8.48l2.83-2.83">
                        </path>
                    </svg>
                </button>
            </div>
        @endif
    </section>

    <style>
        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .reward-card.animate-fade {
            animation: fadeIn 0.6s ease forwards;
        }

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(2, 6, 23, 0.7);
            backdrop-filter: blur(12px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 20px;
        }

        .modal-content {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 32px;
            padding: 40px;
            width: 100%;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.8);
            animation: modalIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            color: white;
        }

        @keyframes modalIn {
            from {
                transform: scale(0.9);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Scoped overrides for modal elements */
        .modal-content h2,
        .modal-content h3 {
            color: white !important;
        }

        .modal-content p,
        .modal-content label {
            color: var(--gray) !important;
        }

        .modal-reward-badge {
            display: flex;
            gap: 15px;
            align-items: center;
            background: rgba(255, 255, 255, 0.03);
            padding: 16px;
            border-radius: 20px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>

    <footer
        style="border-top: 1px solid rgba(255,255,255,0.05); padding: 40px 20px; text-align: center; background: rgba(2, 6, 23, 0.5);">
        <div
            style="font-family: 'Lexend', sans-serif; font-weight: 800; font-size: 20px; color: #475569; margin-bottom: 20px;">
            AULIA CELL<span style="color: var(--primary);">.</span></div>
        <p style="color: #475569; font-size: 14px;">© 2025 Sahabat Setia Aulia Cell Program. All rights reserved.</p>
    </footer>

    <script>
        // Modal helpers
        function openModal(id) { document.getElementById(id).style.display = 'flex'; }
        function closeModal(id) { document.getElementById(id).style.display = 'none'; }

        function showFeedback(success, title, message) {
            const icon = document.getElementById('f-icon');
            document.getElementById('f-title').innerText = title;
            document.getElementById('f-message').innerText = message;

            if (success) {
                icon.style.background = '#f0fdf4';
                icon.innerHTML = '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>';
                document.getElementById('f-title').style.color = '#16a34a';
            } else {
                icon.style.background = '#fef2f2';
                icon.innerHTML = '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
                document.getElementById('f-title').style.color = '#dc2626';
            }
            openModal('feedbackModal');
        }

        // Search functionality
        const searchForm = document.getElementById('search-form');
        searchForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const query = document.getElementById('search-input').value;
            const btn = searchForm.querySelector('button');
            btn.disabled = true;

            try {
                const response = await fetch(`{{ route('public.search') }}?search=${query}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();

                if (data.success) {
                    document.getElementById('m-name').innerText = data.customer.name;
                    document.getElementById('m-code').innerText = data.customer.unique_code;
                    document.getElementById('m-phone').innerText = data.customer.phone;
                    document.getElementById('m-points').innerHTML = `${data.customer.total_points} <span style="font-size: 16px; opacity: 0.7;">pts</span>`;
                    openModal('memberModal');
                } else {
                    showFeedback(false, 'Member Tidak Ditemukan', data.message);
                }
            } catch (error) {
                showFeedback(false, 'Error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
            } finally {
                btn.disabled = false;
            }
        });

        // Redemption functionality
        function openRedeemModal(id, name, points, img) {
            document.getElementById('r-id').value = id;
            document.getElementById('r-name').innerText = name;
            document.getElementById('r-points').innerText = points + ' pts';
            document.getElementById('r-img').src = img || '{{ asset('assets/images/placeholder.png') }}';
            openModal('redeemModal');
        }

        const redemptionForm = document.getElementById('redemption-form');
        redemptionForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const formData = new FormData(redemptionForm);
            const btn = document.getElementById('r-submit-btn');
            btn.disabled = true;
            btn.innerText = 'Memproses...';

            try {
                const response = await fetch(`{{ route('public.redeem.process') }}`, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData
                });
                const data = await response.json();

                closeModal('redeemModal');
                showFeedback(data.success, data.success ? 'Berhasil!' : 'Gagal', data.message);
                if (data.success) redemptionForm.reset();
            } catch (error) {
                showFeedback(false, 'Error', 'Terjadi kesalahan saat memproses penukaran.');
            } finally {
                btn.disabled = false;
                btn.innerText = 'Tukarkan Sekarang';
            }
        });

        // Navbar & Load More logic
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) navbar.classList.add('nav-scrolled');
            else navbar.classList.remove('nav-scrolled');
        });

        const loadMoreBtn = document.getElementById('load-more-btn');
        const rewardGrid = document.getElementById('reward-grid');
        const spinner = document.getElementById('loading-spinner');

        if (loadMoreBtn) {
            let nextPage = {{ $featuredRewards->currentPage() + 1 }};
            loadMoreBtn.addEventListener('click', async () => {
                loadMoreBtn.disabled = true;
                spinner.style.display = 'inline-block';
                try {
                    const response = await fetch(`{{ route('welcome') }}?page=${nextPage}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await response.json();
                    if (data.html) rewardGrid.insertAdjacentHTML('beforeend', data.html);
                    if (data.hasMore) {
                        nextPage = data.nextPage;
                        loadMoreBtn.disabled = false;
                        spinner.style.display = 'none';
                    } else {
                        document.getElementById('load-more-container').remove();
                    }
                } catch (error) {
                    loadMoreBtn.disabled = false;
                    spinner.style.display = 'none';
                }
            });
        }
    </script>
</body>

</html>