<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subject;
use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $subjects = Subject::withCount(['teachers', 'questionCategories', 'quizzes'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('administrator.subjects.index', compact('subjects', 'search'));
    }

    public function create()
    {
        return view('administrator.subjects.create');
    }

    public function store(StoreSubjectRequest $request)
    {
        Subject::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('administrator.subjects.index')
            ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Subject $subject)
    {
        return view('administrator.subjects.edit', compact('subject'));
    }

    public function update(UpdateSubjectRequest $request, Subject $subject)
    {
        $subject->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('administrator.subjects.index')
            ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    public function destroy(Subject $subject)
    {
        if ($subject->teachers()->count() > 0 || $subject->questionCategories()->count() > 0 || $subject->quizzes()->count() > 0) {
            return redirect()
                ->route('administrator.subjects.index')
                ->with('error', 'Mata pelajaran masih digunakan sehingga tidak dapat dihapus.');
        }

        $subject->delete();

        return redirect()
            ->route('administrator.subjects.index')
            ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
