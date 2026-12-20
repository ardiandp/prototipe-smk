<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['material_id', 'borrower_id', 'type', 'status', 'borrowed_at', 'returned_at', 'reason'])]
class MaterialCirculation extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'borrower_id',
        'type',
        'status',
        'borrowed_at',
        'returned_at',
        'reason',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public borrowable(): BelongsTo
    {
        return $this->borrower_id ? User::find($this->borrower_id) : null;
    }
}