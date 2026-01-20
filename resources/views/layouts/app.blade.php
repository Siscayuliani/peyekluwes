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
</body>
</html>