<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['competency_id', 'name', 'description', 'code', 'capacity', 'status'])]
class TefaUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'competency_id',
        'name',
        'description',
        'code',
        'capacity',
        'status',
    ];

    public function competency(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Competency::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function tefaTasks(): HasMany
    {
        return $this->hasManyThrough(
            TaskAssignment::class,
            Product::class,
            'tefa_unit_id',
            'work_order_id',
            'id',
            'id'
        );
    }
}