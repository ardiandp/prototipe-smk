<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\Student;
use App\Models\TaskAssignment;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Seeder;

class TaskAssignmentSeeder extends Seeder
{
    public function run(): void
    {
        $workOrders = WorkOrder::query()->orderBy('id')->pluck('id');
        $students = Student::query()->orderBy('id')->take(5)->pluck('id');
        $teachers = User::query()->orderBy('id')->take(3)->pluck('id');
        $materials = Material::query()->orderBy('id')->take(3)->pluck('id');

        TaskAssignment::query()->delete();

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
                'work_order_id' => $workOrders->get(1, $workOrders->first()),
                'student_id' => $students->get(1, $students->first()),
                'teacher_id' => null,
                'material_id' => $materials->get(1, $materials->first()),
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
