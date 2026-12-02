<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamResult;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with('subject')->where('is_published', true)->get();

        $done = ExamResult::where('user_id', auth()->id())
            ->pluck('exam_id')
            ->all();

        return view('exams.index', [
            'exams' => $exams,
            'done' => $done,
        ]);
    }

    public function show(Exam $exam)
    {
        if (! $exam->is_published) {
            return response('Ujian tidak ditemukan.', 404);
        }

        $exam->load('subject', 'questions');

        return view('exams.show', [
            'exam' => $exam,
        ]);
    }

    public function submit(Request $request, Exam $exam)
    {
        $exam->load('questions');

        $data = $request->validate([
            'answers' => 'nullable|array',
        ]);

        $answers = [];
        if (isset($data['answers'])) {
            $answers = $data['answers'];
        }

        $correct = 0;
        $wrong = 0;
        $blank = 0;

        foreach ($exam->questions as $question) {
            $userAnswer = null;
            if (isset($answers[$question->id])) {
                $userAnswer = $answers[$question->id];
            }

            if (! $userAnswer) {
                $blank++;
            } elseif ($userAnswer === $question->correct_answer) {
                $correct++;
            } else {
                $wrong++;
            }
        }

        $totalQuestions = $exam->questions->count();
        if ($totalQuestions > 0) {
            $score = round(100 * $correct / $totalQuestions);
        } else {
            $score = 0;
        }

        $result = ExamResult::create([
            'user_id' => auth()->id(),
            'exam_id' => $exam->id,
            'score' => $score,
            'correct_count' => $correct,
            'wrong_count' => $wrong,
            'blank_count' => $blank,
            'answers' => $answers,
        ]);

        return redirect()->route('result', $result);
    }

    public function result(ExamResult $result)
    {
        $user = auth()->user();

        if ($result->user_id !== $user->id && $user->role !== 'admin') {
            return response('Anda tidak punya akses.', 403);
        }

        $result->load('exam.subject');

        return view('exams.result', [
            'result' => $result,
        ]);
    }
}
