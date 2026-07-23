<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuizAttempt;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $student = auth()->user()->student;
        $search = $request->search;

        $latestAttemptIds = QuizAttempt::selectRaw('MAX(id)')
            ->whereColumn('quiz_attempts.student_id', 'student_id')
            ->whereColumn('quiz_attempts.quiz_id', 'quiz_id')
            ->where('status', 'submitted')
            ->groupBy('student_id', 'quiz_id');

        $attempts = QuizAttempt::with('quiz.subject')
            ->where('student_id', $student->id)
            ->whereIn('id', $latestAttemptIds)
            ->when($search, fn($query) => $query->whereHas('quiz', fn($q) => $q->where('title', 'like', "%{$search}%")))
            ->latest('submitted_at')
            ->paginate(10)
            ->withQueryString();

        return view('siswa.results.index', compact('attempts', 'search'));
    }

    public function show(QuizAttempt $quizAttempt)
    {
        abort_if($quizAttempt->student_id != auth()->user()->student->id, 403);

        $quizAttempt->load(['quiz.subject', 'answers.question', 'answers.questionOption']);

        $correct = $quizAttempt->answers->where('is_correct', true)->count();
        $wrong = $quizAttempt->answers->where('is_correct', false)->count();
        $duration = '-';

        if ($quizAttempt->submitted_at) {
            $seconds = $quizAttempt->started_at->diffInSeconds($quizAttempt->submitted_at);
            $hours = floor($seconds / 3600);
            $minutes = floor(($seconds % 3600) / 60);
            $secs = $seconds % 60;

            if ($hours > 0) {
                $duration = "{$hours} Jam {$minutes} Menit {$secs} Detik";
            } elseif ($minutes > 0) {
                $duration = "{$minutes} Menit {$secs} Detik";
            } else {
                $duration = "{$secs} Detik";
            }
        }

        return view('siswa.results.show', compact('quizAttempt', 'correct', 'wrong', 'duration'));
    }

    public function review(QuizAttempt $quizAttempt)
    {
        abort_if($quizAttempt->student_id != auth()->user()->student->id, 403);

        if (now()->lt($quizAttempt->quiz->end_time)) {
            return redirect()
                ->route('siswa.results.show', $quizAttempt)
                ->with('error', 'Review jawaban hanya dapat dilihat setelah sesi kuis berakhir.');
        }

        $quizAttempt->load([
            'quiz',
            'questions.question',
            'questions.options.option',
            'answers'
        ]);

        return view('results.review', compact('quizAttempt'));
    }
}
