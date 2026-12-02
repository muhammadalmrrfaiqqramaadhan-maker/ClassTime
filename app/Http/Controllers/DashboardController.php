<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\Schedule;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $day = now()->locale('id')->dayName;

        $query = Schedule::with(['subject', 'teacher', 'schoolClass']);
        $query->where('day', $day);

        if ($user->role !== 'admin' && $user->class_id) {
            $query->where('class_id', $user->class_id);
        }

        $today = $query->orderBy('starts_at')->get();

        $next = null;
        $nowTime = now()->format('H:i:s');
        foreach ($today as $schedule) {
            if ($schedule->starts_at >= $nowTime) {
                $next = $schedule;
                break;
            }
        }

        $scheduleQuery = Schedule::query();
        $examQuery = Exam::where('is_published', true);

        if ($user->role !== 'admin' && $user->class_id) {
            $scheduleQuery->where('class_id', $user->class_id);
        }

        return view('dashboard', [
            'today' => $today,
            'next' => $next,
            'day' => $day,
            'totalSchedules' => $scheduleQuery->count(),
            'totalExams' => $examQuery->count(),
        ]);
    }
}
