<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_id',
    'class_id',
    'academic_year_id',
    'semester_id',
    'start_date',
    'end_date',
    'status',
    'notes',
])]
class ClassEnrollment extends Model
{
    use HasFactory;

    public const STATUSES = ['active', 'completed', 'transferred', 'cancelled'];

    /** @var array<int, string> */
    protected $fillable = [
        'student_id',
        'class_id',
        'academic_year_id',
        'semester_id',
        'start_date',
        'end_date',
        'status',
        'notes',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'student_id' => 'integer',
            'class_id' => 'integer',
            'academic_year_id' => 'integer',
            'semester_id' => 'integer',
        ];
    }

    /** Get the student who owns this enrollment. */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** Get the class assigned to this enrollment. */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /** Get the academic year of this enrollment. */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** Get the semester of this enrollment, if any. */
    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    /** Limit the query to active enrollments. */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
