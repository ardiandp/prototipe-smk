<?php

namespace Database\Seeders;

use App\Models\TaskAssignment;
use App\Models\WorkOrder;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Material;
use Illuminate\Database\Seeder;

class TaskAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $workOrders = WorkOrder::all()->pluck('id');
        $students = Student::inRandomOrder()->take(5)->pluck('id');
        $teachers = Teacher::inRandomOrder()->take(3)->pluck('id');
        $materials = Material::inRandomOrder()->take(3)->pluck('id');

        $taskAssignments = [
            [
                'work_order_id' => $workOrders->first(),
                'student_id' => $students->first(),
                'teacher_id' => $teachers->first(),
                'material_id' => $materials->first(),
                'task_name' => 'Pembuatan seragam awal',
                'instructions' => 'Buat seragam lengkap sesuai standar',
                'status' => 'in_progress',
                'output_quantity' => 10,
            ],
            [
                'work_order_id' => $workOrders->random(),
                'student_id' => $students->random(),
                'teacher_id' => null,
                'material_id' => $materials->random(),
                'task_name' => 'Inspeksi kualitas',
                'instructions' => 'Inspeksi akhir produk',
                'status' => 'pending',
                'output_quantity' => 0,
            ],
        ];

        foreach ($taskAssignments as $taskAssignment) {
            TaskAssignment::create($taskAssignment);
        }
    }
}