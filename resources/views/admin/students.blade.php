@extends('layouts.app')

@section('title', 'Kelola Siswa')

@section('content')
    <div class="heading">
        <div>
            <small>ADMIN / AKUN</small>
            <h1>Kelola siswa</h1>
            <p>Buat dan hapus akun siswa.</p>
        </div>
    </div>

    <div class="columns">
        <form method="POST" action="{{ route('admin.students.store') }}" class="panel">
            @csrf

            <div class="panel-head">
                <div>
                    <h2>Tambah siswa</h2>
                    <p>Buat akun siswa baru untuk akses ClassTime.</p>
                </div>
            </div>

            <label for="name">Nama</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Nama siswa" required>

            <label for="nis">NIS</label>
            <input id="nis" name="nis" type="text" value="{{ old('nis') }}" placeholder="Nomor Induk Siswa" required>

            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="siswa@sekolah.test" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="text" value="{{ old('password') }}" placeholder="Minimal 6 karakter" required>

            <label for="class_id">Kelas</label>
            <select name="class_id" id="class_id" required>
                <option value="">Pilih kelas</option>
                @foreach ($classes as $kelas)
                    <option value="{{ $kelas->id }}" @selected(old('class_id') == $kelas->id)>{{ $kelas->name }}</option>
                @endforeach
            </select>

            <button class="btn" type="submit">Simpan siswa</button>
        </form>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Daftar siswa</h2>
                    <p>{{ $students->count() }} akun siswa terdaftar.</p>
                </div>
            </div>

            @forelse ($students as $student)
                <div class="admin-row">
                    <span>
                        <b>{{ $student->name }}</b>
                        <small>NIS: {{ $student->nis }} &middot; {{ $student->email }} &middot; {{ $student->schoolClass->name ?? 'Tanpa kelas' }}</small>
                    </span>

                    <form method="POST" action="{{ route('admin.students.delete', $student) }}" onsubmit="return confirm('Hapus akun siswa ini?');">
                        @csrf
                        @method('DELETE')
                        <button class="delete" type="submit">Hapus</button>
                    </form>
                </div>
            @empty
                <p>Belum ada akun siswa.</p>
            @endforelse
        </div>
    </div>
@endsection
