<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['competency_id', 'education_level_id', 'name', 'capacity', 'status'])]
class SchoolClass extends Model
{
    use HasFactory;

    protected $table = 'classes';

    /** @var array<int, string> */
    protected $fillable = [
        'competency_id',
        'education_level_id',
        'name',
        'capacity',
        'status',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'status' => 'boolean',
        ];
    }

    /** Get the competency of this class. */
    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class);
    }

    /** Get the education level of this class. */
    public function educationLevel(): BelongsTo
    {
        return $this->belongsTo(EducationLevel::class);
    }

    /** Get the schedule occurrences that reference this class. */
    public function scheduleOccurrences(): HasMany
    {
        return $this->hasMany(ScheduleOccurrence::class, 'class_id');
    }

    /** Get the weekly schedule entries for this class. */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }

    /** Get the enrollment records for this class. */
    public function enrollments(): HasMany
    {
        return $this->hasMany(ClassEnrollment::class, 'class_id');
    }

    /** Get the homeroom assignments for this class. */
    public function homeroomAssignments(): HasMany
    {
        return $this->hasMany(ClassHomeroomAssignment::class, 'class_id');
    }

    /** Get the teaching assignments for this class. */
    public function teacherAssignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class, 'class_id');
    }

    /** Get the students enrolled in this class through enrollment records. */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'class_enrollments', 'class_id', 'student_id')
            ->withPivot(['academic_year_id', 'semester_id', 'start_date', 'end_date', 'status', 'notes'])
            ->withTimestamps();
    }

    /** Limit the query to active classes. */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
