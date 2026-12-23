<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'teacher_id',
    'class_id',
    'academic_year_id',
    'start_date',
    'end_date',
    'status',
])]
class ClassHomeroomAssignment extends Model
{
    use HasFactory;

    public const STATUSES = ['active', 'completed', 'cancelled'];

    /** @var array<int, string> */
    protected $fillable = [
        'teacher_id',
        'class_id',
        'academic_year_id',
        'start_date',
        'end_date',
        'status',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'teacher_id' => 'integer',
            'class_id' => 'integer',
            'academic_year_id' => 'integer',
        ];
    }

    /** Get the teacher assigned as homeroom teacher. */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /** Get the class receiving the homeroom teacher. */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /** Get the academic year of the homeroom assignment. */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** Limit the query to active homeroom assignments. */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
