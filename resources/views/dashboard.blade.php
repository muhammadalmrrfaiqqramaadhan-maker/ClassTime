@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="heading">
        <div>
            <small>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</small>
            <h1>Selamat datang, {{ explode(' ', auth()->user()->name)[0] }}</h1>
            <p>Ringkasan kegiatan belajarmu hari ini, dari jadwal sampai ujian.</p>
        </div>
        <a class="btn" href="{{ route('schedules') }}">Lihat jadwal</a>
    </div>

    <div class="hero">
        <div class="hero-main">
            <small>JADWAL HARI INI</small>
            <h2>{{ $day }}</h2>

            @if ($next)
                <p>Pelajaran berikutnya pukul {{ substr($next->starts_at, 0, 5) }}</p>
                <b>{{ $next->subject->name }} &middot; {{ $next->room }}</b>
            @else
                <p>Tidak ada pelajaran berikutnya hari ini. Kamu bisa cek jadwal hari lain.</p>
            @endif
        </div>

        <div class="hero-side">
            <small>Hari ini</small>
            <strong>{{ $today->count() }}</strong>
            <span>mata pelajaran terjadwal</span>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-label">Pelajaran hari ini</span>
            <span class="stat-value">{{ $today->count() }}</span>
            <span class="stat-meta">Untuk {{ strtolower($day) }}</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Total jadwal</span>
            <span class="stat-value">{{ $totalSchedules }}</span>
            <span class="stat-meta">Jadwal terdaftar</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Ujian tersedia</span>
            <span class="stat-value">{{ $totalExams }}</span>
            <span class="stat-meta">Siap dikerjakan</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Pelajaran berikutnya</span>
            <span class="stat-value">{{ $next ? substr($next->starts_at, 0, 5) : '-' }}</span>
            <span class="stat-meta">{{ $next ? $next->subject->name : 'Tidak ada jadwal' }}</span>
        </div>
    </div>

    <div class="section">
        <div>
            <h2>Agenda hari ini</h2>
            <p>Daftar pelajaran yang terjadwal pada {{ strtolower($day) }}.</p>
        </div>
        <a href="{{ route('schedules', ['day' => $day]) }}">Lihat semua</a>
    </div>

    <div class="panel">
        @forelse ($today as $schedule)
            <a class="row" href="{{ route('schedule.show', $schedule) }}">
                <strong>
                    {{ substr($schedule->starts_at, 0, 5) }}
                    <small>{{ substr($schedule->ends_at, 0, 5) }}</small>
                </strong>

                <i>{{ substr($schedule->subject->name, 0, 1) }}</i>

                <span>
                    <b>{{ $schedule->subject->name }}</b>
                    <small>{{ $schedule->teacher->name }} &middot; {{ $schedule->schoolClass->name }}</small>
                </span>

                <span class="room-badge">{{ $schedule->room }}</span>
                <span class="row-action">Detail</span>
            </a>
        @empty
            <div class="empty">Tidak ada pelajaran hari ini. Cek jadwal hari lain dari menu Jadwal Pelajaran.</div>
        @endforelse
    </div>

    <div class="section">
        <div>
            <h2>Akses cepat</h2>
            <p>Halaman yang sering dipakai saat belajar.</p>
        </div>
    </div>

    <div class="quick-grid">
        <a class="quick-card" href="{{ route('exams') }}">
            <span class="quick-kicker">Evaluasi</span>
            <b>Ujian Saya</b>
            <small>Lihat ujian yang tersedia dan kerjakan saat siap.</small>
            <span class="quick-link">Buka ujian</span>
        </a>

        <a class="quick-card" href="{{ route('calendar') }}">
            <span class="quick-kicker">Kalender</span>
            <b>Kalender Akademik</b>
            <small>Lihat jadwal pelajaran dalam tampilan bulanan.</small>
            <span class="quick-link">Buka kalender</span>
        </a>

        <a class="quick-card" href="{{ route('profile') }}">
            <span class="quick-kicker">Akun</span>
            <b>Profil Saya</b>
            <small>Periksa data akun dan perbarui informasi profil.</small>
            <span class="quick-link">Buka profil</span>
        </a>
    </div>
@endsection
