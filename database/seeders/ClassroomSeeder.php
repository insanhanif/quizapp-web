<?php

namespace Database\Seeders;

use App\Models\Classroom;
use Illuminate\Database\Seeder;

class ClassroomSeeder extends Seeder
{
    public function run(): void
    {
        $classrooms = [
            ['name' => 'X AKL', 'academic_year' => '2026/2027'],
            ['name' => 'XI AKL', 'academic_year' => '2026/2027'],
            ['name' => 'XII AKL', 'academic_year' => '2026/2027'],

            ['name' => 'X TAV', 'academic_year' => '2026/2027'],
            ['name' => 'XI TAV', 'academic_year' => '2026/2027'],
            ['name' => 'XII TAV', 'academic_year' => '2026/2027'],

            ['name' => 'X TKR', 'academic_year' => '2026/2027'],
            ['name' => 'XI TKR', 'academic_year' => '2026/2027'],
            ['name' => 'XII TKR', 'academic_year' => '2026/2027'],
        ];

        foreach ($classrooms as $classroom) {
            Classroom::create($classroom);
        }
    }
}
