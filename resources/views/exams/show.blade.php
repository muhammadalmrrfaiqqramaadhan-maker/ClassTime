@extends('layouts.app')

@section('title', 'Kerjakan Ujian')

@section('content')
    <div class="heading">
        <div>
            <small>{{ $exam->subject ? $exam->subject->name : 'Ujian' }}</small>
            <h1>{{ $exam->title }}</h1>
            <p>{{ $exam->description }}</p>
        </div>
    </div>

    <div class="stat-grid stat-grid-3">
        <div class="stat-card">
            <span class="stat-label">Mata pelajaran</span>
            <span class="stat-value" style="font-size: 20px;">{{ $exam->subject ? $exam->subject->name : '-' }}</span>
            <span class="stat-meta">Ujian terkait</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Jumlah soal</span>
            <span class="stat-value">{{ $exam->questions->count() }}</span>
            <span class="stat-meta">Pertanyaan</span>
        </div>
        <div class="stat-card">
            <span class="stat-label">Durasi</span>
            <span class="stat-value">{{ $exam->duration_minutes }}</span>
            <span class="stat-meta">Menit</span>
        </div>
    </div>

    <form method="POST" action="{{ route('exam.submit', $exam) }}">
        @csrf

        @forelse ($exam->questions as $index => $question)
            <article class="panel question">
                <div class="panel-head" style="margin-bottom: 0; padding-bottom: 0; border-bottom: 0;">
                    <small>PERTANYAAN {{ $index + 1 }} DARI {{ $exam->questions->count() }}</small>
                </div>
                <h2>{{ $question->question }}</h2>

                @foreach ($question->options as $option)
                    <label class="option">
                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $option }}">
                        {{ $option }}
                    </label>
                @endforeach
            </article>
        @empty
            <div class="panel panel-empty">
                <strong>Belum ada soal</strong>
                <p>Ujian ini belum memiliki pertanyaan. Silakan kembali saat soal sudah tersedia.</p>
            </div>
        @endforelse

        @if ($exam->questions->count() > 0)
            <button class="btn" type="submit" onclick="return confirm('Kirim jawaban sekarang?')">
                Kirim jawaban
            </button>
        @endif
    </form>
@endsection
