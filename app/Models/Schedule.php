<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'schedule_version_id',
    'teacher_assignment_id',
    'class_id',
    'teacher_id',
    'subject_id',
    'classroom_id',
    'day_of_week',
    'start_period_slot_id',
    'end_period_slot_id',
    'status',
])]
class Schedule extends Model
{
    use HasFactory;

    public const STATUSES = ['draft', 'published', 'archived'];

    /** @var array<string, string> */
    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'published' => 'Dipublikasikan',
        'archived' => 'Diarsipkan',
    ];

    /** @var array<int, string> */
    protected $fillable = [
        'schedule_version_id',
        'teacher_assignment_id',
        'class_id',
        'teacher_id',
        'subject_id',
        'classroom_id',
        'day_of_week',
        'start_period_slot_id',
        'end_period_slot_id',
        'status',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'schedule_version_id' => 'integer',
            'teacher_assignment_id' => 'integer',
            'class_id' => 'integer',
            'teacher_id' => 'integer',
            'subject_id' => 'integer',
            'classroom_id' => 'integer',
            'day_of_week' => 'integer',
            'start_period_slot_id' => 'integer',
            'end_period_slot_id' => 'integer',
        ];
    }

    /** Get the schedule version owning this schedule entry. */
    public function scheduleVersion(): BelongsTo
    {
        return $this->belongsTo(ScheduleVersion::class);
    }

    /** Get the teaching assignment this schedule entry was built from. */
    public function teacherAssignment(): BelongsTo
    {
        return $this->belongsTo(TeacherAssignment::class);
    }

    /** Get the class receiving this lesson. */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /** Get the teacher delivering this lesson. */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /** Get the subject taught in this lesson. */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /** Get the room used by this lesson. */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /** Get the first period slot of this lesson. */
    public function startPeriodSlot(): BelongsTo
    {
        return $this->belongsTo(PeriodSlot::class, 'start_period_slot_id');
    }

    /** Get the last period slot of this lesson. */
    public function endPeriodSlot(): BelongsTo
    {
        return $this->belongsTo(PeriodSlot::class, 'end_period_slot_id');
    }

    /** Get the actual calendar occurrences generated from this schedule entry. */
    public function scheduleOccurrences(): HasMany
    {
        return $this->hasMany(ScheduleOccurrence::class);
    }

    /** Limit the query to draft schedule entries. */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /** Limit the query to schedule entries that are not archived. */
    public function scopeNotArchived($query)
    {
        return $query->where('status', '!=', 'archived');
    }

    /** Get the Indonesian day name for this schedule entry. */
    public function dayName(): string
    {
        return SchoolDay::DAY_NAMES[$this->day_of_week] ?? (string) $this->day_of_week;
    }

    /** Get the readable period range label for this schedule entry. */
    public function periodRangeLabel(): string
    {
        $start = $this->startPeriodSlot?->period_number;
        $end = $this->endPeriodSlot?->period_number;

        if ($start === null || $end === null) {
            return '-';
        }

        return $start === $end
            ? 'Jam ke-'.$start
            : 'Jam ke-'.$start.'-'.$end;
    }
}
