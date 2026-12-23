<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['material_id', 'work_order_id', 'teacher_id', 'type', 'quantity', 'balance_after', 'reason'])]
class MaterialLedger extends Model
{
    use HasFactory;

    protected $table = 'material_ledger';

    protected $fillable = [
        'material_id',
        'work_order_id',
        'teacher_id',
        'type',
        'quantity',
        'balance_after',
        'reason',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class)->nullable();
    }
}
