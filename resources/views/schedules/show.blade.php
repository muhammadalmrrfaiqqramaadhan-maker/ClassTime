@extends('layouts.app')

@section('title', 'Detail Pelajaran')

@section('content')
    <a href="{{ route('schedules', ['day' => $schedule->day]) }}">Kembali ke jadwal</a>

    <div class="subject-hero">
        <i>{{ substr($schedule->subject->name, 0, 1) }}</i>
        <span>
            <small>{{ $schedule->day }} &middot; {{ substr($schedule->starts_at, 0, 5) }} - {{ substr($schedule->ends_at, 0, 5) }}</small>
            <h1>{{ $schedule->subject->name }}</h1>
            <p>{{ $schedule->schoolClass->name }} &middot; {{ $schedule->room }}</p>
            <div class="meta-list">
                <span class="meta-chip">{{ $schedule->teacher->name }}</span>
                <span class="meta-chip">{{ $schedule->room }}</span>
            </div>
        </span>
    </div>

    <div class="columns">
        <article class="panel">
            <div class="panel-head">
                <div>
                    <h2>Deskripsi pelajaran</h2>
                    <p>Gambaran singkat materi yang dipelajari.</p>
                </div>
            </div>
            <p>{{ $schedule->subject->description }}</p>

            <h3 style="margin-top: 20px; margin-bottom: 8px; font-size: 15px;">Materi pembelajaran</h3>
            <p>{!! nl2br(e($schedule->subject->material)) !!}</p>
        </article>

        <article class="panel">
            <div class="panel-head">
                <div>
                    <h2>Informasi kelas</h2>
                    <p>Detail pelaksanaan jadwal ini.</p>
                </div>
            </div>

            <div class="info-item">
                <span class="info-label">Guru pengajar</span>
                <span class="info-value">{{ $schedule->teacher->name }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Hari</span>
                <span class="info-value">{{ $schedule->day }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Waktu</span>
                <span class="info-value">{{ substr($schedule->starts_at, 0, 5) }} - {{ substr($schedule->ends_at, 0, 5) }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Ruangan</span>
                <span class="info-value">{{ $schedule->room }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">Kelas</span>
                <span class="info-value">{{ $schedule->schoolClass->name }}</span>
            </div>
        </article>
    </div>
@endsection
