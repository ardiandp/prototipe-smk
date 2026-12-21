<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['work_order_id', 'teacher_id', 'student_id', 'schedule_occurrence_id', 'instructions', 'output_quantity', 'status'])]
class TeachingJournal extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_order_id',
        'teacher_id',
        'student_id',
        'schedule_occurrence_id',
        'instructions',
        'output_quantity',
        'status',
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class)->nullable();
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class)->nullable();
    }

    public function scheduleOccurrence(): BelongsTo
    {
        return $this->belongsTo(ScheduleOccurrence::class)->nullable();
    }