<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - ClassTime</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <a class="skip-link" href="#konten-utama">Lewati ke konten</a>

    <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
        <div class="sidebar-top">
            <a class="brand" href="{{ route('dashboard') }}" aria-label="ClassTime beranda">
                <span class="brand-mark" aria-hidden="true">CT</span>
                <span class="brand-text">
                    ClassTime
                    <small>Ruang belajar digital</small>
                </span>
            </a>

            <button class="menu-close" type="button" data-menu-close aria-label="Tutup menu">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>

        <p class="navtitle">Menu utama</p>

        <nav aria-label="Menu utama">
            <a href="{{ route('dashboard') }}" @if(request()->routeIs('dashboard')) aria-current="page" class="active" @endif>
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 11.5L12 4l8 7.5"/><path d="M6.5 10V20h11V10"/></svg>
                <span class="nav-label">Beranda</span>
            </a>
            <a href="{{ route('exams') }}" @if(request()->routeIs('exams', 'exam.*', 'result')) aria-current="page" class="active" @endif>
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="4" width="14" height="16" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                <span class="nav-label">Ujian Saya</span>
            </a>
            <a href="{{ route('schedules') }}" @if(request()->routeIs('schedules', 'schedule.*')) aria-current="page" class="active" @endif>
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>
                <span class="nav-label">Jadwal Pelajaran</span>
            </a>
            <a href="{{ route('calendar') }}" @if(request()->routeIs('calendar')) aria-current="page" class="active" @endif>
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 9h16"/></svg>
                <span class="nav-label">Kalender Akademik</span>
            </a>
            <a href="{{ route('profile') }}" @if(request()->routeIs('profile*')) aria-current="page" class="active" @endif>
                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="3.25"/><path d="M5 19c0-3.5 3-6 7-6s7 2.5 7 6"/></svg>
                <span class="nav-label">Profil &amp; Pengaturan</span>
            </a>

            @if (auth()->user()->role === 'admin')
                <p class="navtitle">Administrator</p>
                <a href="{{ route('admin.index') }}" @if(request()->routeIs('admin.*')) aria-current="page" class="active" @endif>
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l7 3v5c0 5-3 7.5-7 10-4-2.5-7-5-7-10V6l7-3z"/><path d="M9.5 12.5l1.8 1.8 3.7-4"/></svg>
                    <span class="nav-label">Kelola Sistem</span>
                </a>
            @endif
        </nav>

        <div class="sidefoot">
            <div class="help-card">
                <p class="help-title">Butuh bantuan?</p>
                <p class="help-text">Hubungi admin sekolah untuk bantuan akun atau jadwal.</p>
            </div>

            <div class="who">
                <span class="avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="who-meta">
                    <span class="who-name">{{ auth()->user()->name }}</span>
                    <span class="who-role">{{ auth()->user()->role }}</span>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="sidebar-overlay" data-menu-close hidden></div>

    <main id="konten-utama">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-open" type="button" data-menu-open aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false">
                    <span aria-hidden="true">&#9776;</span>
                </button>
                <p class="breadcrumb">
                    <span>ClassTime</span>
                    <span aria-hidden="true">/</span>
                    <strong>@yield('title', 'Beranda')</strong>
                </p>
            </div>
            <div class="topbar-user">
                <span class="avatar avatar-sm" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <span class="topbar-name">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <section class="content">
            @if (session('success'))
                <p class="success" role="status">{{ session('success') }}</p>
            @endif

            @if ($errors->any())
                <p class="error" role="alert">{{ $errors->first() }}</p>
            @endif

            @yield('content')
        </section>
    </main>

    <script>
        (function () {
            var sidebar = document.getElementById('sidebar');
            var openBtn = document.querySelector('[data-menu-open]');
            var closeBtns = document.querySelectorAll('[data-menu-close]');
            var overlay = document.querySelector('.sidebar-overlay');
            if (sidebar && openBtn && overlay) {
                function openMenu() {
                    sidebar.classList.add('is-open');
                    overlay.hidden = false;
                    openBtn.setAttribute('aria-expanded', 'true');
                    document.body.classList.add('menu-open');
                }

                function closeMenu() {
                    sidebar.classList.remove('is-open');
                    overlay.hidden = true;
                    openBtn.setAttribute('aria-expanded', 'false');
                    document.body.classList.remove('menu-open');
                }

                openBtn.addEventListener('click', openMenu);
                closeBtns.forEach(function (btn) { btn.addEventListener('click', closeMenu); });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
                        closeMenu();
                        openBtn.focus();
                    }
                });
            }

            document.querySelectorAll('form').forEach(function (form) {
                form.addEventListener('submit', function () {
                    var submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                    if (!submitBtn || submitBtn.disabled) return;
                    submitBtn.setAttribute('aria-busy', 'true');
                    submitBtn.disabled = true;
                    if (submitBtn.tagName === 'BUTTON' && !submitBtn.dataset.originalText) {
                        submitBtn.dataset.originalText = submitBtn.textContent;
                        submitBtn.textContent = 'Memproses...';
                    }
                });
            });
        })();
    </script>
</body>
</html>
