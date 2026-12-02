<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;

class RoleFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $name = null;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->slug(2);

        return [
            'name' => $name,
            'slug' => $name,
            'guard_name' => 'web',
            'description' => fake()->sentence(),
        ];
    }
}
