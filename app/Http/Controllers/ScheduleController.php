<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $day = $request->query('day', now()->locale('id')->dayName);

        $user = auth()->user();

        $query = Schedule::with(['subject', 'teacher', 'schoolClass']);
        $query->where('day', $day);

        if ($user->role !== 'admin' && $user->class_id) {
            $query->where('class_id', $user->class_id);
        }

        $schedules = $query->orderBy('starts_at')->get();

        return view('schedules.index', [
            'days' => $days,
            'day' => $day,
            'schedules' => $schedules,
        ]);
    }

    public function show(Schedule $schedule)
    {
        $schedule->load(['subject', 'teacher', 'schoolClass']);

        $user = auth()->user();
        if ($user->role !== 'admin' && $user->class_id !== $schedule->class_id) {
            return response('Anda tidak punya akses.', 403);
        }

        return view('schedules.show', [
            'schedule' => $schedule,
        ]);
    }

    public function admin()
    {
        $schedules = Schedule::with(['subject', 'teacher', 'schoolClass'])->get();
        $classes = SchoolClass::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view('admin.schedules', [
            'schedules' => $schedules,
            'classes' => $classes,
            'subjects' => $subjects,
            'teachers' => $teachers,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'starts_at' => 'required|date_format:H:i',
            'ends_at' => 'required|date_format:H:i|after:starts_at',
            'room' => 'required|max:60',
        ]);

        Schedule::create($data);

        return back()->with('success', 'Jadwal ditambahkan.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return back()->with('success', 'Jadwal dihapus.');
    }
}
