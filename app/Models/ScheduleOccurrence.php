<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'schedule_id',
    'session_date',
    'start_at',
    'end_at',
    'teacher_id',
    'class_id',
    'subject_id',
    'classroom_id',
    'status',
    'cancellation_reason',
])]
class ScheduleOccurrence extends Model
{
    use HasFactory;

    public const STATUSES = ['scheduled', 'cancelled', 'completed'];

    /** @var array<string, string> */
    public const STATUS_LABELS = [
        'scheduled' => 'Terjadwal',
        'cancelled' => 'Dibatalkan',
        'completed' => 'Selesai',
    ];

    /** @var array<int, string> */
    protected $fillable = [
        'schedule_id',
        'session_date',
        'start_at',
        'end_at',
        'teacher_id',
        'class_id',
        'subject_id',
        'classroom_id',
        'status',
        'cancellation_reason',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'schedule_id' => 'integer',
            'session_date' => 'date',
            'teacher_id' => 'integer',
            'class_id' => 'integer',
            'subject_id' => 'integer',
            'classroom_id' => 'integer',
        ];
    }

    /** Get the weekly schedule entry this occurrence was generated from. */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    /** Get the teacher delivering this session. */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /** Get the class attending this session. */
    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /** Get the subject taught in this session. */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /** Get the room used by this session. */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /** Get the attendance rows recorded for this session. */
    public function attendances(): HasMany
    {
        return $this->hasMany(StudentAttendance::class);
    }

    /** Limit the query to scheduled occurrences. */
    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    /** Limit the query to cancelled occurrences. */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /** Get the Indonesian day name for this session date. */
    public function dayName(): string
    {
        return SchoolDay::DAY_NAMES[$this->session_date?->dayOfWeekIso] ?? '-';
    }

    /** Get the readable time range for this session. */
    public function timeRangeLabel(): string
    {
        return $this->startTimeLabel().' - '.$this->endTimeLabel();
    }

    /** Format the session start time as HH:MM. */
    public function startTimeLabel(): string
    {
        return substr((string) $this->start_at, 0, 5);
    }

    /** Format the session end time as HH:MM. */
    public function endTimeLabel(): string
    {
        return substr((string) $this->end_at, 0, 5);
    }

    /** Get the readable status label for this occurrence. */
    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    /** Get the readable attendance state label for this occurrence. */
    public function attendanceStateLabel(): string
    {
        return match ($this->status) {
            'completed' => 'Sudah Diabsen',
            'cancelled' => 'Dibatalkan',
            default => 'Belum Diabsen',
        };
    }
}
