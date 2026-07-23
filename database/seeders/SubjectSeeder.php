<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [

            // Mata Pelajaran Umum
            'Pendidikan Agama dan Budi Pekerti',
            'Pendidikan Pancasila',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'Matematika',
            'IPAS',
            'Informatika',
            'Koding',
            'Sejarah',
            'Seni Budaya',
            'Muatan Lokal',
            'Bimbingan Konseling',
            'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)',

            // Dasar Kejuruan
            'Dasar Program Keahlian',
            'Dasar-Dasar Akuntansi dan Keuangan Lembaga',
            'Dasar-Dasar Teknik Elektronika',
            'Dasar-Dasar Otomotif',
            'Ekonomi Bisnis',

            // AKL
            'Aplikasi Pengolah Angka / Spreadsheet',
            'Praktikum Akuntansi Perusahaan Jasa, Dagang, dan Manufaktur',
            'Praktikum Akuntansi Lembaga dan Instansi Pemerintah',
            'Administrasi Pajak',
            'Akuntansi Keuangan',
            'Akuntansi Koperasi',
            'Komputer Akuntansi',
            'Akt. Lanjutan (MAPIL)',

            // TAV
            'Pemrograman Mikroprosesor dan Mikrokontroler',
            'Penerapan Rangkaian Elektronika',
            'Perencanaan Instalasi Sistem Audio Video',
            'Penerapan Sistem Radio dan Televisi',
            'Perawatan dan Perbaikan Pesawat Audio Video',

            // TKR
            'Pemeliharaan Mesin Kendaraan Ringan',
            'Pemeliharaan Sasis dan Pemindah Tenaga Kendaraan Ringan',
            'Pemeliharaan Kelistrikan Kendaraan Ringan',
            'Teknik Dasar Otomotif',

            // PKK
            'Produk Kreatif dan Kewirausahaan',

        ];

        foreach ($subjects as $subject) {
            Subject::firstOrCreate(
                ['name' => $subject],
                ['description' => "Mata Pelajaran {$subject}"]
            );
        }
    }
}
