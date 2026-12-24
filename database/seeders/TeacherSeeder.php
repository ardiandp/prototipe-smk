<?php

namespace Database\Seeders;

use App\Models\ClassHomeroomAssignment;
use App\Models\Teacher;
use App\Models\TeacherAssignment;
use App\Models\TeacherAvailability;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    /**
     * Seed deterministic fictional teachers.
     */
    public function run(): void
    {
        TeacherAvailability::query()->delete();
        TeacherAssignment::query()->delete();
        ClassHomeroomAssignment::query()->delete();

        Teacher::query()->withTrashed()->forceDelete();

        Teacher::factory()
            ->count(18)
            ->sequence(fn ($sequence) => [
                'employee_number' => sprintf('PEG-%04d', $sequence->index + 1),
                'nuptk' => sprintf('%016d', 1000000000000000 + $sequence->index),
                'full_name' => 'Guru Demo '.($sequence->index + 1),
                'email' => 'guru'.($sequence->index + 1).'@example.test',
                'status' => in_array($sequence->index + 1, [17, 18], true) ? 'inactive' : 'active',
            ])
            ->create();
    }
}
