<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name', 'description', 'status'])]
class Department extends Model
{
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = [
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

    /** Get the competencies under this department. */
    public function competencies(): HasMany
    {
        return $this->hasMany(Competency::class);
    }

    /** Limit the query to active departments. */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
