<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'teacher_id',
    'subject_id',
    'class_id',
    'academic_year_id',
    'semester_id',
    'allocated_hours',
    'status',
])]
class TeacherAssignment extends Model
{
    use HasFactory;

    public const STATUSES = ['active', 'inactive'];

    /** @var array<int, string> */
    protected $fillable = [
        'teacher_id',
        'subject_id',
        'class_id',
        'academic_year_id',
        'semester_id',
        'allocated_hours',
        'status',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'teacher_id' => 'integer',
            'subject_id' => 'integer',
            'class_id' => 'integer',
            'academic_year_id' => 'integer',
            'semester_id' => 'integer',
            'allocated_hours' => 'integer',
        ];
    }

    /** Get the teacher receiving this teaching assignment. */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /** Get the subject taught in this assignment. */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /** Get the class receiving this teaching assignment. */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /** Get the academic year of this assignment. */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** Get the semester of this assignment. */
    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    /** Get the weekly schedule entries derived from this assignment. */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /** Limit the query to active teaching assignments. */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
