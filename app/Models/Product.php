<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tefa_unit_id', 'name', 'code', 'description', 'base_price', 'stock', 'status'])]
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'tefa_unit_id',
        'name',
        'code',
        'description',
        'base_price',
        'stock',
        'status',
    ];

    public function tefaUnit(): BelongsTo
    {
        return $this->belongsTo(TefaUnit::class);
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class);
    }

    public function taskAssignments(): HasMany
    {
        return $this->hasManyThrough(
            TaskAssignment::class,
            WorkOrder::class,
            'product_id',
            'task_assignment_id',
            'id',
            'id'
        );
    }
}