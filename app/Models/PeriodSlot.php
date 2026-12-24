<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['period_number', 'name', 'start_time', 'end_time', 'slot_type', 'is_active'])]
class PeriodSlot extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    public const SLOT_TYPES = ['lesson', 'break', 'ceremony', 'other'];

    /** @var array<string, string> */
    public const SLOT_TYPE_LABELS = [
        'lesson' => 'Pelajaran',
        'break' => 'Istirahat',
        'ceremony' => 'Upacara',
        'other' => 'Lainnya',
    ];

    /** @var array<int, string> */
    protected $fillable = [
        'period_number',
        'name',
        'start_time',
        'end_time',
        'slot_type',
        'is_active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'period_number' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** Get the schedule occurrences that use this period slot. */
    public function scheduleOccurrences(): HasMany
    {
        return $this->hasMany(ScheduleOccurrence::class);
    }

    /** Get the teacher availability records configured for this period slot. */
    public function teacherAvailabilities(): HasMany
    {
        return $this->hasMany(TeacherAvailability::class);
    }

    /** Get the weekly schedule entries that start at this period slot. */
    public function startSchedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'start_period_slot_id');
    }

    /** Get the weekly schedule entries that end at this period slot. */
    public function endSchedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'end_period_slot_id');
    }

    /** Limit the query to active period slots. */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Format the slot start time as HH:MM. */
    public function startTimeLabel(): string
    {
        return substr((string) $this->start_time, 0, 5);
    }

    /** Format the slot end time as HH:MM. */
    public function endTimeLabel(): string
    {
        return substr((string) $this->end_time, 0, 5);
    }

    /** Get the Indonesian label for the slot type. */
    public function slotTypeLabel(): string
    {
        return self::SLOT_TYPE_LABELS[$this->slot_type] ?? ucfirst((string) $this->slot_type);
    }
}
