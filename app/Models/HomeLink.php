<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['type', 'label', 'icon', 'url', 'sort_order', 'is_active'])]
class HomeLink extends Model
{
    use HasFactory;

    public const TYPES = ['footer', 'social'];

    protected $fillable = ['type', 'label', 'icon', 'url', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** Limit the query to active links. */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Limit the query to a specific link type. */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /** Order links for display. */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
