<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ClassTime - Ruang Belajar Digital</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="welcome-page">
    <a class="skip-link" href="#konten-welcome">Lewati ke konten</a>

    <header class="welcome-header">
        <div class="welcome-header-inner">
            <a class="brand welcome-brand" href="{{ url('/') }}" aria-label="ClassTime beranda">
                <span class="brand-mark" aria-hidden="true">CT</span>
                <span class="brand-text">ClassTime<small>Ruang belajar digital</small></span>
            </a>
            <nav aria-label="Navigasi utama">
                <a class="btn" href="{{ route('login') }}">Masuk</a>
            </nav>
        </div>
    </header>

    <main id="konten-welcome" class="welcome-main">
        <section class="welcome-hero" aria-labelledby="welcome-title">
            <div class="welcome-copy">
                <p class="eyebrow">ClassTime</p>
                <h1 id="welcome-title">Jadwal, ujian, dan kalender belajar dalam satu tempat.</h1>
                <p class="welcome-lead">Akses agenda pelajaran harian, kerjakan ujian, dan pantau kalender akademik dengan tampilan yang jelas untuk siswa dan admin.</p>
                <div class="welcome-actions">
                    <a class="btn" href="{{ route('login') }}">Masuk ke akun</a>
                    <a class="btn btn-ghost" href="{{ route('login') }}">Lihat akses login</a>
                </div>
            </div>
            <div class="welcome-panel" aria-label="Ringkasan fitur">
                <div class="welcome-feature">
                    <span class="welcome-feature-kicker">Jadwal</span>
                    <strong>Agenda harian</strong>
                    <p>Lihat mata pelajaran, guru, waktu, dan ruangan berdasarkan hari.</p>
                </div>
                <div class="welcome-feature">
                    <span class="welcome-feature-kicker">Ujian</span>
                    <strong>Evaluasi online</strong>
                    <p>Kerjakan ujian yang tersedia dan lihat hasil setelah jawaban dikirim.</p>
                </div>
                <div class="welcome-feature">
                    <span class="welcome-feature-kicker">Kalender</span>
                    <strong>Tampilan bulanan</strong>
                    <p>Pantau jadwal pelajaran yang berulang dalam kalender akademik.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="welcome-footer">
        <p>ClassTime untuk pengelolaan jadwal dan evaluasi belajar.</p>
    </footer>
</body>
</html>