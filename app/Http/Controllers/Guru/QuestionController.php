<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\QuestionCategory;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Http\Requests\StoreQuestionRequest;
use App\Http\Requests\UpdateQuestionRequest;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $categories = QuestionCategory::with(['subject'])
            ->withCount('questions')
            ->where('teacher_id', auth()->user()->teacher->id)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('subject', fn($subject) => $subject->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('guru.questions.index', compact('categories', 'search'));
    }

    public function show(QuestionCategory $questionCategory)
    {
        abort_if($questionCategory->teacher_id != auth()->user()->teacher->id, 403);

        $questions = Question::where('question_category_id', $questionCategory->id)->orderBy('id')->paginate(10);
        $totalScore = Question::where('question_category_id', $questionCategory->id)->sum('score');

        return view('guru.questions.show', [
            'category'   => $questionCategory,
            'questions'  => $questions,
            'totalScore' => $totalScore,
        ]);
    }

    public function create(QuestionCategory $questionCategory)
    {
        abort_if($questionCategory->teacher_id != auth()->user()->teacher->id, 403);

        return view('guru.questions.create', ['category' => $questionCategory]);
    }

    public function store(StoreQuestionRequest $request, QuestionCategory $questionCategory)
    {
        abort_if($questionCategory->teacher_id != auth()->user()->teacher->id, 403);

        DB::transaction(function () use ($request, $questionCategory) {
            $question = Question::create([
                'question_category_id' => $questionCategory->id,
                'question'             => $request->question,
                'discussion'           => $request->discussion,
                'score'                => $request->score,
            ]);

            foreach (['A', 'B', 'C', 'D', 'E'] as $label) {
                $question->options()->create([
                    'option_label' => $label,
                    'option_text'  => $request->input('option_' . strtolower($label)),
                    'is_correct'   => $request->correct_answer == $label,
                ]);
            }
    });

        return redirect()
            ->route('guru.questions.show', $questionCategory)
            ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(Question $question)
    {
        $question->load(['category', 'options']);
        abort_if($question->category->teacher_id != auth()->user()->teacher->id, 403);

        return view('guru.questions.edit', [
            'question' => $question,
            'category' => $question->category,
        ]);
    }

    public function update(UpdateQuestionRequest $request, Question $question)
    {
        abort_if($question->category->teacher_id != auth()->user()->teacher->id, 403);

        DB::transaction(function () use ($request, $question) {
            $question->update([
                'question'   => $request->question,
                'discussion' => $request->discussion,
                'score'      => $request->score,
            ]);

            foreach ($question->options as $option) {
                $field = 'option_' . strtolower($option->option_label);
                $option->update([
                    'option_text' => $request->$field,
                    'is_correct'  => $request->correct_answer === $option->option_label,
                ]);
            }
    });

        return redirect()
            ->route('guru.questions.show', $question->category)
            ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Question $question)
    {
        abort_if($question->category->teacher_id != auth()->user()->teacher->id, 403);

        DB::transaction(function () use ($question) {
            $question->options()->delete();
            $question->delete();
        });

        return redirect()
            ->route('guru.questions.show', $question->category)
            ->with('success', 'Soal berhasil dihapus.');
    }
}