<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;
use App\Models\QuizAttempt;
use App\Models\QuizAttemptQuestion;
use Illuminate\Support\Facades\DB;
use App\Models\QuestionOption;
use App\Models\StudentAnswer;
use App\Models\QuizAttemptOption;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $student = auth()->user()->student;
        $search = $request->search;

        $quizzes = Quiz::with(['subject', 'teacher.user', 'classrooms'])
            ->whereHas('classrooms', fn($query) => $query->where('classroom_id', $student->classroom_id))
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhereHas('subject', fn($subject) => $subject->where('name', 'like', "%{$search}%"));
                });
            })
            ->where(fn($query) => $query->where('status', 'aktif')->orWhere('status', 'nonaktif'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('siswa.quizzes.index', compact('quizzes', 'search'));
    }

    public function show(Quiz $quiz)
    {
        $student = auth()->user()->student;

        abort_if(!$quiz->classrooms()->where('classroom_id', $student->classroom_id)->exists(), 403);

        $quiz->load(['subject', 'teacher.user', 'quizQuestions.question']);

        $attemptUsed = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->whereIn('status', ['submitted', 'timeout'])
            ->count();

        $attemptLimitReached = $attemptUsed >= $quiz->max_attempt;

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->where('status', 'ongoing')
            ->first();

        if ($attempt) {
            return redirect()->route('siswa.quizzes.attempt', $attempt);
        }

        return view('siswa.quizzes.show', compact('quiz', 'attemptUsed', 'attemptLimitReached'));
    }

    public function start(Quiz $quiz)
    {
        $student = auth()->user()->student;

        $attemptUsed = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->whereIn('status', ['submitted', 'timeout'])
            ->count();

        abort_if($attemptUsed >= $quiz->max_attempt, 403, 'Percobaan quiz telah habis.');
        abort_if(!$quiz->classrooms()->where('classroom_id', $student->classroom_id)->exists(), 403);
        abort_if($quiz->status != 'aktif', 403, 'Quiz belum dipublikasikan.');
        abort_if(now()->lt($quiz->start_time), 403, 'Quiz belum dimulai.');
        abort_if(now()->gt($quiz->end_time), 403, 'Waktu quiz telah berakhir.');

        $attempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('student_id', $student->id)
            ->where('status', 'ongoing')
            ->first();

        if ($attempt) {
            $endTime = $attempt->started_at->copy()->addMinutes($quiz->duration);

            if (now()->gte($endTime)) {
                return $this->submit($attempt);
            }

            return redirect()->route('siswa.quizzes.attempt', $attempt);
        }

        DB::transaction(function () use (&$attempt, $quiz, $student) {
            $attempt = QuizAttempt::create([
                'quiz_id'        => $quiz->id,
                'student_id'     => $student->id,
                'score'          => 0,
                'attempt_number' => QuizAttempt::where('quiz_id', $quiz->id)->where('student_id', $student->id)->count() + 1,
                'started_at'     => now(),
                'status'         => 'ongoing',
                'warning_count'  => 0,
            ]);

            foreach ($quiz->quizQuestions->shuffle()->values() as $index => $item) {
                $attemptQuestion = QuizAttemptQuestion::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id'     => $item->question_id,
                    'question_order'  => $index + 1,
                ]);

                $options = QuestionOption::where('question_id', $item->question_id)->get()->shuffle()->values();

                foreach ($options as $i => $option) {
                    QuizAttemptOption::create([
                        'quiz_attempt_question_id' => $attemptQuestion->id,
                        'question_option_id'       => $option->id,
                        'option_order'             => $i + 1,
                    ]);
                }
            }
        });

        return redirect()->route('siswa.quizzes.attempt', $attempt);
    }

    public function attempt(QuizAttempt $quizAttempt)
    {
        return redirect()->route('siswa.quizzes.question', ['quizAttempt' => $quizAttempt, 'number' => 1]);
    }

    public function question(QuizAttempt $quizAttempt, $number)
    {
        abort_if($quizAttempt->student_id != auth()->user()->student->id, 403);
        abort_if($quizAttempt->status != 'ongoing', 403);

        $quizAttempt->load(['quiz', 'questions.options.option', 'answers']);
        $totalQuestion = $quizAttempt->questions->count();

        abort_if($number < 1 || $number > $totalQuestion, 404);

        $currentQuestion = $quizAttempt->questions[$number - 1];
        $answeredQuestions = StudentAnswer::where('quiz_attempt_id', $quizAttempt->id)->pluck('question_id')->toArray();
        $endTime = $quizAttempt->started_at->copy()->addMinutes($quizAttempt->quiz->duration)->timestamp;

        return view('siswa.quizzes.attempt', compact('quizAttempt', 'currentQuestion', 'number', 'totalQuestion', 'answeredQuestions', 'endTime'));
    }

    public function saveAnswer(Request $request, QuizAttempt $quizAttempt)
    {
        abort_if($quizAttempt->student_id != auth()->user()->student->id, 403);
        abort_if($quizAttempt->status != 'ongoing', 403);

        $request->validate([
            'question_id' => 'required|exists:questions,id',
            'option_id'   => 'required|exists:question_options,id',
        ]);

        $option = QuestionOption::findOrFail($request->option_id);

        StudentAnswer::updateOrCreate(
            ['quiz_attempt_id' => $quizAttempt->id, 'question_id' => $request->question_id],
            ['question_option_id' => $option->id, 'is_correct' => $option->is_correct]
        );

        return response()->json(['success' => true]);
    }

    public function submit(QuizAttempt $quizAttempt)
    {
        abort_if($quizAttempt->student_id != auth()->user()->student->id, 403);

        if ($quizAttempt->status != 'ongoing') {
            return redirect()->route('siswa.results.index');
        }

        $score = StudentAnswer::where('quiz_attempt_id', $quizAttempt->id)
            ->where('is_correct', true)
            ->join('questions', 'questions.id', '=', 'student_answers.question_id')
            ->sum('questions.score');

        $quizAttempt->update([
            'score'        => $score,
            'submitted_at' => now(),
            'status'       => 'submitted',
        ]);

        return redirect()->route('siswa.results.index')->with('success', 'Quiz berhasil disubmit.');
    }

    public function warning(QuizAttempt $quizAttempt)
    {
        abort_if($quizAttempt->student_id != auth()->user()->student->id, 403);

        if ($quizAttempt->status != 'ongoing') {
            return response()->json();
        }

        $quizAttempt->increment('warning_count');
        $quizAttempt->refresh();

        if ($quizAttempt->warning_count >= 5) {
            $this->submit($quizAttempt);

            return response()->json([
                'submitted' => true,
                'redirect'  => route('siswa.results.index')
            ]);
        }

        return response()->json([
            'warning'   => $quizAttempt->warning_count,
            'submitted' => false
        ]);
    }
}
