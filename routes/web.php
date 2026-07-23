<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Administrator\DashboardController as AdministratorDashboardController;
use App\Http\Controllers\Administrator\TeacherController;
use App\Http\Controllers\Administrator\StudentController;
use App\Http\Controllers\Administrator\ClassroomController;
use App\Http\Controllers\Administrator\SubjectController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\QuestionCategoryController;
use App\Http\Controllers\Guru\QuestionController;
use App\Http\Controllers\Guru\QuizController;
use App\Http\Controllers\Guru\ResultController as GuruResultController;
use App\Http\Controllers\Guru\DashboardAnalyticsController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\QuizController as StudentQuizController;
use App\Http\Controllers\Siswa\ResultController;

use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'administrator' => redirect()->route('administrator.dashboard'),
            'guru' => redirect()->route('guru.dashboard'),
            'siswa' => redirect()->route('siswa.dashboard'),
            default => view('landing'),
        };
    }
    return view('landing');
});

// Administrator
Route::middleware(['auth', 'role:administrator'])
    ->prefix('administrator')
    ->name('administrator.')
    ->group(function () {
        Route::get('/dashboard', [AdministratorDashboardController::class, 'index'])->name('dashboard');

        // Master Data
        Route::resource('teachers', TeacherController::class);
        Route::resource('students', StudentController::class);
        Route::resource('classrooms', ClassroomController::class);
        Route::resource('subjects', SubjectController::class);

        // Export Excel
        Route::get('teachers/export/excel', [TeacherController::class, 'exportExcel'])->name('teachers.export.excel');
        Route::get('students/export/excel', [StudentController::class, 'exportExcel'])->name('students.export.excel');

        // Export PDF
        Route::get('teachers/export/pdf', [TeacherController::class, 'exportPdf'])->name('teachers.export.pdf');
        Route::get('students/export/pdf', [StudentController::class, 'exportPdf'])->name('students.export.pdf');
    });

// Guru
Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');

        // Kategori & Bank Soal
        Route::resource('question-categories', QuestionCategoryController::class);
        Route::get('/questions', [QuestionController::class, 'index'])->name('questions.index');
        Route::get('/questions/category/{questionCategory}', [QuestionController::class, 'show'])->name('questions.show');
        Route::get('/questions/category/{questionCategory}/create', [QuestionController::class, 'create'])->name('questions.create');
        Route::post('/questions/category/{questionCategory}', [QuestionController::class, 'store'])->name('questions.store');
        Route::get('/questions/{question}/edit', [QuestionController::class, 'edit'])->name('questions.edit');
        Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
        Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

        // Kuis
        Route::resource('quizzes', QuizController::class)->except(['destroy']);
        Route::get('/quizzes/{quiz}/questions', [QuizController::class, 'questions'])->name('quizzes.questions');
        Route::put('/quizzes/{quiz}/questions', [QuizController::class, 'updateQuestions'])->name('quizzes.questions.update');
        Route::delete('/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('quizzes.destroy');

        // Halaman Hasil & Analytics
        Route::get('/results', [GuruResultController::class, 'index'])->name('results.index');
        Route::get('/results/{quiz}', [GuruResultController::class, 'show'])->name('results.show');
        Route::get('/results/attempt/{quizAttempt}', [GuruResultController::class, 'detail'])->name('results.detail');
        Route::get('/results/review/{quizAttempt}', [GuruResultController::class, 'review'])->name('results.review');
        Route::get('/dashboard/analytics', [DashboardAnalyticsController::class, 'index'])->name('dashboard.analytics');

        // Export Data
        Route::get('results/{quiz}/export/excel', [GuruResultController::class, 'exportExcel'])->name('results.export.excel');
        Route::get('results/{quiz}/export/pdf', [GuruResultController::class, 'exportPdf'])->name('results.export.pdf');
    });

// Siswa
Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/quizzes', [StudentQuizController::class, 'index'])->name('quizzes.index');
        Route::get('/quizzes/{quiz}', [StudentQuizController::class, 'show'])->name('quizzes.show');
        Route::post('/quizzes/{quiz}/start', [StudentQuizController::class, 'start'])->name('quizzes.start');
        Route::get('/attempts/{quizAttempt}', [StudentQuizController::class, 'attempt'])->name('quizzes.attempt');
        Route::get('/attempts/{quizAttempt}/question/{number}', [StudentQuizController::class, 'question'])->name('quizzes.question');
        Route::post('/attempts/{quizAttempt}/answer', [StudentQuizController::class, 'saveAnswer'])->name('quizzes.answer');
        Route::post('/attempts/{quizAttempt}/submit', [StudentQuizController::class, 'submit'])->name('quizzes.submit');
        Route::post('/attempts/{quizAttempt}/warning', [StudentQuizController::class, 'warning'])->name('quizzes.warning');

        // Hasil & Review Siswa
        Route::get('/results', [ResultController::class, 'index'])->name('results.index');
        Route::get('/results/{quizAttempt}', [ResultController::class, 'show'])->name('results.show');
        Route::get('/results/{quizAttempt}/review', [ResultController::class, 'review'])->name('results.review');
    });

require __DIR__ . '/auth.php';