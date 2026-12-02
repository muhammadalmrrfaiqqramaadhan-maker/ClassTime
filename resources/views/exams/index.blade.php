@extends('layouts.app')

@section('title', 'Ujian Saya')

@section('content')
    <div class="heading">
        <div>
            <small>EVALUASI BELAJAR</small>
            <h1>Ujian Saya</h1>
            <p>Kerjakan ujian yang tersedia dan pantau progres belajarmu.</p>
        </div>
    </div>

    <div class="stat-grid stat-grid-3">
        <div class="stat-card">
            <span class="stat-label">Ujian tersedia</span>
            <span class="stat-value">{{ $exams->count() }}</span>
            <span class="stat-meta">Dipublikasikan untuk siswa</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Sudah dikerjakan</span>
            <span class="stat-value">{{ count($done) }}</span>
            <span class="stat-meta">Berdasarkan akunmu</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Belum dikerjakan</span>
            <span class="stat-value">{{ max($exams->count() - count($done), 0) }}</span>
            <span class="stat-meta">Masih bisa kamu kerjakan</span>
        </div>
    </div>

    <div class="tiles">
        @forelse ($exams as $exam)
            <article class="panel">
                <div class="meta-list" style="margin-top: 0; margin-bottom: 12px;">
                    <span class="meta-chip">{{ $exam->subject ? $exam->subject->name : 'Umum' }}</span>
                    <span class="meta-chip">{{ $exam->questions->count() }} soal</span>
                    @if (in_array($exam->id, $done))
                        <span class="meta-chip" style="background: #e8f7f0; color: #1f6b4d;">Sudah dikerjakan</span>
                    @endif
                </div>
                <h2 style="margin-top: 0;">{{ $exam->title }}</h2>
                <p>{{ $exam->description }}</p>

                <a class="btn" href="{{ route('exam.show', $exam) }}" style="margin-top: 14px;">{{ in_array($exam->id, $done) ? 'Lihat ujian' : 'Mulai ujian' }}</a>
            </article>
        @empty
            <div class="panel empty">Belum ada ujian yang tersedia.</div>
        @endforelse
    </div>
@endsection
