<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Quiz;
use App\Models\Subject;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use App\Models\StudentAnswer;
use App\Models\Question;

class DashboardAnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user()->teacher;
        $subjectId = $request->subject;
        $classroomId = $request->classroom;
        $quizId = $request->quiz;

        $quizzes = Quiz::where('teacher_id', $teacher->id)
            ->when($subjectId, function ($q) use ($subjectId) {
                $q->where('subject_id', $subjectId);
            })
            ->get();

        $subjects = Subject::whereIn('id', Quiz::where('teacher_id', $teacher->id)->pluck('subject_id'))->get();
        $classrooms = Classroom::orderBy('name')->get();

        $attempts = QuizAttempt::query()
            ->whereHas('quiz', function ($q) use ($teacher, $subjectId, $quizId) {
                $q->where('teacher_id', $teacher->id);

                if ($subjectId) {
                    $q->where('subject_id', $subjectId);
                }

                if ($quizId) {
                    $q->where('id', $quizId);
                }
            })
            ->when($classroomId, function ($q) use ($classroomId) {
                $q->whereHas('student', function ($student) use ($classroomId) {
                    $student->where('classroom_id', $classroomId);
                });
            })
            ->where('status', 'submitted')
            ->whereRaw('
                id = (
                    SELECT MAX(qa.id)
                    FROM quiz_attempts qa
                    WHERE qa.student_id = quiz_attempts.student_id
                    AND qa.quiz_id = quiz_attempts.quiz_id
                    AND qa.status = "submitted"
                )
            ')
            ->with(['quiz', 'student.user', 'student.classroom', 'answers.question.options']);

        $totalQuiz = $quizzes->count();
        $activeQuiz = Quiz::where('teacher_id', $teacher->id)->where('status', 'aktif')->count();
        $totalParticipant = (clone $attempts)->count();
        $averageScore = round((clone $attempts)->avg('score') ?? 0, 2);

        $distribution = [
            '90-100' => 0,
            '80-89'  => 0,
            '70-79'  => 0,
            '60-69'  => 0,
            '<60'    => 0,
        ];

        foreach ((clone $attempts)->get() as $attempt) {
            $score = $attempt->score;
            if ($score >= 90) {
                $distribution['90-100']++;
            } elseif ($score >= 80) {
                $distribution['80-89']++;
            } elseif ($score >= 70) {
                $distribution['70-79']++;
            } elseif ($score >= 60) {
                $distribution['60-69']++;
            } else {
                $distribution['<60']++;
            }
        }

        $ranking = (clone $attempts)->orderByDesc('score')->take(5)->get();
        $questionAnalysis = collect();

        $questions = Question::whereHas('quizQuestions', function ($query) use ($teacher, $subjectId, $quizId) {
            $query->whereHas('quiz', function ($quiz) use ($teacher, $subjectId, $quizId) {
                $quiz->where('teacher_id', $teacher->id);

                if ($subjectId) {
                    $quiz->where('subject_id', $subjectId);
                }

                if ($quizId) {
                    $quiz->where('id', $quizId);
                }
            });
        })->with('options')->get();

        foreach ($questions as $question) {
            $answers = StudentAnswer::where('question_id', $question->id)
                ->whereIn('quiz_attempt_id', (clone $attempts)->pluck('id'))
                ->get();

            $totalAnswer = $answers->count();
            $correctAnswer = $answers->where('is_correct', true)->count();
            $wrongAnswer = $totalAnswer - $correctAnswer;
            $correctPercent = $totalAnswer > 0 ? round(($correctAnswer / $totalAnswer) * 100, 1) : 0;

            if ($correctPercent >= 80) {
                $level = 'Mudah';
                $badge = 'success';
            } elseif ($correctPercent >= 60) {
                $level = 'Sedang';
                $badge = 'warning';
            } else {
                $level = 'Sulit';
                $badge = 'danger';
            }

            $optionStatistic = collect();
            foreach ($question->options as $option) {
                $selected = $answers->where('question_option_id', $option->id)->count();
                $optionStatistic->push([
                    'id'      => $option->id,
                    'label'   => $option->option_label,
                    'text'    => $option->option_text,
                    'count'   => $selected,
                    'correct' => $option->is_correct,
                ]);
            }

            $questionAnalysis->push([
                'question' => $question,
                'correct'  => $correctAnswer,
                'wrong'    => $wrongAnswer,
                'percent'  => $correctPercent,
                'level'    => $level,
                'badge'    => $badge,
                'options'  => $optionStatistic,
            ]);
        }

        $hardest = $questionAnalysis->sortBy('percent')->first();
        $easiest = $questionAnalysis->sortByDesc('percent')->first();

        $classAnalytics = collect();
        $classroomsData = Classroom::with('students.user')->get();

        foreach ($classroomsData as $classroom) {
            $classAttempts = (clone $attempts)
                ->whereHas('student', fn($student) => $student->where('classroom_id', $classroom->id))
                ->get();

            if ($classAttempts->isEmpty()) {
                continue;
            }

            $average = round($classAttempts->avg('score'), 2);
            $highest = $classAttempts->max('score');
            $lowest = $classAttempts->min('score');

            if ($average >= 85) {
                $status = 'Sangat Baik';
                $color = 'success';
            } elseif ($average >= 70) {
                $status = 'Baik';
                $color = 'warning';
            } else {
                $status = 'Perlu Pendampingan';
                $color = 'danger';
            }

            $classAnalytics->push([
                'classroom'   => $classroom,
                'participant' => $classAttempts->count(),
                'average'     => $average,
                'highest'     => $highest,
                'lowest'      => $lowest,
                'status'      => $status,
                'color'       => $color,
            ]);
        }

        $classAnalytics = $classAnalytics->sortByDesc('average')->values();

        $studentAnalytics = (clone $attempts)
            ->with(['student.user', 'student.classroom', 'quiz'])
            ->orderByDesc('score')
            ->get()
            ->groupBy('student_id')
            ->map(function ($attempts) {
                return [
                    'student'   => $attempts->first()->student,
                    'average'   => round($attempts->avg('score'), 2),
                    'highest'   => $attempts->max('score'),
                    'lowest'    => $attempts->min('score'),
                    'totalQuiz' => $attempts->count(),
                    'history'   => $attempts,
                ];
            })
            ->sortByDesc('average')
            ->values();

        $topStudents = $studentAnalytics->take(5);
        $needAttention = $studentAnalytics->filter(fn($item) => $item['average'] < 75)->values();
        $classRanking = $classAnalytics->sortByDesc('average')->values();

        return view('guru.dashboard-analytics', compact(
            'subjects',
            'classrooms',
            'quizzes',
            'totalQuiz',
            'activeQuiz',
            'totalParticipant',
            'averageScore',
            'distribution',
            'ranking',
            'questionAnalysis',
            'hardest',
            'easiest',
            'classAnalytics',
            'studentAnalytics',
            'topStudents',
            'needAttention',
            'classRanking'
        ));
    }
}
