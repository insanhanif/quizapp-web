<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTeacherRequest;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UpdateTeacherRequest;
use App\Exports\TeachersExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $teachers = Teacher::with(['user', 'subjects'])
            ->when($search, function ($query) use ($search) {
                $query->where('nip', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            })
            ->orderBy(
                User::select('name')->whereColumn('users.id', 'teachers.user_id')
            )
            ->paginate(10)
            ->withQueryString();

        return view('administrator.teachers.index', compact('teachers', 'search'));
    }

    public function exportExcel()
    {
        return Excel::download(new TeachersExport, 'data-guru.xlsx');
    }

    public function exportPdf()
    {
        $teachers = Teacher::with(['user', 'subjects'])
            ->orderBy(
                User::select('name')->whereColumn('users.id', 'teachers.user_id')
            )
            ->get();

        $pdf = Pdf::loadView('administrator.teachers.export-pdf', compact('teachers'));

        return $pdf->download('data-guru.pdf');
    }

    public function create()
    {
        $subjects = Subject::orderBy('name')->get();

        return view('administrator.teachers.create', compact('subjects'));
    }

    public function store(StoreTeacherRequest $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'guru',
            ]);

            $teacher = $user->teacher()->create([
                'nip' => $request->nip,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            $teacher->subjects()->sync($request->subjects);
    });

        return redirect()
            ->route('administrator.teachers.index')
            ->with('success', 'Guru berhasil ditambahkan.');
    }

    public function show() {}

    public function edit(Teacher $teacher)
    {
        $teacher->load(['user', 'subjects']);
        $subjects = Subject::orderBy('name')->get();

        return view('administrator.teachers.edit', compact('teacher', 'subjects'));
    }

    public function update(UpdateTeacherRequest $request, Teacher $teacher)
    {
        DB::transaction(function () use ($request, $teacher) {
            $teacher->user->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->filled('password')
                    ? Hash::make($request->password)
                    : $teacher->user->password,
            ]);

            $teacher->update([
                'nip' => $request->nip,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            $teacher->subjects()->sync($request->subjects);
    });

        return redirect()
            ->route('administrator.teachers.index')
            ->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            $teacher->subjects()->detach();
            $user = $teacher->user;
            $teacher->delete();
            $user->delete();
        });

        return redirect()
            ->route('administrator.teachers.index')
            ->with('success', 'Guru berhasil dihapus.');
    }
}