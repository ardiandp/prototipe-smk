<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['competency_id', 'education_level_id', 'name', 'capacity', 'status'])]
class Class extends Model
{
    use HasFactory;

    protected $fillable = [
        'competency_id',
        'education_level_id',
        'name',
        'capacity',
        'status',
    ];

    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class);
    }

    public function educationLevel(): BelongsTo
    {
        return $this->belongsTo(EducationLevel::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class)->where('status', 'active');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}