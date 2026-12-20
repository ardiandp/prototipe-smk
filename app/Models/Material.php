<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'code', 'unit', 'current_stock', 'minimum_stock', 'description'])]
class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'unit',
        'current_stock',
        'minimum_stock',
        'description',
    ];

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(MaterialLedger::class);
    }

    /** Protected attachments for learning materials */
    public function attachments(): HasMany
    {
        return $this->hasMany(MaterialAttachment::class);
    }

    /** Library circulation items */
    public function circulationItems(): HasMany
    {
        return $this->hasMany(MaterialCirculation::class);
    }
}