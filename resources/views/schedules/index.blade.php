@extends('layouts.app')

@section('title', 'Jadwal Pelajaran')

@section('content')
    <div class="heading">
        <div>
            <small>CLASSTIME / AKADEMIK</small>
            <h1>Jadwal Pelajaran</h1>
            <p>Pilih hari untuk melihat mata pelajaran, guru, waktu, dan ruangan.</p>
        </div>
    </div>

    <div class="tabs">
        @foreach ($days as $item)
            <a class="{{ $item === $day ? 'on' : '' }}" href="{{ route('schedules', ['day' => $item]) }}" @if($item === $day) aria-current="page" @endif>
                {{ $item }}
            </a>
        @endforeach
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>{{ $day }}</h2>
                <p>{{ $schedules->count() }} pelajaran terjadwal.</p>
            </div>
            <div class="meta-list" style="margin-top: 0;">
                <span class="meta-chip">{{ $schedules->count() }} sesi</span>
            </div>
        </div>

        @forelse ($schedules as $schedule)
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
            <div class="empty">Tidak ada jadwal di hari {{ strtolower($day) }}. Pilih hari lain untuk melihat jadwal.</div>
        @endforelse
    </div>
@endsection
