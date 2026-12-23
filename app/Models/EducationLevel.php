<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'sort_order'])]
class EducationLevel extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'code',
        'name',
        'sort_order',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /** Get the classes for this education level. */
    public function classes(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'education_level_id');
    }

    /** Get the curriculum mappings for this education level. */
    public function curriculumSubjects(): HasMany
    {
        return $this->hasMany(CurriculumSubject::class, 'education_level_id');
    }

    /** Order levels by their configured sequence. */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('code');
    }

    /** Education levels have no archive flag; all levels are usable. */
    public function scopeActive($query)
    {
        return $query;
    }
}
