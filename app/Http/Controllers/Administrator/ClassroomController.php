<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Http\Requests\StoreClassroomRequest;
use App\Http\Requests\UpdateClassroomRequest;

class ClassroomController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $classrooms = Classroom::withCount('students')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('academic_year', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('administrator.classrooms.index', compact('classrooms', 'search'));
    }

    public function create()
    {
        return view('administrator.classrooms.create');
    }

    public function store(StoreClassroomRequest $request)
    {
        Classroom::create([
            'name' => $request->name,
            'academic_year' => $request->academic_year,
        ]);

        return redirect()
            ->route('administrator.classrooms.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Classroom $classroom)
    {
        return view('administrator.classrooms.edit', compact('classroom'));
    }

    public function update(UpdateClassroomRequest $request, Classroom $classroom)
    {
        $classroom->update([
            'name' => $request->name,
            'academic_year' => $request->academic_year,
        ]);

        return redirect()
            ->route('administrator.classrooms.index')
            ->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(Classroom $classroom)
    {
        if ($classroom->students()->count() > 0) {
            return redirect()
                ->route('administrator.classrooms.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki siswa.');
        }

        $classroom->delete();

        return redirect()
            ->route('administrator.classrooms.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}
