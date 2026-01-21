<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peyek Luwes - Kriuk Gurih Sehari-hari</title>
    <meta name="description" content="Peyek Luwes - Camilan renyah, tipis, dan gurih khas Gresik. Tersedia berbagai varian: kacang ijo, rebon, teri, dan lainnya.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|festive:400" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink font-sans">
    <!-- Navbar -->
    <header class="nav-bar" id="navbar">
        <div class="container nav-content">
            <!-- Logo/Brand -->
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark"><img src="https://down-aka-id.img.susercontent.com/fbd26f0e89840166034a98335e557d43_tn.webp" alt="Peyek Luwes Logo" class="brand-logo"></span>
                <div class="brand-info">
                    <div class="brand-name">Luwes Giri Snack</div>
                    <div class="brand-tag">Kriuk Gurih Sehari-hari</div>
                </div>
            </a>

            <!-- Navigation Links -->
            <nav class="nav-links" id="navLinks">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('featured-products.index') }}">Produk</a>
                <a href="{{ route('reseller') }}">Mitra</a>
                <a href="{{ route('home') }}#kontak">Kontak</a>
            </nav>

            <!-- CTA Buttons -->
            <div class="nav-cta" id="navCta">
                <a class="btn ghost" href="https://wa.me/6281913846514" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                    </svg>
                    Chat WhatsApp
                </a>
                <a class="btn solid" href="{{ route('featured-products.index') }}">Beli Sekarang</a>
            </div>
            <input type="checkbox" id="menu-toggle" style="display: none;">
            <label class="menu-toggle" for="menu-toggle">
                <span></span>                
                <span></span>                
                <span></span>            
            </label>
        </div>
        <!-- Overlay for mobile menu -->
        <div class="nav-overlay" id="navOverlay"></div>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container footer-grid">
            <div class="footer-col">
                <div class="brand-name" style="margin-bottom: 1rem;">Peyek Luwes</div>
                <p class="muted" style="margin-bottom: 1rem;">Renyah, tipis, gurih, siap jadi teman di setiap momen.</p>
                <p class="muted">Alamat: Jalan Sunan Prapen Gang IV, Pendukuhan, Desa Klangonan, Kecamatan Kebomas, Kabupaten Gresik, Jawa Timur</p>
            </div>
            <div class="footer-col">
                <div class="footer-title">Kontak</div>
                <p>WA: <a href="https://wa.me/6281913846514" target="_blank" rel="noopener noreferrer" class="link">+62 819-1384-6514</a></p>
                <p>Email: <a href="mailto:peyekluwes@gmail.com" class="link">peyekluwes@gmail.com</a></p>
                <p>IG/TikTok: <a href="https://www.tiktok.com/@luwesgiri.snack?_r=1&_t=ZS-93BSR34gmKP" target="_blank" rel="noopener noreferrer" class="link">@luwesgiri.snack</a></p>
            </div>
        </div>
        <div class="container footer-bottom">
            <span class="muted">© {{ date('Y') }} Peyek Luwes. All rights reserved.</span>
            <span class="muted">Bangga Buatan Indonesia</span>
        </div>
    </footer>

    <script>
    // Toggle mobile menu
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded'); // Debug line
        
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.nav-links');
        const navCta = document.querySelector('.nav-cta');
        const navOverlay = document.querySelector('.nav-overlay');

        // Debug: Cek apakah elemen ditemukan
        console.log('Menu Toggle:', menuToggle);
        console.log('Nav Links:', navLinks);
        console.log('Nav CTA:', navCta);

        if (!menuToggle) {
            console.error('Menu toggle button tidak ditemukan!');
            return;
        }

        if (!navLinks || !navCta) {
            console.error('Nav elements tidak ditemukan!');
            return;
        }

        // Event listener untuk toggle menu
        menuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Menu button clicked'); // Debug line
            
            const isActive = menuToggle.classList.contains('active');
            
            if (isActive) {
                // Close menu
                menuToggle.classList.remove('active');
                navLinks.classList.remove('active');
                navCta.classList.remove('active');
                if (navOverlay) navOverlay.classList.remove('active');
                document.body.style.overflow = '';
            } else {
                // Open menu
                menuToggle.classList.add('active');
                navLinks.classList.add('active');
                navCta.classList.add('active');
                if (navOverlay) navOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
        });

        // Close menu ketika overlay diklik
        if (navOverlay) {
            navOverlay.addEventListener('click', function() {
                menuToggle.classList.remove('active');
                navLinks.classList.remove('active');
                navCta.classList.remove('active');
                navOverlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        }

        // Close menu ketika link diklik
        const navLinksItems = document.querySelectorAll('.nav-links a');
        navLinksItems.forEach(link => {
            link.addEventListener('click', function() {
                menuToggle.classList.remove('active');
                navLinks.classList.remove('active');
                navCta.classList.remove('active');
                if (navOverlay) navOverlay.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    });
    </script>
    <!-- Additional scripts from pages -->
    @stack('scripts')
        <style>
        /* Base reset */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif;
            background: #fefbf5;
            color: #201911;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            max-width: 100%;
            display: block;
        }

        .container {
            width: min(1200px, 92vw);
            margin: 0 auto;
        }

        .bg-cream {
            background: #fefbf5;
        }

        .text-ink {
            color: #201911;
        }

        .font-sans {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            background: #fff3e2;
            color: #b75a00;
            border-radius: 999px;
            font-weight: 600;
            font-size: 16px;
            letter-spacing: 0.2px;
            margin: 0 auto;
            text-align: center;
            width: fit-content;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .btn.solid {
            background: linear-gradient(135deg, #f5a623, #f26419);
            color: #fff;
            box-shadow: 0 10px 30px rgba(242, 100, 25, 0.25);
        }

        .btn.ghost {
            border-color: var(--btn-ghost-color);
            color: var(--btn-ghost-color);
            background: #fff;
        }

        .btn.ghost img {
            height: 30px;
            width: auto; /* menjaga rasio */
            object-fit: contain;
        }

        .btn.sm {
            padding: 8px 12px;
            font-size: 13px;
            border-radius: 10px;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .nav-bar {
            position: sticky;
            top: 0;
            z-index: 40;
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.9);
            border-bottom: 1px solid #f1e7d8;
        }

        .nav-content {
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 18px;
            padding: 14px 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #f26419, #f5a623);
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 18px;
        }

        .brand-name {
            font-weight: 800;
            font-size: 16px;
        }

        .brand-tag {
            color: #7b6a59;
            font-size: 12px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 16px;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .nav-links a {
            padding: 8px 10px;
            border-radius: 10px;
        }

        .nav-links a:hover {
            background: #fff3e2;
        }

        .nav-cta {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            justify-content: space-between;
            width: 28px;
            height: 22px;
            background: none;
            border: none;
            cursor: pointer;
            z-index: 60;
        }

        .menu-toggle span {
            display: block;
            height: 3px;
            width: 100%;
            background: #201911;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }
        .menu-toggle.active span:nth-child(2) { opacity: 0; }
        .menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }

        /* Overlay */
        .nav-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 45;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .nav-overlay.active {
            display: block;
            opacity: 1;
        }

        .hero {
            padding: 80px 0 60px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 32px;
            align-items: center;
        }

        .hero-copy h1 {
            font-size: clamp(32px, 4vw, 46px);
            line-height: 1.2;
            margin: 14px 0 10px;
        }

        .hero-copy .accent {
            color: #f26419;
            font-weight: 800;
        }

        .lead {
            font-size: 16px;
            color: #5b5148;
            line-height: 1.6;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            margin: 18px 0;
            flex-wrap: wrap;
        }

        .meta {
            display: flex;
            gap: 18px;
            flex-wrap: wrap;
            color: #7b6a59;
            font-size: 13px;
        }

        .meta strong {
            display: block;
            color: #201911;
            font-size: 18px;
        }

        .hero-media {
            position: relative;
        }

        .hero-card {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        .hero-card .card-img {
            height: 340px;
            object-fit: cover;
            width: 100%;
        }

        .card-overlay {
            position: absolute;
            inset: auto 0 0 0;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(180deg, transparent, rgba(0, 0, 0, 0.5));
            color: #fff;
        }

        .card-title {
            font-weight: 700;
            font-size: 18px;
        }

        .card-sub {
            color: #f7e8d5;
            font-size: 13px;
        }

        .badge {
            background: #fff;
            color: #f26419;
            padding: 8px 12px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 12px;
        }

        .floating-promo {
            position: absolute;
            bottom: -20px;
            left: 10%;
            background: #fff;
            padding: 14px 16px;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            border: 1px solid #f6e8d6;
            display: grid;
            gap: 4px;
        }

        .promo-title {
            font-weight: 700;
        }

        .promo-sub {
            color: #7b6a59;
            font-size: 13px;
        }

        .mini-link {
            color: #f26419;
            font-weight: 700;
            font-size: 13px;
        }

        .section {
            padding: 64px 0;
        }

        .section.alt {
            background: #fff;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 28px;
        }

        .section .section-title {
            font-size: clamp(28px, 3.5vw, 36px);
            font-weight: 800;
            color: #f26419;
            text-align: center;
            margin: 0 auto 6px;
        }

        .section h2 {
            font-size: clamp(18px, 2.2vw, 22px);
            font-weight: 600;
        }

        .muted {
            color: #7b6a59;
            margin: 6px 0;
            font-size: 14px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #f1e7d8;
            display: flex;
            flex-direction: column;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.04);
        }

        .card-img {
            height: 190px;
            object-fit: cover;
        }

        .card-body {
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .card-text {
            color: #5b5148;
            font-size: 14px;
            line-height: 1.5;
        }

        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 4px;
        }

        .price {
            font-weight: 800;
            color: #f26419;
            font-size: 18px;
        }

        .card-actions {
            display: flex;
            gap: 8px;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
        }

        .step {
            padding: 16px;
            background: #fff;
            border: 1px solid #f1e7d8;
            border-radius: 14px;
            display: flex;
            gap: 12px;
        }

        .step-number {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: #fef1e2;
            color: #f26419;
            display: grid;
            place-items: center;
            font-weight: 800;
        }

        .step-title {
            font-weight: 700;
        }

        .logistics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
            align-items: start;
        }

        .logistics-card {
            background: #fff;
            padding: 18px;
            border-radius: 16px;
            border: 1px solid #f1e7d8;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
        }

        .logistics-title {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .couriers {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        .chip {
            padding: 8px 12px;
            border-radius: 999px;
            background: #fff;
            border: 1px solid #f1e7d8;
            font-weight: 600;
            font-size: 13px;
        }

        .list {
            padding-left: 18px;
            color: #5b5148;
            line-height: 1.6;
        }

        .list li {
            margin-bottom: 6px;
        }

        .list.num {
            list-style: decimal;
        }

        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
        }

        .testimonial-card {
            background: #fff;
            border: 1px solid #f1e7d8;
            border-radius: 14px;
            padding: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
        }

        .testimonial-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
        }

        .testimonial-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 1rem;
        }


        .stars {
            color: #f5a623;
            letter-spacing: 2px;
            font-size: 14px;
        }

        .quote {
            font-size: 15px;
            margin: 10px 0;
            color: #3a2e24;
        }

        .name {
            font-weight: 700;
            color: #f26419;
        }

        .about-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
            align-items: start;
        }

        .about-card,
        .contact-card {
            background: #fff;
            padding: 18px;
            border-radius: 16px;
            border: 1px solid #f1e7d8;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
        }

        .about-title,
        .contact-title,
        .info-title {
            font-weight: 700;
            margin-bottom: 8px;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
        }

        .blog-card {
            background: #fff;
            padding: 16px;
            border-radius: 14px;
            border: 1px solid #f1e7d8;
        }

        .blog-date {
            font-size: 12px;
            color: #f26419;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .blog-title {
            font-weight: 700;
            margin-bottom: 6px;
        }

        .faq-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 12px;
        }

        .faq-card {
            background: #fff;
            padding: 14px 16px;
            border-radius: 14px;
            border: 1px solid #f1e7d8;
        }

        .faq-q {
            font-weight: 700;
            margin-bottom: 6px;
        }

        .contact {
            background: linear-gradient(135deg, #fff6eb, #ffe5d0);
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
            align-items: center;
        }

        .contact-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        .contact-card {
            background: #fff;
        }

        .testi-form {
            border: 1px solid #f1e7d8;
            border-radius: 14px;
            padding: 14px;
            background: #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
            display: grid;
            gap: 10px;
            margin-bottom: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
        }

        .testi-form label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-weight: 600;
            color: #3a2e24;
        }

        .testi-form input,
        .testi-form select,
        .testi-form textarea {
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #f1e7d8;
            font-size: 14px;
            background: #fff;
        }

        .filter-checkbox label {
        display: inline-flex;
            align-items: center;
            gap: 8px;
            width: auto;
            white-space: nowrap;
        }

        .testi-form textarea {
            resize: vertical;
        }

        .testi-form .tiny {
            font-size: 12px;
        }

        .filter-bar {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
            align-items: end;
            padding: 14px;
            border: 1px solid #f1e7d8;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
            margin-bottom: 18px;
        }

        .filter-label {
            display: block;
            font-weight: 700;
            margin-bottom: 6px;
            color: #3a2e24;
        }

        .filter-inline {
            display: flex;
            gap: 8px;
        }

        .filter-bar input,
        .filter-bar select {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #f1e7d8;
            background: #fff;
            font-size: 14px;
        }

        .filter-bar input:focus,
        .filter-bar select:focus {
            outline: 2px solid #f5c278;
            border-color: #f5c278;
        }

        .filter-checkbox {
            display: flex;
            flex-direction: column;
            gap: 6px;
            justify-content: flex-end;
        }

        .ship-calc {
            margin-top: 18px;
            padding: 14px;
            border: 1px solid #f1e7d8;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
        }

        .ship-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 10px;
            margin-top: 10px;
            align-items: end;
        }

        .ship-row label {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-weight: 600;
            color: #3a2e24;
        }

        .ship-row input,
        .ship-row select {
            padding: 10px;
            border-radius: 10px;
            border: 1px solid #f1e7d8;
            background: #fff;
            font-size: 14px;
        }

        .product-detail {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 22px;
            align-items: start;
        }

        .product-media .hero-img {
            border-radius: 18px;
            height: 380px;
            object-fit: cover;
            border: 1px solid #f1e7d8;
            box-shadow: 0 16px 30px rgba(0, 0, 0, 0.06);
        }

        .thumbs {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .thumb {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #f1e7d8;
        }

        .product-info h1 {
            margin: 6px 0;
            font-size: clamp(26px, 3vw, 34px);
        }

        .product-actions {
            display: flex;
            gap: 10px;
            margin: 14px 0;
            flex-wrap: wrap;
        }

        .info-box {
            background: #fff;
            border: 1px solid #f1e7d8;
            padding: 14px;
            border-radius: 14px;
        }

        .mt {
            margin-top: 12px;
        }

        .footer {
            margin-top: 40px;
            padding: 30px 0;
            background: #1b130a;
            color: #f2e9de;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
        }

        .footer-title {
            font-weight: 700;
            margin-bottom: 6px;
        }

        .footer-bottom {
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            color: #c9bdae;
            font-size: 13px;
        }

        .link {
            color: #f5c278;
            font-weight: 700;
        }

        /* Tablet & Small Desktop */
        @media (max-width: 960px) {
            .nav-content { grid-template-columns: 1fr; justify-items: start; gap: 1rem; }
            .nav-links { justify-content: start; flex-wrap: wrap; gap: 0.75rem; }
            .nav-cta { width: 100%; justify-content: flex-start; flex-wrap: wrap; gap: 0.75rem; }

            .hero-grid { grid-template-columns: 1fr; gap: 2rem; }
            .hero-media { order: -1; }

            .about-grid, .contact-grid, .logistics { grid-template-columns: 1fr; gap: 2rem; }
            .cards-grid { grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
            .section-head { flex-direction: column; align-items: flex-start; gap: 1.5rem; }
            .testimonial-grid { grid-template-columns: 1fr; gap: 1.5rem; }
        }

        /* Mobile */
        @media (max-width: 640px) {

            .nav-content {
                grid-template-columns: 1fr auto; 
                position: relative;    
            }

            /* Show hamburger */
            .menu-toggle { 
                display: flex; 
                order: 2;
            }

            /* Hide desktop nav links - show as dropdown */
            .nav-links {
                display: none;        
                position: fixed;        
                top: 70px;        
                left: 0;        
                right: 0;        
                background: #fff;        
                flex-direction: column;        
                padding: 20px;        
                border-bottom: 1px solid #f1e7d8;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);        
                z-index: 50;        
                opacity: 0;        
                transform: translateY(-10px);        
                transition: all 0.3s ease;    
            }

            .nav-cta {
                display: flex;
                gap: 10px;
                align-items: center;
                order: 3;
            }

            .nav-links.active {
                display: flex;
                opacity: 1;
                transform: translateY(0);
                gap: 8px;        
                align-items: stretch;    
            }

            .nav-links.active a {        
                padding: 12px 16px;        
                border-radius: 8px;        
                text-align: left;    
            }

            .brand {        
                order: 1;    
            }

            /* Grid adjustments */
            .hero-grid, .about-grid, .contact-grid, .cards-grid, .testimonial-grid { grid-template-columns: 1fr; gap: 1.25rem; }

            /* Hero adjustments */
            .hero h1 { font-size: 1.75rem; }
            .hero .lead { font-size: 1rem; }

            /* Card & testimonial adjustments */
            .card-img, .hero-card .card-img { height: auto; max-height: 280px; object-fit: cover; }
            .testimonial-image { height: 180px; }

            /* Touch-friendly buttons */
            .btn, .chip { min-height: 44px; min-width: 44px; }
        }

        /* Extra Small Mobile */
        @media (max-width: 375px) {
            .hero h1 { font-size: 1.5rem; }
            .hero-card .card-img, .card-img { height: 180px; }
        }

        /* Touch Devices */
        @media (hover: none) and (pointer: coarse) {
            .card:hover, .btn:hover, .testimonial-card:hover { transform: none; }
            .btn:active { transform: scale(0.98); }
            .card:active { transform: scale(0.99); }
        }
    </style>
</body>
</html>
