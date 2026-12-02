@extends('layouts.app')

@section('title', 'Kelola Sistem')

@section('content')
    <div class="heading">
        <div>
            <small>RUANG ADMIN</small>
            <h1>Ringkasan sistem</h1>
            <p>Pantau data akademik dan kelola jadwal serta akun siswa.</p>
        </div>
        <div>
            <a class="btn" href="{{ route('admin.schedules') }}">Kelola jadwal</a>
            <a class="btn" href="{{ route('admin.students') }}">Kelola siswa</a>
        </div>
    </div>

    <div class="stat-grid">
        @foreach ($counts as $label => $jumlah)
            <div class="stat-card">
                <span class="stat-label">{{ $label }}</span>
                <span class="stat-value">{{ $jumlah }}</span>
                <span class="stat-meta">Data terdaftar di sistem</span>
            </div>
        @endforeach
    </div>

    <div class="section">
        <div>
            <h2>Kelola data</h2>
            <p>Pilih area yang ingin kamu perbarui.</p>
        </div>
    </div>

    <div class="quick-grid">
        <a class="quick-card" href="{{ route('admin.schedules') }}">
            <span class="quick-kicker">Akademik</span>
            <b>Pengelolaan jadwal</b>
            <small>Atur mata pelajaran, guru, waktu, kelas, dan ruangan.</small>
            <span class="quick-link">Buka jadwal</span>
        </a>

        <a class="quick-card" href="{{ route('admin.students') }}">
            <span class="quick-kicker">Akun</span>
            <b>Pengelolaan siswa</b>
            <small>Buat akun siswa baru agar bisa login dengan NIS atau email.</small>
            <span class="quick-link">Buka siswa</span>
        </a>

        <div class="quick-card">
            <span class="quick-kicker">Catatan</span>
            <b>Data guru</b>
            <small>Guru saat ini dikelola sebagai data jadwal, bukan akun login.</small>
            <span class="quick-link" style="color: var(--muted);">Info sistem</span>
        </div>
    </div>
@endsection
