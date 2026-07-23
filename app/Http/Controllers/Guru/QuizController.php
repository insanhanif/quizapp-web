<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\QuestionCategory;
use App\Http\Requests\StoreQuizRequest;
use Illuminate\Support\Facades\DB;
use App\Models\Question;
use App\Http\Requests\UpdateQuizRequest;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $quizzes = Quiz::with(['subject', 'classrooms', 'questions'])
            ->withCount('attempts')
            ->where('teacher_id', auth()->user()->teacher->id)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhereHas('subject', fn($subject) => $subject->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('guru.quizzes.index', compact('quizzes', 'search'));
    }

    public function create()
    {
        $teacher = auth()->user()->teacher;

        $subjects = $teacher->subjects()->orderBy('name')->get();
        $classrooms = Classroom::orderBy('name')->get();
        $categories = QuestionCategory::where('teacher_id', $teacher->id)->withCount('questions')->orderBy('name')->get();

        return view('guru.quizzes.create', compact('subjects', 'classrooms'));
    }

    public function store(StoreQuizRequest $request)
    {
        $teacher = auth()->user()->teacher;

        DB::transaction(function () use ($request, $teacher, &$quiz) {
            $quiz = Quiz::create([
                'teacher_id'  => $teacher->id,
                'subject_id'  => $request->subject_id,
                'title'       => $request->title,
                'description' => $request->description,
                'start_time'  => $request->start_time,
                'end_time'    => $request->end_time,
                'duration'    => $request->duration,
                'max_attempt' => $request->max_attempt,
                'status'      => $request->status,
            ]);

            $quiz->classrooms()->sync($request->classrooms);
        });

        return redirect()
            ->route('guru.quizzes.questions', $quiz)
            ->with('success', 'Quiz berhasil dibuat. Silakan pilih soal.');
    }

    public function questions(Request $request, Quiz $quiz)
    {
        abort_if($quiz->teacher_id != auth()->user()->teacher->id, 403);

        $search = $request->search;
        $category = $request->category;

        $categories = QuestionCategory::where('teacher_id', auth()->user()->teacher->id)->where('subject_id', $quiz->subject_id)->orderBy('name')->get();

        $questions = Question::with('category')
            ->whereHas('category', function ($query) use ($quiz) {
                $query->where('teacher_id', auth()->user()->teacher->id)
                    ->where('subject_id', $quiz->subject_id);
            })
            ->when($search, fn($query) => $query->where('question', 'like', "%{$search}%"))
            ->when($category, fn($query) => $query->where('question_category_id', $category))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        $quiz->load(['subject', 'questions']);

        return view('guru.quizzes.questions', compact('quiz', 'questions', 'categories', 'search', 'category'));
    }

    public function updateQuestions(Request $request, Quiz $quiz)
    {
        abort_if($quiz->teacher_id != auth()->user()->teacher->id, 403);

        $request->validate([
            'questions'   => 'nullable|array',
            'questions.*' => 'exists:questions,id',
        ]);

        $totalScore = Question::whereIn('id', $request->questions ?? [])->sum('score');

        if ($totalScore != 100) {
            return back()
                ->withInput()
                ->with('error', "Total bobot soal harus tepat 100. Saat ini total bobot adalah {$totalScore}.");
        }

        $quiz->questions()->sync($request->questions ?? []);

        return redirect()
            ->route('guru.quizzes.index')
            ->with('success', 'Soal quiz berhasil diperbarui.');
    }

    public function edit(Quiz $quiz)
    {
        abort_if($quiz->teacher_id != auth()->user()->teacher->id, 403);

        $quiz->load(['classrooms']);
        $subjects = auth()->user()->teacher->subjects()->orderBy('name')->get();
        $classrooms = Classroom::orderBy('name')->get();

        return view('guru.quizzes.edit', compact('quiz', 'subjects', 'classrooms'));
    }

    public function update(UpdateQuizRequest $request, Quiz $quiz)
    {
        abort_if($quiz->teacher_id != auth()->user()->teacher->id, 403);

        DB::transaction(function () use ($request, $quiz) {
            $quiz->update([
                'subject_id'  => $request->subject_id,
                'title'       => $request->title,
                'description' => $request->description,
                'start_time'  => $request->start_time,
                'end_time'    => $request->end_time,
                'duration'    => $request->duration,
                'max_attempt' => $request->max_attempt,
                'status'      => $request->status,
            ]);

            $quiz->classrooms()->sync($request->classrooms);
        });

        return redirect()
            ->route('guru.quizzes.index')
            ->with('success', 'Quiz berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz)
    {
        abort_if($quiz->teacher_id != auth()->user()->teacher->id, 403);

        if ($quiz->attempts()->exists()) {
            return back()->with('error', 'Quiz tidak dapat dihapus karena sudah pernah dikerjakan siswa.');
        }

        $quiz->delete();

        return redirect()
            ->route('guru.quizzes.index')
            ->with('success', 'Quiz berhasil dihapus.');
    }
}
