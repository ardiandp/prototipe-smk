<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'room_type', 'capacity', 'location', 'status'])]
class Classroom extends Model
{
    use HasFactory;

    public const ROOM_TYPES = ['classroom', 'lab', 'workshop'];

    /** @var array<int, string> */
    protected $fillable = [
        'code',
        'name',
        'room_type',
        'capacity',
        'location',
        'status',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'status' => 'boolean',
        ];
    }

    /** Get the schedule occurrences that use this classroom. */
    public function scheduleOccurrences(): HasMany
    {
        return $this->hasMany(ScheduleOccurrence::class, 'classroom_id');
    }

    /** Get the weekly schedule entries that use this classroom. */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'classroom_id');
    }

    /** Limit the query to active classrooms. */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
