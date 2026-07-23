<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Classroom;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Exports\StudentsExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $students = Student::with([
            'user',
            'classroom'
        ])
            ->when($search, function ($query) use ($search) {
                $query->where('nis', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            })
            ->orderBy(
                User::select('name')
                    ->whereColumn('users.id', 'students.user_id')
            )
            ->paginate(10)
            ->withQueryString();

        return view('administrator.students.index', compact('students', 'search'));
    }

    public function exportExcel()
    {
        return Excel::download(new StudentsExport, 'data-siswa.xlsx');
    }

    public function exportPdf()
    {
        $students = Student::with(['user', 'classroom'])
            ->orderBy('nis')
            ->get();

        $pdf = Pdf::loadView('administrator.students.export-pdf',compact('students'));

        return $pdf->download('data-siswa.pdf');
    }

    public function create()
    {
        $classrooms = Classroom::orderBy('name')->get();

        return view('administrator.students.create', compact('classrooms'));
    }

    public function store(StoreStudentRequest $request)
    {
        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'siswa',
            ]);

            $user->student()->create([
                'classroom_id' => $request->classroom_id,
                'nis' => $request->nis,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);
    });

        return redirect()
            ->route('administrator.students.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show() {}

    public function edit(Student $student)
    {
        $student->load(['user', 'classroom']);
        $classrooms = Classroom::orderBy('name')->get();

        return view('administrator.students.edit', compact('student', 'classrooms'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        DB::transaction(function () use ($request, $student) {
            $student->user->update([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->filled('password')
                    ? Hash::make($request->password)
                    : $student->user->password,
            ]);

            $student->update([
                'classroom_id' => $request->classroom_id,
                'nis' => $request->nis,
                'gender' => $request->gender,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);
    });

        return redirect()
            ->route('administrator.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        DB::transaction(function () use ($student) {
            $user = $student->user;
            $student->delete();
            $user->delete();
        });

        return redirect()
            ->route('administrator.students.index')
            ->with('success', 'Siswa berhasil dihapus.');
    }
}