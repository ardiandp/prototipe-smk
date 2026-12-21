<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['assignment_id', 'name', 'description', 'weight', 'score_range_min', 'score_range_max', 'status'])]
class AssessmentComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id',
        'name',
        'description',
        'weight',
        'score_range_min',
        'score_range_max',
        'status',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(AssessmentGrade::class);
    }

    public scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}