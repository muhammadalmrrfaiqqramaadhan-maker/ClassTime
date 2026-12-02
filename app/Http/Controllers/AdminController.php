<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $counts = [
            'Siswa' => User::where('role', 'siswa')->count(),
            'Kelas' => SchoolClass::count(),
            'Mata pelajaran' => Subject::count(),
            'Jadwal' => Schedule::count(),
        ];

        return view('admin.index', [
            'counts' => $counts,
        ]);
    }
}
