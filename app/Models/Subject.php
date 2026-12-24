<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'subject_group', 'description', 'status'])]
class Subject extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'code',
        'name',
        'subject_group',
        'description',
        'status',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    /** Get the curriculum mappings that reference this subject. */
    public function curriculumSubjects(): HasMany
    {
        return $this->hasMany(CurriculumSubject::class);
    }

    /** Get the teaching assignments for this subject. */
    public function teacherAssignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    /** Get the weekly schedule entries for this subject. */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /** Limit the query to active subjects. */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
