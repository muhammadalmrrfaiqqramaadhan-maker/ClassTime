<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = User::with('schoolClass')
            ->where('role', 'siswa')
            ->orderBy('name')
            ->get();
        $classes = SchoolClass::orderBy('name')->get();

        return view('admin.students', [
            'students' => $students,
            'classes' => $classes,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|max:255|unique:users,nis',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'class_id' => 'required|exists:classes,id',
        ]);

        User::create([
            'name' => $data['name'],
            'nis' => $data['nis'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'siswa',
            'class_id' => $data['class_id'],
        ]);

        return back()->with('success', 'Akun siswa ditambahkan.');
    }

    public function destroy(User $student)
    {
        if ($student->role !== 'siswa') {
            return back()->withErrors(['login' => 'Hanya akun siswa yang bisa dihapus dari halaman ini.']);
        }

        $student->delete();

        return back()->with('success', 'Akun siswa dihapus.');
    }
}
