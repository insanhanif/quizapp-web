<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuestionCategoryRequest;
use App\Http\Requests\UpdateQuestionCategoryRequest;
use App\Models\QuestionCategory;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Models\Teacher;

class QuestionCategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $categories = QuestionCategory::with(['subject', 'teacher.user'])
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

        return view('guru.question-categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        $subjects = auth()->user()->teacher->subjects()->orderBy('name')->get();

        return view('guru.question-categories.create', compact('subjects'));
    }

    public function store(StoreQuestionCategoryRequest $request)
    {
        QuestionCategory::create([
            'teacher_id'  => auth()->user()->teacher->id,
            'subject_id'  => $request->subject_id,
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('guru.question-categories.index')
            ->with('success', 'Kategori soal berhasil ditambahkan.');
    }

    public function edit(QuestionCategory $questionCategory)
    {
        abort_if($questionCategory->teacher_id !== auth()->user()->teacher->id, 403);

        $subjects = auth()->user()->teacher->subjects()->orderBy('name')->get();

        return view('guru.question-categories.edit', compact('questionCategory', 'subjects'));
    }

    public function update(UpdateQuestionCategoryRequest $request, QuestionCategory $questionCategory)
    {
        abort_if($questionCategory->teacher_id !== auth()->user()->teacher->id, 403);

        $questionCategory->update([
            'subject_id'  => $request->subject_id,
            'name'        => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('guru.question-categories.index')
            ->with('success', 'Kategori soal berhasil diperbarui.');
    }

    public function destroy(QuestionCategory $questionCategory)
    {
        abort_if($questionCategory->teacher_id !== auth()->user()->teacher->id, 403);

        $questionCategory->delete();

        return redirect()
            ->route('guru.question-categories.index')
            ->with('success', 'Kategori soal berhasil dihapus.');
    }
}
