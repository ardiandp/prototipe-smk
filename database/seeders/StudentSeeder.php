<?php

namespace Database\Seeders;

use App\Models\ClassEnrollment;
use App\Models\Guardian;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Seed deterministic fictional students and link them to guardians.
     */
    public function run(): void
    {
        $guardians = Guardian::query()->orderBy('id')->get();

        if ($guardians->isEmpty()) {
            return;
        }

        ClassEnrollment::query()->delete();

        Student::query()->withTrashed()->forceDelete();

        $relationships = ['Ayah', 'Ibu', 'Wali'];

        $students = Student::factory()
            ->count(24)
            ->sequence(function ($sequence) use ($guardians) {
                $index = $sequence->index;
                $guardian = $guardians[$index % $guardians->count()];

                return [
                    'nis' => sprintf('24%04d', $index + 1),
                    'nisn' => sprintf('0072%06d', $index + 1),
                    'status' => $index % 12 === 11 ? 'inactive' : 'active',
                ];
            })
            ->create();

        foreach ($students as $index => $student) {
            $primary = $guardians[$index % $guardians->count()];
            $secondary = $guardians[($index + 1) % $guardians->count()];

            $student->guardians()->sync([
                $primary->id => [
                    'relationship' => $relationships[$index % 2],
                    'is_primary' => true,
                ],
                $secondary->id => [
                    'relationship' => $relationships[($index + 1) % 3],
                    'is_primary' => false,
                ],
            ]);
        }
    }
}
