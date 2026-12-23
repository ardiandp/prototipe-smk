<?php

namespace Database\Factories;

use App\Models\Competency;
use App\Models\EducationLevel;
use App\Models\SchoolClass;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolClassFactory extends Factory
{
    protected $model = SchoolClass::class;

    /** @extends Factory<SchoolClass> */
    public function definition(): array
    {
        return [
            'competency_id' => Competency::factory(),
            'education_level_id' => EducationLevel::factory(),
            'name' => fake()->unique()->bothify('Kelas ##-???'),
            'capacity' => 32,
            'status' => true,
        ];
    }

    /** Indicate that the class is inactive. */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => false,
        ]);
    }
}
