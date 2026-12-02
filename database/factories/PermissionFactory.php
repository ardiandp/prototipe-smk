<?php

namespace Database\Factories;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Factories\Factory;

class PermissionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $module = fake()->randomElement(['users', 'roles', 'permissions', 'academic']);
        $action = fake()->randomElement(['view', 'create', 'update', 'delete']);
        $name = $action.'.'.$module.'.'.fake()->unique()->numberBetween(1, 999999);

        return [
            'name' => $name,
            'slug' => $name,
            'module' => $module,
            'guard_name' => 'web',
            'description' => fake()->sentence(),
        ];
    }
}
