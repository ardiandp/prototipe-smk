<?php

namespace Database\Factories;

use App\Models\HomeSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

class HomeSettingFactory extends Factory
{
    /** @extends Factory<HomeSetting> */
    public function definition(): array
    {
        return HomeSetting::defaults();
    }
}
