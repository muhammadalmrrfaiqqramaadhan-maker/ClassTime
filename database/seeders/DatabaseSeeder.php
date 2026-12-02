<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\ExamQuestion;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $class = SchoolClass::create([
            'name' => 'PPLG XI-1',
            'grade' => 'XI',
        ]);

        SchoolClass::create(['name' => 'PPLG IX-2', 'grade' => 'IX']);
        SchoolClass::create(['name' => 'PPLG IX-3', 'grade' => 'IX']);
        SchoolClass::create(['name' => 'PPLG IX-4', 'grade' => 'IX']);
        SchoolClass::create(['name' => 'PPLG IX-5', 'grade' => 'IX']);

        User::create([
            'name' => 'Admin ClassTime',
            'nis' => 'admin',
            'email' => 'admin@smkwikrama.sch.id',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $teacher1 = Teacher::create([
            'name' => 'Fema',
        ]);

        $teacher2 = Teacher::create([
            'name' => 'Atjep Rahmat',
        ]);

        $teacher3 = Teacher::create([
            'name' => 'Abyan Oktavia',
        ]);

        $teacher4 = Teacher::create([
            'name' => 'Ayu',
        ]);

        $subject1 = Subject::create([
            'name' => 'Pemrograman Web',
            'description' => 'Belajar HTML, CSS, JavaScript, dan Laravel.',
            'material' => "Pengenalan HTML dan CSS\nJavaScript dasar\nFramework Laravel",
        ]);

        $subject2 = Subject::create([
            'name' => 'Basis Data',
            'description' => 'Konsep basis data dan SQL.',
            'material' => 'ERD, SQL, normalisasi',
        ]);

        $scheduleData = [
            ['day' => 'Senin', 'starts_at' => '07:00', 'ends_at' => '16:00', 'subject' => $subject1, 'teacher' => $teacher1, 'room' => 'Ruang Imobi'],
            ['day' => 'Selasa', 'starts_at' => '08:00', 'ends_at' => '16:00', 'subject' => $subject1, 'teacher' => $teacher3, 'room' => 'Ruang 322'],
            ['day' => 'Rabu', 'starts_at' => '08:00', 'ends_at' => '15:50', 'subject' => $subject2, 'teacher' => $teacher2, 'room' => 'Ruang 323'],
            ['day' => 'Kamis', 'starts_at' => '08:30', 'ends_at' => '15:50', 'subject' => $subject1, 'teacher' => $teacher4, 'room' => 'Ruang 323'],
            ['day' => 'Jumat', 'starts_at' => '08:00', 'ends_at' => '15:50', 'subject' => $subject1, 'teacher' => $teacher1, 'room' => 'Ruang Imobi'],
        ];

        foreach ($scheduleData as $item) {
            Schedule::create([
                'class_id' => $class->id,
                'subject_id' => $item['subject']->id,
                'teacher_id' => $item['teacher']->id,
                'day' => $item['day'],
                'starts_at' => $item['starts_at'],
                'ends_at' => $item['ends_at'],
                'room' => $item['room'],
            ]);
        }

        $exam = Exam::create([
            'title' => 'Ujian Dasar Pemrograman Web',
            'subject_id' => $subject1->id,
            'description' => 'Pilih satu jawaban yang paling tepat.',
            'duration_minutes' => 30,
            'is_published' => true,
        ]);

        $questions = [
            [
                'question' => 'Apa fungsi tag title dalam HTML?',
                'options' => ['Judul halaman', 'Menampilkan gambar', 'Membuat tabel'],
                'answer' => 'Judul halaman',
            ],
            [
                'question' => 'Bahasa untuk mengatur tampilan halaman web?',
                'options' => ['SQL', 'CSS', 'JSON'],
                'answer' => 'CSS',
            ],
            [
                'question' => 'Kepanjangan HTML?',
                'options' => ['HyperText Markup Language', 'HighText Machine Language', 'HomeText Markup Language'],
                'answer' => 'HyperText Markup Language',
            ],
        ];

        foreach ($questions as $item) {
            ExamQuestion::create([
                'exam_id' => $exam->id,
                'question' => $item['question'],
                'options' => $item['options'],
                'correct_answer' => $item['answer'],
            ]);
        }
    }
}
