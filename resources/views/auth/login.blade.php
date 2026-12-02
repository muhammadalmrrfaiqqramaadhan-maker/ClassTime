<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - ClassTime</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login">
    <div class="login-shell">
        <div class="login-info">
            <a class="login-brand login-brand-left" href="/">
                <span class="brand-mark" aria-hidden="true">CT</span>
                <span class="brand-text">ClassTime<small>Ruang belajar digital</small></span>
            </a>
            <p class="login-kicker">Portal akademik sekolah</p>
            <h2>Semua aktivitas belajar, tertata dalam satu dashboard.</h2>
            <p class="login-lead">Masuk untuk memantau jadwal pelajaran, mengerjakan ujian, dan melihat kalender akademik sesuai akunmu.</p>

            <div class="login-points">
                <div class="login-point">
                    <span class="login-point-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/></svg>
                    </span>
                    <div>
                        <strong>Jadwal harian</strong>
                        <span>Lihat mata pelajaran, guru, waktu, dan ruangan dengan cepat.</span>
                    </div>
                </div>
                <div class="login-point">
                    <span class="login-point-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="16" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                    </span>
                    <div>
                        <strong>Ujian online</strong>
                        <span>Kerjakan ujian yang tersedia dan lihat hasil setelah selesai.</span>
                    </div>
                </div>
                <div class="login-point">
                    <span class="login-point-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4M16 3v4M4 9h16"/></svg>
                    </span>
                    <div>
                        <strong>Kalender akademik</strong>
                        <span>Pantau jadwal pelajaran dalam tampilan bulanan yang mudah dibaca.</span>
                    </div>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="login-card">
            @csrf

            <p class="login-form-kicker">Masuk akun</p>
            <h1>Selamat datang kembali</h1>
            <p>Gunakan NIS atau email yang terdaftar untuk masuk.</p>

            @error('login')
                <small class="error">{{ $message }}</small>
            @enderror

            <label for="login">NIS atau Email</label>
            <input
                id="login"
                name="login"
                type="text"
                value="{{ old('login') }}"
                placeholder="Masukkan NIS atau email"
                required
                autofocus
                autocomplete="username"
            >

            <label for="password">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                placeholder="Masukkan password"
                required
                autocomplete="current-password"
            >

            <div class="remember">
                <label>
                    <input type="checkbox" name="remember">
                    Ingat saya
                </label>
                <small>Lupa password? Hubungi admin.</small>
            </div>

            <button class="btn" type="submit">Login</button>

            <p class="login-note">Belum punya akun? Hubungi admin sekolah.</p>
        </form>
    </div>
</body>
</html>
