<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['material_id', 'filename', 'file_path', 'description', 'uploaded_by'])]
class MaterialAttachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'filename',
        'file_path',
        'description',
        'uploaded_by',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}