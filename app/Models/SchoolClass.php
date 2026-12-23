<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['competency_id', 'education_level_id', 'name', 'capacity', 'status'])]
class SchoolClass extends Model
{
    use HasFactory;

    protected $table = 'classes';

    /** @var array<int, string> */
    protected $fillable = [
        'competency_id',
        'education_level_id',
        'name',
        'capacity',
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

    /** Get the competency of this class. */
    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class);
    }

    /** Get the education level of this class. */
    public function educationLevel(): BelongsTo
    {
        return $this->belongsTo(EducationLevel::class);
    }

    /** Get the schedule occurrences that reference this class. */
    public function scheduleOccurrences(): HasMany
    {
        return $this->hasMany(ScheduleOccurrence::class, 'class_id');
    }

    /** Limit the query to active classes. */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
