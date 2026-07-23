<?php

namespace App\Exports;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class QuizResultExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function __construct(
        protected Quiz $quiz
    ) {}

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Kelas',
            'Quiz',
            'Attempt',
            'Nilai',
            'Status',
            'Warning',
            'Durasi',
            'Tanggal Submit',
        ];
    }

    public function collection()
    {
        return QuizAttempt::with([
            'student.user',
            'student.classroom',
            'quiz'
        ])
            ->where('quiz_id', $this->quiz->id)
            ->where('status', 'submitted')
            ->join('students', 'quiz_attempts.student_id', '=', 'students.id')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->orderBy('users.name')
            ->orderBy('quiz_attempts.attempt_number')
            ->select('quiz_attempts.*')
            ->get()
            ->values()
            ->map(function ($item, $index) {

                $duration = '-';

                if ($item->submitted_at) {
                    $seconds = $item->started_at->diffInSeconds($item->submitted_at);
                    $minutes = floor($seconds / 60);
                    $secs = $seconds % 60;
                    $duration = "{$minutes} Menit {$secs} Detik";
                }

                return [
                    $index + 1,
                    $item->student->user->name,
                    $item->student->classroom->name,
                    $item->quiz->title,
                    $item->attempt_number,
                    $item->score,
                    $item->score >= 75 ? 'Lulus' : 'Tidak Lulus',
                    $item->warning_count,
                    $duration,
                    optional($item->submitted_at)->format('d/m/Y H:i'),
                ];
            });
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                ],
            ],
        ];
    }
}
