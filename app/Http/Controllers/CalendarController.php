<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = (int) $request->query('month', now()->month);
        $year = (int) $request->query('year', now()->year);

        if ($month < 1) {
            $month = 1;
        }
        if ($month > 12) {
            $month = 12;
        }

        $date = now()->setDate($year, $month, 1);

        $user = auth()->user();
        $query = Schedule::with(['subject', 'teacher']);

        if ($user->role !== 'admin' && $user->class_id) {
            $query->where('class_id', $user->class_id);
        }

        $schedules = $query->get();
        $events = [];

        $dayNames = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

        foreach ($schedules as $schedule) {
            $dayIndex = array_search($schedule->day, $dayNames);

            if ($dayIndex === false) {
                continue;
            }

            $firstDay = $date->copy()->startOfMonth();
            $firstDayIndex = $firstDay->dayOfWeekIso - 1;
            $diff = ($dayIndex - $firstDayIndex + 7) % 7;

            $current = $firstDay->copy()->addDays($diff);

            while ($current->month === $month) {
                $dayNumber = $current->day;

                if (! isset($events[$dayNumber])) {
                    $events[$dayNumber] = [];
                }

                $events[$dayNumber][] = $schedule;
                $current->addWeek();
            }
        }

        return view('calendar', [
            'date' => $date,
            'events' => $events,
        ]);
    }
}
