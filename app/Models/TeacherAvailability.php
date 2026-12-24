<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['teacher_id', 'day_of_week', 'period_slot_id', 'is_available', 'reason'])]
class TeacherAvailability extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'teacher_id',
        'day_of_week',
        'period_slot_id',
        'is_available',
        'reason',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'teacher_id' => 'integer',
            'day_of_week' => 'integer',
            'period_slot_id' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    /** Get the teacher this availability record belongs to. */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /** Get the period slot this availability record refers to. */
    public function periodSlot(): BelongsTo
    {
        return $this->belongsTo(PeriodSlot::class);
    }

    /** Limit the query to available records. */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /** Limit the query to unavailable records. */
    public function scopeUnavailable($query)
    {
        return $query->where('is_available', false);
    }

    /** Get the Indonesian day name for this record. */
    public function dayName(): string
    {
        return SchoolDay::DAY_NAMES[$this->day_of_week] ?? (string) $this->day_of_week;
    }
}
