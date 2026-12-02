@extends('layouts.app')

@section('title', 'Kalender Akademik')

@section('content')
    <div class="heading">
        <div>
            <small>RENCANA BELAJAR</small>
            <h1>Kalender Akademik</h1>
            <p>Lihat jadwal pelajaran dalam tampilan bulanan.</p>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div>
                <h2>{{ $date->locale('id')->translatedFormat('F Y') }}</h2>
                <p>{{ count($events) }} hari memiliki jadwal di bulan ini.</p>
            </div>
            <div class="meta-list" style="margin-top: 0;">
                <span class="meta-chip">Tampilan bulanan</span>
            </div>
        </div>

        <div class="month">
            <a href="{{ route('calendar', ['month' => $date->copy()->subMonth()->month, 'year' => $date->copy()->subMonth()->year]) }}">Bulan sebelumnya</a>

            <h2>{{ $date->locale('id')->translatedFormat('F Y') }}</h2>

            <a href="{{ route('calendar', ['month' => $date->copy()->addMonth()->month, 'year' => $date->copy()->addMonth()->year]) }}">Bulan berikutnya</a>
        </div>

        <div class="cal">
            @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $dayName)
                <b>{{ $dayName }}</b>
            @endforeach

            @for ($i = 1; $i < $date->copy()->startOfMonth()->dayOfWeekIso; $i++)
                <span class="calendar-day-empty" aria-hidden="true"></span>
            @endfor

            @for ($day = 1; $day <= $date->daysInMonth; $day++)
                <span class="day">
                    <span class="calendar-day-number">{{ $day }}</span>

                    @if (isset($events[$day]))
                        @foreach ($events[$day] as $event)
                            <small>{{ $event->subject->name }}</small>
                        @endforeach
                    @endif
                </span>
            @endfor
        </div>

        <p class="note-box" style="margin-top: 16px;"><strong>Catatan:</strong> Jadwal ditampilkan berulang sesuai hari pelajaran yang terdaftar.</p>
    </div>
@endsection
