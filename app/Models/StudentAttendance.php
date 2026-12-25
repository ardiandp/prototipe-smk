<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'schedule_occurrence_id',
    'student_id',
    'status',
    'notes',
    'recorded_by',
    'submitted_at',
    'corrected_at',
])]
class StudentAttendance extends Model
{
    use HasFactory;

    public const STATUSES = ['present', 'sick', 'permitted', 'absent', 'late', 'excused'];

    /** @var array<string, string> */
    public const STATUS_LABELS = [
        'present' => 'Hadir',
        'sick' => 'Sakit',
        'permitted' => 'Izin',
        'absent' => 'Alpa',
        'late' => 'Terlambat',
        'excused' => 'Dispensasi',
    ];

    /** @var array<int, string> */
    protected $fillable = [
        'schedule_occurrence_id',
        'student_id',
        'status',
        'notes',
        'recorded_by',
        'submitted_at',
        'corrected_at',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'schedule_occurrence_id' => 'integer',
            'student_id' => 'integer',
            'recorded_by' => 'integer',
            'submitted_at' => 'datetime',
            'corrected_at' => 'datetime',
        ];
    }

    /** Get the lesson occurrence this attendance belongs to. */
    public function occurrence(): BelongsTo
    {
        return $this->belongsTo(ScheduleOccurrence::class, 'schedule_occurrence_id');
    }

    /** Get the student this attendance belongs to. */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /** Get the user who recorded this attendance. */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /** Determine whether this attendance row has been submitted. */
    public function isSubmitted(): bool
    {
        return $this->submitted_at !== null;
    }

    /** Determine whether this attendance row has been corrected. */
    public function isCorrected(): bool
    {
        return $this->corrected_at !== null;
    }

    /** Get the readable status label for this attendance. */
    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst((string) $this->status);
    }

    /** Limit the query to submitted attendance rows. */
    public function scopeSubmitted($query)
    {
        return $query->whereNotNull('submitted_at');
    }

    /** Limit the query to draft attendance rows. */
    public function scopeDraft($query)
    {
        return $query->whereNull('submitted_at');
    }
}
