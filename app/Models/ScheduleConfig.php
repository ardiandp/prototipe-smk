<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['academic_year_id', 'semester_id', 'name', 'status'])]
class ScheduleConfig extends Model
{
    use HasFactory;

    public const STATUSES = ['draft', 'active', 'archived'];

    /** @var array<string, string> */
    public const STATUS_LABELS = [
        'draft' => 'Draft',
        'active' => 'Aktif',
        'archived' => 'Diarsipkan',
    ];

    /** @var array<int, string> */
    protected $fillable = [
        'academic_year_id',
        'semester_id',
        'name',
        'status',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'academic_year_id' => 'integer',
            'semester_id' => 'integer',
        ];
    }

    /** Get the academic year of this schedule configuration. */
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    /** Get the semester of this schedule configuration. */
    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    /** Get the versions belonging to this schedule configuration. */
    public function scheduleVersions(): HasMany
    {
        return $this->hasMany(ScheduleVersion::class);
    }

    /** Limit the query to active schedule configurations. */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
