<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['class_id', 'teacher_id', 'classroom_id', 'period_slot_id', 'day_of_week', 'hour_start', 'hour_end', 'student_capacity', 'status'])]
class ScheduleOccurrence extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_id',
        'teacher_id',
        'classroom_id',
        'period_slot_id',
        'day_of_week',
        'hour_start',
        'hour_end',
        'student_capacity',
        'status',
    ];

    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class)->nullable();
    }

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function periodSlot(): BelongsTo
    {
        return $this->belongsTo(PeriodSlot::class);
    }

    public function teachingJournals(): HasMany
    {
        return $this->hasMany(TeachingJournal::class);
    }
}
