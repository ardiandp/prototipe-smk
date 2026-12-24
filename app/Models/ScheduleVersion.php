<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'schedule_config_id',
    'version_number',
    'status',
    'created_by',
    'published_by',
    'published_at',
    'notes',
])]
class ScheduleVersion extends Model
{
    use HasFactory;

    public const STATUSES = ['draft', 'review', 'published', 'archived'];

    /** @var array<string, string> */
    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'review' => 'Review',
        'published' => 'Dipublikasikan',
        'archived' => 'Diarsipkan',
    ];

    /** @var array<int, string> */
    protected $fillable = [
        'schedule_config_id',
        'version_number',
        'status',
        'created_by',
        'published_by',
        'published_at',
        'notes',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'schedule_config_id' => 'integer',
            'version_number' => 'integer',
            'created_by' => 'integer',
            'published_by' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    /** Get the schedule configuration owning this version. */
    public function scheduleConfig(): BelongsTo
    {
        return $this->belongsTo(ScheduleConfig::class);
    }

    /** Get the schedule entries that belong to this version. */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /** Get the user who created this schedule version. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Get the user who published this schedule version. */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }

    /** Limit the query to draft versions. */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }
}
