<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['department_id', 'code', 'name', 'description', 'status'])]
class Competency extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
        'department_id',
        'code',
        'name',
        'description',
        'status',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    /** Get the department that owns the competency. */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** Get the classes for this competency. */
    public function classes(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'competency_id');
    }

    /** Limit the query to active competencies. */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
