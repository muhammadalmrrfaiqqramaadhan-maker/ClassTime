<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect('/dashboard');
    }

    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules');
    Route::get('/jadwal/{schedule}', [ScheduleController::class, 'show'])->name('schedule.show');

    Route::get('/kalender', [CalendarController::class, 'index'])->name('calendar');

    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/ujian', [ExamController::class, 'index'])->name('exams');
    Route::get('/ujian/{exam}', [ExamController::class, 'show'])->name('exam.show');
    Route::post('/ujian/{exam}', [ExamController::class, 'submit'])->name('exam.submit');
    Route::get('/hasil/{result}', [ExamController::class, 'result'])->name('result');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');

        Route::get('/jadwal', [ScheduleController::class, 'admin'])->name('schedules');
        Route::post('/jadwal', [ScheduleController::class, 'store'])->name('store');
        Route::delete('/jadwal/{schedule}', [ScheduleController::class, 'destroy'])->name('delete');

        Route::get('/siswa', [StudentController::class, 'index'])->name('students');
        Route::post('/siswa', [StudentController::class, 'store'])->name('students.store');
        Route::delete('/siswa/{student}', [StudentController::class, 'destroy'])->name('students.delete');
    });
});
