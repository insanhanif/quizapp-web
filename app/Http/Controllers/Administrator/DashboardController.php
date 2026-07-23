<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        return view('administrator.dashboard', [
            'teacherCount' => Teacher::count(),
            'studentCount' => Student::count(),
            'classroomCount' => Classroom::count(),
            'subjectCount' => Subject::count(),
        ]);
    }
}
