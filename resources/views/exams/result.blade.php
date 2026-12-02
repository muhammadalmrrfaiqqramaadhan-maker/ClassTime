@extends('layouts.app')

@section('title', 'Hasil Ujian')

@section('content')
    <div class="panel result">
        <small>HASIL UJIAN</small>
        <h1>Ujian selesai</h1>
        <p>Jawabanmu sudah tersimpan. Berikut ringkasan hasilnya.</p>

        <div class="score">
            {{ $result->score }}
            <small>/100</small>
        </div>

        <h3>{{ $result->exam->title }}</h3>
        <p style="margin-top: 4px;">{{ $result->exam->subject ? $result->exam->subject->name : 'Mata pelajaran' }}</p>

        <div class="stats">
            <span>
                {{ $result->correct_count }}
                <small>Benar</small>
            </span>
            <span>
                {{ $result->wrong_count }}
                <small>Salah</small>
            </span>
            <span>
                {{ $result->blank_count }}
                <small>Kosong</small>
            </span>
        </div>

        <div class="note-box" style="text-align: left; margin: 20px 0;">
            <strong>Ringkasan:</strong> Kamu menjawab benar {{ $result->correct_count }} soal, salah {{ $result->wrong_count }} soal, dan kosong {{ $result->blank_count }} soal.
        </div>

        <a class="btn" href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
    </div>
@endsection
