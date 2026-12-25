<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['icon', 'color', 'title', 'description', 'sort_order', 'is_active'])]
class HomeQuickAccessCard extends Model
{
    use HasFactory;

    public const COLORS = ['blue', 'green', 'teal'];

    protected $fillable = ['icon', 'color', 'title', 'description', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** Limit the query to active cards. */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Order cards for display. */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
