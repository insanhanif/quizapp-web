<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\QuizAttempt;
use App\Exports\QuizResultExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user()->teacher;
        $search = $request->search;

        $quizzes = Quiz::with('subject')
            ->where('teacher_id', $teacher->id)
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $quizzes->getCollection()->transform(function ($quiz) {
            $latestAttempts = QuizAttempt::where('quiz_id', $quiz->id)
                ->where('status', 'submitted')
                ->selectRaw('MAX(id) as id')
                ->groupBy('student_id');
            $attempts = QuizAttempt::whereIn('id', $latestAttempts)->get();
            $quiz->total_participant = $attempts->count();
            $quiz->average_score = round($attempts->avg('score') ?? 0, 2);
            return $quiz;
        });

        return view('guru.results.index', compact('quizzes', 'search'));
    }

    public function exportExcel(Quiz $quiz)
    {
        return Excel::download(
            new QuizResultExport($quiz),
            'hasil-quiz-' . Str::slug($quiz->title) . '.xlsx'
        );
    }

    public function exportPdf(Quiz $quiz)
    {
        $results = QuizAttempt::with([
            'student.user',
            'student.classroom',
            'quiz'
        ])
            ->where('quiz_id', $quiz->id)
            ->where('status', 'submitted')
            ->join('students', 'quiz_attempts.student_id', '=', 'students.id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->orderBy('users.name')
            ->orderBy('quiz_attempts.attempt_number')
            ->select('quiz_attempts.*')
            ->get();

        $pdf = Pdf::loadView('guru.results.export-pdf', compact('quiz', 'results'));

        return $pdf->download('hasil-quiz-' . Str::slug($quiz->title) . '.pdf');
    }

    public function show(Request $request, Quiz $quiz)
    {
        abort_if($quiz->teacher_id != auth()->user()->teacher->id, 403);

        $search = $request->search;

        $latestAttemptIds = QuizAttempt::selectRaw('MAX(id) as id')
            ->where('quiz_id', $quiz->id)
            ->where('status', 'submitted')
            ->groupBy('student_id');

        $attempts = QuizAttempt::with([
            'student.user',
            'student.classroom'
        ])
            ->whereIn('id', $latestAttemptIds)
            ->when($search, function ($query) use ($search) {
                $query->whereHas('student.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->latest('submitted_at')
            ->paginate(10)
            ->through(function ($attempt) use ($quiz) {

                $attempt->attempt_count = QuizAttempt::where('quiz_id', $quiz->id)
                    ->where('student_id', $attempt->student_id)
                    ->where('status', 'submitted')
                    ->count();

                return $attempt;
            })
            ->withQueryString();

        return view('guru.results.show', compact('quiz', 'attempts', 'search'));
    }

    public function detail(QuizAttempt $quizAttempt)
    {
        abort_if($quizAttempt->quiz->teacher_id != auth()->user()->teacher->id, 403);

        $quizAttempt->load(['quiz.subject', 'student.user', 'student.classroom', 'answers']);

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

        return view('guru.results.detail', compact('quizAttempt', 'correct', 'wrong', 'duration'));
    }

    public function review(QuizAttempt $quizAttempt)
    {
        abort_if($quizAttempt->quiz->teacher_id != auth()->user()->teacher->id, 403);

        $quizAttempt->load([
            'student.user',
            'student.classroom',
            'quiz',
            'questions.question',
            'questions.options.option',
            'answers'
        ]);

        return view('results.review', compact('quizAttempt'));
    }
}
