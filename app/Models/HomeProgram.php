<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['icon', 'title', 'description', 'sort_order', 'is_active'])]
class HomeProgram extends Model
{
    use HasFactory;

    protected $fillable = ['icon', 'title', 'description', 'sort_order', 'is_active'];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /** Limit the query to active programs. */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Order programs for display. */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
