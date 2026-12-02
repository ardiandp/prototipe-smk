<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

class SemesterFactory extends Factory
{
    /** @extends Factory<Semester> */
    public function definition(): array
    {
        $name = fake()->randomElement(['Ganjil', 'Genap']);
        $start = $name === 'Ganjil'
            ? now()->startOfYear()->subMonths(6)
            : now()->startOfYear();

        return [
            'academic_year_id' => AcademicYear::factory(),
            'name' => $name,
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addMonths(5)->toDateString(),
            'status' => 'draft',
        ];
    }

    /** Indicate that the semester is active. */
    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'active',
        ]);
    }

    /** Indicate that the semester is closed. */
    public function closed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'closed',
        ]);
    }
}
