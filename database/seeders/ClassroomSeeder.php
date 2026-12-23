<?php

namespace Database\Seeders;

use App\Models\Classroom;
use Illuminate\Database\Seeder;

class ClassroomSeeder extends Seeder
{
    /** Seed deterministic fictional rooms across classroom, lab and workshop types. */
    public function run(): void
    {
        $classrooms = [
            ['code' => 'R-101', 'name' => 'Ruang Kelas 101', 'room_type' => 'classroom', 'capacity' => 32, 'location' => 'Gedung A Lantai 1'],
            ['code' => 'R-102', 'name' => 'Ruang Kelas 102', 'room_type' => 'classroom', 'capacity' => 32, 'location' => 'Gedung A Lantai 1'],
            ['code' => 'R-103', 'name' => 'Ruang Kelas 103', 'room_type' => 'classroom', 'capacity' => 32, 'location' => 'Gedung A Lantai 2'],
            ['code' => 'R-104', 'name' => 'Ruang Kelas 104', 'room_type' => 'classroom', 'capacity' => 32, 'location' => 'Gedung A Lantai 2'],
            ['code' => 'R-105', 'name' => 'Ruang Kelas 105', 'room_type' => 'classroom', 'capacity' => 30, 'location' => 'Gedung B Lantai 1'],
            ['code' => 'LAB-01', 'name' => 'Laboratorium Komputer 1', 'room_type' => 'lab', 'capacity' => 30, 'location' => 'Gedung C Lantai 1'],
            ['code' => 'LAB-02', 'name' => 'Laboratorium Komputer 2', 'room_type' => 'lab', 'capacity' => 30, 'location' => 'Gedung C Lantai 2'],
            ['code' => 'LAB-03', 'name' => 'Laboratorium Kuliner', 'room_type' => 'lab', 'capacity' => 24, 'location' => 'Gedung D Lantai 1'],
            ['code' => 'WS-01', 'name' => 'Bengkel Praktik 1', 'room_type' => 'workshop', 'capacity' => 24, 'location' => 'Gedung E Lantai 1'],
            ['code' => 'WS-02', 'name' => 'Bengkel Praktik 2', 'room_type' => 'workshop', 'capacity' => 24, 'location' => 'Gedung E Lantai 1'],
        ];

        foreach ($classrooms as $classroom) {
            Classroom::updateOrCreate(
                ['code' => $classroom['code']],
                $classroom + ['status' => true]
            );
        }
    }
}
