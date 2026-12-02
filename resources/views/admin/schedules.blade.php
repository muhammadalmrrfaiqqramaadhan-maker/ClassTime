@extends('layouts.app')

@section('title', 'Kelola Jadwal')

@section('content')
    <div class="heading">
        <div>
            <small>ADMIN / AKADEMIK</small>
            <h1>Kelola jadwal</h1>
            <p>Tambah dan hapus jadwal kelas.</p>
        </div>
    </div>

    <div class="columns">
        <form method="POST" action="{{ route('admin.store') }}" class="panel">
            @csrf

            <div class="panel-head">
                <div>
                    <h2>Tambah jadwal</h2>
                    <p>Isi detail kelas, mata pelajaran, dan waktu.</p>
                </div>
            </div>

            <label for="class_id">Kelas</label>
            <select name="class_id" id="class_id">
                @foreach ($classes as $kelas)
                    <option value="{{ $kelas->id }}">{{ $kelas->name }}</option>
                @endforeach
            </select>

            <label for="subject_id">Mata pelajaran</label>
            <select name="subject_id" id="subject_id">
                @foreach ($subjects as $subject)
                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                @endforeach
            </select>

            <label for="teacher_id">Guru</label>
            <select name="teacher_id" id="teacher_id">
                @foreach ($teachers as $teacher)
                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                @endforeach
            </select>

            <label for="day">Hari</label>
            <select name="day" id="day">
                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                    <option value="{{ $hari }}">{{ $hari }}</option>
                @endforeach
            </select>

            <label for="starts_at">Waktu mulai</label>
            <input id="starts_at" type="time" name="starts_at" required>

            <label for="ends_at">Waktu selesai</label>
            <input id="ends_at" type="time" name="ends_at" required>

            <label for="room">Ruangan</label>
            <input id="room" name="room" type="text" placeholder="Lab Komputer 1">

            <button class="btn" type="submit">Simpan jadwal</button>
        </form>

        <div class="panel">
            <div class="panel-head">
                <div>
                    <h2>Jadwal tersimpan</h2>
                    <p>{{ $schedules->count() }} jadwal terdaftar di sistem.</p>
                </div>
            </div>

            @forelse ($schedules as $schedule)
                <div class="admin-row">
                    <span>
                        <b>{{ $schedule->day }} - {{ substr($schedule->starts_at, 0, 5) }}</b>
                        <small>{{ $schedule->subject->name }} - {{ $schedule->schoolClass->name }} - {{ $schedule->room }}</small>
                    </span>

                    <form method="POST" action="{{ route('admin.delete', $schedule) }}">
                        @csrf
                        @method('DELETE')
                        <button class="delete" type="submit" onclick="return confirm('Hapus jadwal ini?')">Hapus</button>
                    </form>
                </div>
            @empty
                <div class="panel-empty">
                    <strong>Belum ada jadwal</strong>
                    <p>Tambahkan jadwal pertama lewat form di sebelah kiri.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
