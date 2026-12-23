<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\Curriculum;
use Illuminate\Database\Eloquent\Factories\Factory;

class CurriculumFactory extends Factory
{
    protected $model = Curriculum::class;

    /** @extends Factory<Curriculum> */
    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'name' => fake()->unique()->words(3, true),
            'status' => 'draft',
        ];
    }

    /** Indicate that the curriculum is active. */
    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'active',
        ]);
    }

    /** Indicate that the curriculum is archived. */
    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'archived',
        ]);
    }
}
