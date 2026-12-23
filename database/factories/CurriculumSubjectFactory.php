<?php

namespace Database\Factories;

use App\Models\Curriculum;
use App\Models\CurriculumSubject;
use App\Models\EducationLevel;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

class CurriculumSubjectFactory extends Factory
{
    protected $model = CurriculumSubject::class;

    /** @extends Factory<CurriculumSubject> */
    public function definition(): array
    {
        return [
            'curriculum_id' => Curriculum::factory(),
            'subject_id' => Subject::factory(),
            'competency_id' => null,
            'education_level_id' => EducationLevel::factory(),
            'weekly_hours' => fake()->numberBetween(2, 6),
        ];
    }
}
