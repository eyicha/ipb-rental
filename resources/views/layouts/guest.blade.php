<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'IPB Rental') — IPB Rental</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600;1,700&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,400;1,9..40,500;1,9..40,700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-dark: #2E4156;
      --azure-accent: #567C8D;
      --warm-white: #F5EFEB;
      --pure-white: #FFFFFF;
      --footer-bg: #1E2D3D;
      
      --font-display: 'Cormorant Garamond', serif;
      --font-body: 'DM Sans', sans-serif;
    }
    body {
      background: var(--warm-white);
      color: var(--primary-dark);
      font-family: var(--font-body);
      margin: 0;
      padding: 0;
    }

    /* ── Floating Island Navbar ── */
    .app-navbar-wrap {
      position: fixed;
      top: 20px;
      left: 0;
      right: 0;
      z-index: 1000;
      padding: 0 24px;
      pointer-events: none;
    }
    .app-navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: rgba(245, 239, 235, 0.88);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(86, 124, 141, 0.12);
      border-radius: 9999px;
      padding: 10px 20px 10px 24px;
      max-width: 860px;
      margin: 0 auto;
      box-shadow: 0 4px 24px rgba(46, 65, 86, 0.08), 0 1px 4px rgba(46, 65, 86, 0.04);
      pointer-events: all;
      transition: background 0.3s ease, box-shadow 0.3s ease;
    }
    .app-navbar.scrolled {
      background: rgba(245, 239, 235, 0.96);
      box-shadow: 0 8px 32px rgba(46, 65, 86, 0.12);
    }
    .navbar-brand {
      font-family: var(--font-display);
      font-size: 22px;
      font-weight: 700;
      color: var(--primary-dark) !important;
      text-decoration: none;
      letter-spacing: -0.01em;
      flex-shrink: 0;
    }
    .navbar-brand span { color: var(--azure-accent); }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 4px;
      list-style: none;
      margin: 0;
      padding: 0;
    }
    .nav-links a {
      font-family: var(--font-body);
      font-size: 14px;
      font-weight: 500;
      color: var(--primary-dark);
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 9999px;
      transition: background 0.18s ease, color 0.18s ease;
      white-space: nowrap;
    }
    .nav-links a:hover {
      background: rgba(46, 65, 86, 0.06);
      color: var(--primary-dark);
    }
    .nav-links a.active {
      background: rgba(86, 124, 141, 0.10);
      color: var(--azure-accent);
    }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-shrink: 0;
    }
    .nav-login {
      font-family: var(--font-body);
      font-size: 14px;
      font-weight: 500;
      color: var(--azure-accent);
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 9999px;
      transition: background 0.18s ease;
    }
    .nav-login:hover { background: rgba(86, 124, 141, 0.08); color: var(--azure-accent); }
    .nav-register {
      font-family: var(--font-body);
      font-size: 14px;
      font-weight: 600;
      color: var(--primary-dark);
      text-decoration: none;
      padding: 9px 20px;
      border: 1.5px solid var(--primary-dark);
      border-radius: 9999px;
      background: transparent;
      transition: all 0.2s ease;
      white-space: nowrap;
    }
    .nav-register:hover {
      background: var(--primary-dark);
      color: var(--pure-white);
    }

    /* Offset page content so navbar doesn't overlap */
    body > nav + * { padding-top: 0; }
    .hero-section { padding-top: 120px !important; }

    /* Mobile toggle */
    .nav-toggle {
      display: none;
      background: none;
      border: none;
      cursor: pointer;
      padding: 4px;
      color: var(--primary-dark);
      font-size: 22px;
    }
    @media (max-width: 767px) {
      .app-navbar-wrap { top: 12px; padding: 0 12px; }
      .nav-links { display: none; }
      .nav-actions .nav-login { display: none; }
      .nav-toggle { display: block; }
    }
  </style>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  @stack('styles')
</head>
<body>

  <!-- ── Floating Island Navbar ── -->
  <div class="app-navbar-wrap">
    <nav class="app-navbar" id="appNavbar">
      <!-- Brand -->
      <a class="navbar-brand" href="{{ route('welcome') }}">IPB<span>.</span>Rental</a>

      <!-- Center Links -->
      <ul class="nav-links" id="navLinks">
        <li><a href="{{ route('welcome') }}" class="{{ request()->routeIs('welcome') ? 'active' : '' }}">Beranda</a></li>
        <li><a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'active' : '' }}">Jelajahi</a></li>
        <li><a href="{{ route('cara-kerja') }}" class="{{ request()->routeIs('cara-kerja') ? 'active' : '' }}">Cara Kerja</a></li>
        <li><a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang Kami</a></li>
      </ul>

      <!-- Right Actions -->
      <div class="nav-actions">
        <a href="{{ route('login') }}" class="nav-login">Masuk</a>
        <a href="{{ route('register') }}" class="nav-register">Daftar Item</a>
        <button class="nav-toggle" id="navToggle" aria-label="Menu">
          <i class="mdi mdi-menu"></i>
        </button>
      </div>
    </nav>
  </div>

  <script>
    // Scrolled class
    const navbar = document.getElementById('appNavbar');
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });

    // Mobile toggle
    document.getElementById('navToggle')?.addEventListener('click', () => {
      const links = document.getElementById('navLinks');
      links.style.display = links.style.display === 'flex' ? 'none' : 'flex';
      links.style.flexDirection = 'column';
      links.style.position = 'fixed';
      links.style.top = '80px';
      links.style.left = '12px';
      links.style.right = '12px';
      links.style.background = 'rgba(245,239,235,0.97)';
      links.style.backdropFilter = 'blur(20px)';
      links.style.borderRadius = '20px';
      links.style.padding = '16px';
      links.style.boxShadow = '0 8px 32px rgba(46,65,86,0.12)';
      links.style.zIndex = '999';
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(a => {
      a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
      });
    });
  </script>

  @yield('content')

  <!-- ── Footer ── -->
  <footer style="background: var(--footer-bg); padding: 80px 40px 40px; color: var(--pure-white);">
    <div style="max-width: 1200px; margin: 0 auto;">
      <div class="row g-5 mb-5">
        <div class="col-lg-5">
          <div style="font-family: var(--font-display); font-size: 36px; font-weight: 700; margin-bottom: 16px;">
            IPB<span style="color: var(--azure-accent);">.</span>Rental
          </div>
          <p style="font-family: var(--font-body); font-weight: 700; font-size: 15px; color: var(--pure-white); max-width: 320px; line-height: 1.6;">
            Platform verified rental terpercaya untuk komunitas kampus.<br>
            Setiap transaksi terjamin. Setiap pengalaman terelevasi.
          </p>
        </div>
        <div class="col-6 col-lg-2">
          <p style="font-family: var(--font-body); font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 24px;">Platform</p>
          <ul class="list-unstyled d-flex flex-column gap-3">
            <li><a href="{{ route('explore') }}" class="text-decoration-none" style="color: var(--pure-white); font-size: 14px;">Explore Items</a></li>
            <li><a href="#" class="text-decoration-none" style="color: var(--pure-white); font-size: 14px;">How It Works</a></li>
            <li><a href="{{ route('register') }}" class="text-decoration-none" style="color: var(--pure-white); font-size: 14px;">List an Item</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-2">
          <p style="font-family: var(--font-body); font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 24px;">Company</p>
          <ul class="list-unstyled d-flex flex-column gap-3">
            <li><a href="#" class="text-decoration-none" style="color: rgba(255,255,255,0.9); font-size: 14px;">About Us</a></li>
            <li><a href="#" class="text-decoration-none" style="color: rgba(255,255,255,0.9); font-size: 14px;">Blog</a></li>
            <li><a href="#" class="text-decoration-none" style="color: rgba(255,255,255,0.9); font-size: 14px;">Contact</a></li>
          </ul>
        </div>
        <div class="col-6 col-lg-2">
          <p style="font-family: var(--font-body); font-size: 11px; font-weight: 700; letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 24px;">Legal</p>
          <ul class="list-unstyled d-flex flex-column gap-3">
            <li><a href="#" class="text-decoration-none" style="color: var(--pure-white); font-size: 14px;">Privacy Policy</a></li>
            <li><a href="#" class="text-decoration-none" style="color: var(--pure-white); font-size: 14px;">Terms of Service</a></li>
            <li><a href="#" class="text-decoration-none" style="color: var(--pure-white); font-size: 14px;">Rental Agreement</a></li>
          </ul>
        </div>
      </div>
      <hr style="border-color: rgba(255,255,255,0.05); margin: 0 0 32px;">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3" style="font-size: 13px; color: rgba(255,255,255,0.2);">
        <span>© {{ date('Y') }} IPB Rental. All rights reserved.</span>
        <span>Designed with intention.</span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>

  @if(session('success'))
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 3000, timerProgressBar: true });
    });
  </script>
  @endif
  @if(session('error'))
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      Swal.fire({ toast: true, position: 'top-end', icon: 'error', title: @json(session('error')), showConfirmButton: false, timer: 4000 });
    });
  </script>
  @endif

  @stack('scripts')
</body>
</html>
