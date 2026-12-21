<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['assessment_component_id', 'student_id', 'score', 'status', 'graded_by', 'graded_at', 'reason'])]
class AssessmentGrade extends Model
{
    use HasFactory;

    protected $fillable = [
        'assessment_component_id',
        'student_id',
        'score',
        'status',
        'graded_by',
        'graded_at',
        'reason',
    ];

    public function assessmentComponent(): BelongsTo
    {
        return $this->belongsTo(AssessmentComponent::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function graders(): BelongsTo
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}