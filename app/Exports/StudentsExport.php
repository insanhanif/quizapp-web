<?php

namespace App\Exports;

use App\Models\Student;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;

class StudentsExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Email',
            'NIS',
            'Kelas',
            'Jenis Kelamin',
            'No. HP',
        ];
    }

    public function collection()
    {
        return Student::with([
            'user',
            'classroom'
        ])
            ->get()
            ->values()
            ->map(function ($student, $index) {
                return [
                    $index + 1,
                    $student->user->name,
                    $student->user->email,
                    $student->nis,
                    $student->classroom->name,
                    $student->gender == 'L' ? 'Laki-laki' : 'Perempuan',
                    $student->phone ?: '-',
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
