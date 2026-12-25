<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['badge_label', 'badge_color', 'icon', 'title', 'url', 'published_date', 'sort_order', 'is_active'])]
class HomeNews extends Model
{
    use HasFactory;

    public const COLORS = ['gold', 'green', 'blue'];

    protected $fillable = ['badge_label', 'badge_color', 'icon', 'title', 'url', 'published_date', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'published_date' => 'date',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** Limit the query to active news items. */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Order news for display. */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderByDesc('published_date')->orderBy('id');
    }
}
