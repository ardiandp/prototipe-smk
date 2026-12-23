<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /** Seed deterministic fictional subjects across curriculum groups. */
    public function run(): void
    {
        $subjects = [
            ['code' => 'PABP', 'name' => 'Pendidikan Agama dan Budi Pekerti', 'subject_group' => 'Muatan Nasional'],
            ['code' => 'PPKN', 'name' => 'Pendidikan Pancasila dan Kewarganegaraan', 'subject_group' => 'Muatan Nasional'],
            ['code' => 'BIND', 'name' => 'Bahasa Indonesia', 'subject_group' => 'Muatan Nasional'],
            ['code' => 'MTK', 'name' => 'Matematika', 'subject_group' => 'Muatan Nasional'],
            ['code' => 'SEJIND', 'name' => 'Sejarah Indonesia', 'subject_group' => 'Muatan Nasional'],
            ['code' => 'BING', 'name' => 'Bahasa Inggris', 'subject_group' => 'Muatan Nasional'],
            ['code' => 'SENBUD', 'name' => 'Seni Budaya', 'subject_group' => 'Muatan Nasional'],
            ['code' => 'PJOK', 'name' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan', 'subject_group' => 'Muatan Nasional'],
            ['code' => 'PKWU', 'name' => 'Prakarya dan Kewirausahaan', 'subject_group' => 'Muatan Nasional'],
            ['code' => 'BJW', 'name' => 'Bahasa Jawa', 'subject_group' => 'Muatan Kewilayahan'],
            ['code' => 'INF', 'name' => 'Informatika', 'subject_group' => 'Muatan Kewilayahan'],
            ['code' => 'MULOK', 'name' => 'Muatan Lokal Industri Kreatif', 'subject_group' => 'Muatan Lokal'],
            ['code' => 'PD', 'name' => 'Pemrograman Dasar', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'BD', 'name' => 'Basis Data', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'PWPB', 'name' => 'Pemrograman Web dan Perangkat Bergerak', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'RPL', 'name' => 'Rekayasa Perangkat Lunak', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'SK', 'name' => 'Sistem Komputer', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'KJD', 'name' => 'Komputer dan Jaringan Dasar', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'WAN', 'name' => 'Teknologi Jaringan Berbasis Luas', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'ADJ', 'name' => 'Administrasi Jaringan', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'AKD', 'name' => 'Akuntansi Dasar', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'PBD', 'name' => 'Perbankan Dasar', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'PAPJ', 'name' => 'Praktikum Akuntansi Perusahaan Jasa', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'PPM', 'name' => 'Pengolahan dan Penyajian Makanan', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'SAN', 'name' => 'Sanitasi dan Hygiene', 'subject_group' => 'Muatan Peminatan Kejuruan'],
            ['code' => 'PKK', 'name' => 'Produk Kreatif dan Kewirausahaan', 'subject_group' => 'Muatan Peminatan Kejuruan'],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(
                ['code' => $subject['code']],
                $subject + [
                    'description' => 'Mata pelajaran '.$subject['name'].'.',
                    'status' => true,
                ]
            );
        }
    }
}
