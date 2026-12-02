<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class AcademicYearFactory extends Factory
{
    /** @extends Factory<AcademicYear> */
    public function definition(): array
    {
        $startYear = fake()->numberBetween((int) now()->format('Y') - 2, (int) now()->format('Y'));
        $start = Carbon::create($startYear, 7, 1);
        $end = Carbon::create($startYear + 1, 6, 30);

        return [
            'name' => $startYear.'/'.($startYear + 1),
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'status' => 'draft',
        ];
    }

    /** Indicate that the academic year is active. */
    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'active',
        ]);
    }

    /** Indicate that the academic year is closed. */
    public function closed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'closed',
        ]);
    }
}
