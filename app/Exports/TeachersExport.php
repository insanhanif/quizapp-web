<?php

namespace App\Exports;

use App\Models\Teacher;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;

class TeachersExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function headings(): array
    {
        return [
            'No',
            'Nama',
            'Email',
            'NIP',
            'Mata Pelajaran',
        ];
    }

    public function collection()
    {
        return Teacher::with([
            'user',
            'subjects'
        ])
            ->get()
            ->values()
            ->map(function ($teacher, $index) {
                return [
                    $index + 1,
                    $teacher->user->name,
                    $teacher->user->email,
                    $teacher->nip,
                    $teacher->subjects->pluck('name')->implode(', '),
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
