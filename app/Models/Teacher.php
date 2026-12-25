<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = ['active', 'inactive'];

    #[Fillable([
        'user_id',
        'employee_number',
        'nuptk',
        'full_name',
        'phone',
        'email',
        'status',
    ])]
    protected $fillable = [
        'user_id',
        'employee_number',
        'nuptk',
        'full_name',
        'phone',
        'email',
        'status',
    ];

    /** Get the user account linked to the teacher. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Get the homeroom assignments for this teacher. */
    public function homeroomAssignments(): HasMany
    {
        return $this->hasMany(ClassHomeroomAssignment::class);
    }

    /** Get the teaching assignments for this teacher. */
    public function teacherAssignments(): HasMany
    {
        return $this->hasMany(TeacherAssignment::class);
    }

    /** Get the availability configuration records for this teacher. */
    public function availabilities(): HasMany
    {
        return $this->hasMany(TeacherAvailability::class);
    }

    /** Get the weekly schedule entries delivered by this teacher. */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /** Get the actual calendar sessions delivered by this teacher. */
    public function scheduleOccurrences(): HasMany
    {
        return $this->hasMany(ScheduleOccurrence::class);
    }

    /** Determine whether the teacher may receive a new normal assignment. */
    public function isAssignable(): bool
    {
        return $this->status === 'active';
    }

    /** Limit the query to active teachers. */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
