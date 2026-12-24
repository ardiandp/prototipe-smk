<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use App\Models\ScheduleConfig;
use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScheduleConfig>
 */
class ScheduleConfigFactory extends Factory
{
    /** @var class-string<ScheduleConfig> */
    protected $model = ScheduleConfig::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'semester_id' => function (array $attributes): int {
                return Semester::factory()->create([
                    'academic_year_id' => $attributes['academic_year_id'],
                ])->id;
            },
            'name' => 'Jadwal '.fake()->words(2, true),
            'status' => 'draft',
        ];
    }

    /** Indicate that the schedule configuration is active. */
    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'active',
        ]);
    }

    /** Indicate that the schedule configuration is archived. */
    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'archived',
        ]);
    }
}
