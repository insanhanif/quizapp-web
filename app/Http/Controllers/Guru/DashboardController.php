<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\QuestionCategory;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = auth()->user()->teacher;

        $categoryCount = QuestionCategory::where('teacher_id', $teacher->id)->count();

        $questionCount = Question::whereHas('category', fn($query) => $query->where('teacher_id', $teacher->id))->count();

        $quizCount = Quiz::where('teacher_id', $teacher->id)->count();

        $latestAttemptIds = QuizAttempt::selectRaw('MAX(id) as id')
            ->where('status', 'submitted')
            ->whereHas('quiz', function ($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->groupBy('quiz_id', 'student_id');

        $resultCount = QuizAttempt::whereIn('id', $latestAttemptIds)->count();

        return view('guru.dashboard', compact('categoryCount', 'questionCount', 'quizCount', 'resultCount'));
    }
}
