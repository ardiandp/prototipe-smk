<?php

namespace Database\Factories;

use App\Models\ScheduleConfig;
use App\Models\ScheduleVersion;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScheduleVersion>
 */
class ScheduleVersionFactory extends Factory
{
    /** @var class-string<ScheduleVersion> */
    protected $model = ScheduleVersion::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'schedule_config_id' => ScheduleConfig::factory(),
            'version_number' => function (array $attributes): int {
                $latest = ScheduleVersion::query()
                    ->where('schedule_config_id', $attributes['schedule_config_id'])
                    ->max('version_number');

                return ((int) $latest) + 1;
            },
            'status' => 'draft',
            'created_by' => User::factory(),
            'published_by' => null,
            'published_at' => null,
            'notes' => null,
        ];
    }

    /** Indicate that the version has been reviewed. */
    public function review(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'review',
        ]);
    }

    /** Indicate that the version has been published. */
    public function published(?User $publisher = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'published',
            'published_by' => $publisher?->id ?? User::factory(),
            'published_at' => now(),
        ]);
    }

    /** Indicate that the version has been archived. */
    public function archived(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'archived',
        ]);
    }
}
