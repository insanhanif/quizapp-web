<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizAttempt;

class DashboardController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;

        $latestAttempts = QuizAttempt::where('student_id', $student->id)
            ->where('status', 'submitted')
            ->whereRaw('id = (
                SELECT MAX(qa.id)
                FROM quiz_attempts qa
                WHERE qa.student_id = quiz_attempts.student_id
                AND qa.quiz_id = quiz_attempts.quiz_id
                AND qa.status = "submitted"
            )');

        $totalQuiz = Quiz::whereHas('classrooms', fn($query) => $query->where('classroom_id', $student->classroom_id))
            ->where('status', 'aktif')
            ->where('end_time', '>=', now())
            ->count();

        $completedQuiz = (clone $latestAttempts)->count();
        $pendingQuiz = max($totalQuiz - $completedQuiz, 0);
        $averageScore = (clone $latestAttempts)->avg('score');

        return view('siswa.dashboard', [
            'student'       => $student,
            'totalQuiz'     => $totalQuiz,
            'pendingQuiz'   => $pendingQuiz,
            'completedQuiz' => $completedQuiz,
            'averageScore'  => round($averageScore ?? 0, 1),
        ]);
    }
}
