@extends('layouts.app')

@section('title', 'Profil & Pengaturan')

@section('content')
    <div class="heading">
        <div>
            <small>AKUN SAYA</small>
            <h1>Profil & Pengaturan</h1>
            <p>Lihat informasi akunmu dan perbarui data yang bisa diubah.</p>
        </div>
    </div>

    <div class="columns">
        <article class="panel">
            <div class="profile-summary">
                <i class="big-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</i>
                <h2>{{ $user->name }}</h2>
                <p>{{ $user->schoolClass ? $user->schoolClass->name : ucfirst($user->role) }}</p>
            </div>

            <div class="info-item">
                <span class="info-label">Peran</span>
                <span class="info-value">{{ ucfirst($user->role) }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">NIS</span>
                <span class="info-value">{{ $user->nis ?: '-' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Email</span>
                <span class="info-value">{{ $user->email }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Kelas</span>
                <span class="info-value">{{ $user->schoolClass ? $user->schoolClass->name : '-' }}</span>
            </div>
        </article>

        <form method="POST" action="{{ route('profile.update') }}" class="panel">
            @csrf
            @method('PUT')

            <div class="panel-head">
                <div>
                    <h2>Informasi akun</h2>
                    <p>Nama dan email bisa diperbarui dari sini.</p>
                </div>
            </div>

            <label for="name">Nama lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required>

            <label for="nis">NIS</label>
            <input id="nis" type="text" value="{{ $user->nis }}" disabled>

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>

            <label for="kelas">Kelas</label>
            <input id="kelas" type="text" value="{{ $user->schoolClass ? $user->schoolClass->name : '-' }}" disabled>

            <p class="note-box" style="margin-top: 16px;"><strong>Catatan:</strong> NIS dan kelas dikelola oleh admin. Hubungi admin jika ada data yang perlu diperbaiki.</p>

            <button class="btn" type="submit" style="margin-top: 16px;">Simpan perubahan</button>
        </form>
    </div>
@endsection
